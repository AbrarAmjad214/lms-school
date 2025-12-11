<?php

namespace App\Http\Controllers;

use App\Models\Paper;
use App\Models\Chapter;
use App\Models\PaperQuestion;
use App\Models\Subject;
use App\Models\Book;
use App\Helpers\Qs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaperController extends Controller
{
    /**
     * Show all papers created by teacher
     */
    public function index()
    {
        $user = Auth::user();
        
        // Get all papers created by this teacher
        if ($user->user_type == 'teacher') {
            $papers = Paper::where('created_by', $user->id)
                ->with('subject')
                ->orderBy('created_at', 'DESC')
                ->get();
        } else {
            // Admin/Super Admin can see all papers
            $papers = Paper::with('subject', 'creator')
                ->orderBy('created_at', 'DESC')
                ->get();
        }

        return view('pages.teacher.papers.index', compact('papers'));
    }

    /**
     * Show form to create new paper
     */
    public function create()
    {
        $user = Auth::user();
        
        // Get subjects taught by this teacher
        if ($user->user_type == 'teacher') {
            $subjects = Subject::where('teacher_id', $user->id)->get();
        } else {
            $subjects = Subject::all();
        }

        return view('pages.teacher.papers.create', compact('subjects'));
    }

    /**
     * Get chapters for selected subject (AJAX)
     */
    public function getChapters(Request $request)
    {
        $subject_id = $request->input('subject_id');
        
        // Get books for this subject's class
        $subject = Subject::find($subject_id);
        if (!$subject) {
            return response()->json(['error' => 'Subject not found'], 404);
        }

        $books = Book::where('my_class_id', $subject->my_class_id)
            ->with('chapters')
            ->get();

        return response()->json([
            'books' => $books,
            'chapters' => Chapter::where('subject_id', $subject_id)
                ->orderBy('chapter_number')
                ->get()
        ]);
    }

    /**
     * Store new paper
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:200',
            'subject_id' => 'required|exists:subjects,id',
            'chapters' => 'nullable|array',
            'total_marks' => 'required|integer|min:1',
            'instructions' => 'nullable|string',
            'auto_generate' => 'nullable|boolean',
            'num_questions' => 'nullable|integer|min:1',
        ]);

        $user = Auth::user();
        $chapter_ids = $request->input('chapters', []);
        $auto_generate = $request->input('auto_generate');
        $num_questions = $request->input('num_questions');

        // Create paper
        $paper = new Paper();
        $paper->title = $request->input('title');
        $paper->description = $request->input('description');
        $paper->subject_id = $request->input('subject_id');
        $paper->created_by = $user->id;
        $paper->chapter_ids = $chapter_ids;
        $paper->total_marks = $request->input('total_marks');
        $paper->instructions = $request->input('instructions');
        $paper->status = 'draft';
        $paper->save();

        // Auto-generate questions if requested
        if($auto_generate) {
            $this->autoGenerateQuestions($paper, $num_questions);
        }

        return redirect()->route('papers.edit', $paper->id)
            ->with('success', 'Paper created! ' . ($auto_generate ? 'Questions auto-generated.' : 'Now add your questions'));
    }

    /**
     * Auto-generate questions from chapter question bank
     */
    private function autoGenerateQuestions(Paper $paper, $num_questions = null)
    {
        $chapter_ids = $paper->chapter_ids ?? [];
        
        if(empty($chapter_ids)) {
            return;
        }

        // Get all questions from selected chapters
        $available_questions = \App\Models\ChapterQuestion::whereIn('chapter_id', $chapter_ids)
            ->get()
            ->shuffle();

        // If num_questions not specified, calculate based on total marks
        if(!$num_questions || $num_questions == 0) {
            // Roughly 1 question per 10 marks, minimum 5 questions
            $num_questions = max(5, ceil($paper->total_marks / 10));
        }

        // Take only the required number of questions
        $selected_questions = $available_questions->take($num_questions);

        $total_marks = 0;
        foreach($selected_questions as $index => $chapter_q) {
            $paper_question = new PaperQuestion();
            $paper_question->paper_id = $paper->id;
            $paper_question->chapter_id = $chapter_q->chapter_id;
            $paper_question->question_number = $index + 1;
            $paper_question->question = $chapter_q->question;
            $paper_question->question_type = $chapter_q->question_type;
            $paper_question->marks = $chapter_q->marks;
            $paper_question->answer = $chapter_q->answer;
            $paper_question->hints = $chapter_q->hints;
            $paper_question->save();
            
            $total_marks += $chapter_q->marks;
        }

        // Update paper with generated questions count and actual marks
        $paper->total_questions = $selected_questions->count();
        $paper->total_marks = $total_marks;
        $paper->save();
    }

    /**
     * Show paper editing form
     */
    public function edit(Paper $paper)
    {
        $this->authorize('edit', $paper);
        
        $paper->load('subject', 'questions.chapter');
        
        // Get available chapters
        $chapters = Chapter::whereIn('id', $paper->chapter_ids ?? [])->get();
        
        return view('pages.teacher.papers.edit', compact('paper', 'chapters'));
    }

    /**
     * Update paper
     */
    public function update(Request $request, Paper $paper)
    {
        $this->authorize('update', $paper);

        $request->validate([
            'title' => 'required|string|max:200',
            'instructions' => 'nullable|string',
            'status' => 'required|in:draft,published,archived',
        ]);

        $paper->update($request->all());

        return redirect()->route('papers.edit', $paper->id)
            ->with('success', 'Paper updated successfully!');
    }

    /**
     * Add manual question to paper
     */
    public function addQuestion(Request $request, Paper $paper)
    {
        $this->authorize('edit', $paper);

        $request->validate([
            'question' => 'required|string',
            'question_type' => 'required|in:short,long,mcq,essay',
            'marks' => 'required|integer|min:1',
            'chapter_id' => 'nullable|exists:chapters,id',
        ]);

        $question = new PaperQuestion();
        $question->paper_id = $paper->id;
        $question->chapter_id = $request->input('chapter_id');
        $question->question_number = $paper->questions()->count() + 1;
        $question->question = $request->input('question');
        $question->question_type = $request->input('question_type');
        $question->marks = $request->input('marks');
        $question->answer = $request->input('answer');
        $question->hints = $request->input('hints');
        $question->save();

        // Update paper totals
        $paper->total_questions = $paper->questions()->count();
        $paper->total_marks = $paper->questions()->sum('marks');
        $paper->save();

        return response()->json([
            'success' => true,
            'message' => 'Question added successfully!',
            'question' => $question
        ]);
    }

    /**
     * Delete question from paper
     */
    public function deleteQuestion(PaperQuestion $question)
    {
        $paper = $question->paper;
        
        $this->authorize('edit', $paper);

        $question->delete();

        // Reorder questions
        $paper->questions()->get()->each(function($q, $index) {
            $q->update(['question_number' => $index + 1]);
        });

        // Update paper totals
        $paper->total_questions = $paper->questions()->count();
        $paper->total_marks = $paper->questions()->sum('marks');
        $paper->save();

        return response()->json(['success' => true, 'message' => 'Question deleted!']);
    }

    /**
     * Publish paper (make it final)
     */
    public function publish(Paper $paper)
    {
        $this->authorize('edit', $paper);

        if($paper->total_questions == 0) {
            return redirect()->back()->with('error', 'Paper must have at least 1 question!');
        }

        $paper->update(['status' => 'published']);

        return redirect()->route('papers.edit', $paper->id)
            ->with('success', 'Paper published successfully!');
    }

    /**
     * Delete paper
     */
    public function destroy(Paper $paper)
    {
        $this->authorize('delete', $paper);

        $paper->delete();

        return redirect()->route('papers.index')
            ->with('success', 'Paper deleted successfully!');
    }

    /**
     * View paper (for printing/preview)
     */
    public function view(Paper $paper)
    {
        $paper->load('questions.chapter');
        
        return view('pages.teacher.papers.view', compact('paper'));
    }
}
