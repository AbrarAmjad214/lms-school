<?php

namespace App\Http\Controllers\SupportTeam;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\ChapterQuestion;
use Illuminate\Http\Request;

class ChapterController extends Controller
{
    /**
     * Show import questions form
     */
    public function import_questions_form()
    {
        return view('pages.support_team.chapters.import_questions');
    }

    /**
     * Store imported questions
     */
    public function import_questions_store(Request $request)
    {
        $request->validate([
            'chapter_id' => 'required|exists:chapters,id',
            'csv_file' => 'nullable|file|mimes:csv,txt',
        ]);

        $chapter = Chapter::find($request->chapter_id);
        if (!$chapter) {
            return redirect()->back()->with('error', 'Chapter not found');
        }

        $imported_count = 0;

        // Process CSV file if uploaded
        if ($request->hasFile('csv_file')) {
            $file = $request->file('csv_file');
            $handle = fopen($file->getRealPath(), 'r');
            $row_num = 0;

            while (($row = fgetcsv($handle)) !== false) {
                $row_num++;
                
                // Skip header row
                if ($row_num == 1) continue;
                
                // Skip empty rows
                if (empty($row[0])) continue;

                // CSV format: question, question_type, marks, answer, hints
                $question_data = [
                    'chapter_id' => $chapter->id,
                    'question' => $row[0] ?? '',
                    'question_type' => $row[1] ?? 'short',
                    'marks' => (int)($row[2] ?? 1),
                    'answer' => $row[3] ?? '',
                    'hints' => $row[4] ?? '',
                    'question_number' => $row_num - 1,
                ];

                ChapterQuestion::create($question_data);
                $imported_count++;
            }

            fclose($handle);
        }

        // Process manual questions
        $manual_questions = $request->input('manual_questions', []);
        foreach ($manual_questions as $q) {
            if (!empty($q['question'])) {
                ChapterQuestion::create([
                    'chapter_id' => $chapter->id,
                    'question' => $q['question'],
                    'question_type' => $q['question_type'] ?? 'short',
                    'marks' => (int)($q['marks'] ?? 1),
                    'answer' => $q['answer'] ?? '',
                    'hints' => $q['hints'] ?? '',
                    'question_number' => $imported_count + 1,
                ]);
                $imported_count++;
            }
        }

        // Update chapter's total_questions count
        $chapter->total_questions = ChapterQuestion::where('chapter_id', $chapter->id)->count();
        $chapter->save();

        return redirect()->route('chapters.index')
            ->with('success', "✅ $imported_count سوالات successfully imported!");
    }

    /**
     * List all chapters
     */
    public function index()
    {
        $chapters = Chapter::orderBy('name')->paginate(20);
        return view('pages.support_team.chapters.index', compact('chapters'));
    }
}
