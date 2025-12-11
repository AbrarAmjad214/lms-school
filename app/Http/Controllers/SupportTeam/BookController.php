<?php

namespace App\Http\Controllers\SupportTeam;

use App\Models\Book;
use App\Models\Chapter;
use App\Models\ChapterQuestion;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $books = Book::with('chapters.chapter_questions')->paginate(20);
        return view('pages.support_team.books.index', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('pages.support_team.books.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'my_class_id' => 'required|exists:my_classes,id',
            'author' => 'nullable|string',
            'content' => 'nullable|string',
            'pdf_file' => 'nullable|file|mimes:pdf|max:51200',
        ]);

        $bookData = [
            'name' => $request->name,
            'my_class_id' => $request->my_class_id,
            'author' => $request->author,
            'content' => $request->content,
        ];

        // Handle PDF upload
        if ($request->hasFile('pdf_file')) {
            $path = $request->file('pdf_file')->store('books', 'public');
            $bookData['location'] = $path; // reuse 'location' field for file path
        }

        $book = Book::create($bookData);

        // If PDF uploaded but no content provided, try to extract text
        if (empty($book->content) && !empty($book->location)) {
            $fullPath = storage_path('app/public/' . $book->location);
            $text = $this->extractTextFromPdf($fullPath);
            if ($text) {
                // save extracted text and run extraction
                $book->update(['content' => $text]);
                $this->extractQuestionsFromContent($book, $text);
            } else {
                // mark that parser was missing or extraction failed
                $book->update(['extracted_data' => ['error' => 'pdf_parser_missing_or_failed']]);
            }
        }

        // Auto extract questions from content if provided directly
        if ($request->filled('content')) {
            $this->extractQuestionsFromContent($book, $request->content);
        }

        return redirect()->route('books.index')
            ->with('success', "✅ Book '{$book->name}' created successfully!");
    }

    /**
     * Extract questions from book content and create chapters/questions
     */
    private function extractQuestionsFromContent(Book $book, $content)
    {
        // Simple extraction: Split by patterns like "Q1:", "Q.", "Question", etc.
        $extracted = $this->parseBookContent($content);
        $extracted_data = [
            'chapters_created' => 0,
            'questions_created' => 0,
            'processing_date' => now()->toDateString(),
        ];

        if (!empty($extracted['chapters'])) {
            foreach ($extracted['chapters'] as $chapterData) {
                // Create or get chapter
                $chapter = Chapter::firstOrCreate(
                    [
                        'name' => $chapterData['name'],
                        'book_id' => $book->id,
                    ],
                    [
                        'total_questions' => 0,
                    ]
                );

                // Add questions to chapter
                if (!empty($chapterData['questions'])) {
                    foreach ($chapterData['questions'] as $index => $q) {
                        ChapterQuestion::create([
                            'chapter_id' => $chapter->id,
                            'question' => $q,
                            'question_type' => $this->guessQuestionType($q),
                            'marks' => $this->guessMarks($q),
                            'answer' => '',
                            'hints' => '',
                            'question_number' => $index + 1,
                        ]);
                    }

                    // Update chapter question count
                    $chapter->update([
                        'total_questions' => ChapterQuestion::where('chapter_id', $chapter->id)->count(),
                    ]);

                    $extracted_data['chapters_created']++;
                    $extracted_data['questions_created'] += count($chapterData['questions']);
                }
            }
        }

        // Store extracted data for reference
        $book->update(['extracted_data' => $extracted_data]);
    }

    /**
     * Parse book content to extract chapters and questions
     */
    private function parseBookContent($content)
    {
        $chapters = [];
        $currentChapter = null;
        $questions = [];

        // Split by lines
        $lines = preg_split('/\n+/', trim($content));

        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line)) continue;

            // Detect chapter headers (lines with "Chapter", "باب", etc)
            if (preg_match('/^(Chapter|باب|Lesson|سبق)\s+(\d+|[اب-ے])?[\s:।-]?(.*)$/i', $line, $matches)) {
                // Save previous chapter
                if ($currentChapter && !empty($questions)) {
                    $currentChapter['questions'] = $questions;
                    $chapters[] = $currentChapter;
                    $questions = [];
                }

                $currentChapter = [
                    'name' => trim($matches[3]) ?: "Chapter {$matches[2]}",
                ];
            }
            // Detect questions (lines starting with Q, Q., Question, سوال, etc)
            else if (preg_match('/^(Q|Q\.|Question|سوال|ع)\s*[\d\.]*[\s:।-]?(.+)$/i', $line, $matches)) {
                if ($currentChapter) {
                    $questions[] = trim($matches[2]);
                }
            }
        }

        // Save last chapter
        if ($currentChapter && !empty($questions)) {
            $currentChapter['questions'] = $questions;
            $chapters[] = $currentChapter;
        }

        return ['chapters' => $chapters];
    }

    /**
     * Guess question type from question text
     */
    private function guessQuestionType($question)
    {
        $length = strlen($question);

        // Long questions typically require longer answers
        if ($length > 100 || 
            preg_match('/explain|describe|discuss|discuss|بیان|شرح|تفصیل/i', $question)) {
            return 'long';
        }

        return 'short';
    }

    /**
     * Guess marks for question
     */
    private function guessMarks($question)
    {
        // Long questions get more marks
        if ($this->guessQuestionType($question) === 'long') {
            return 5;
        }

        return 2;
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Book  $book
     * @return \Illuminate\Http\Response
     */
    public function show(Book $book)
    {
        $book->load('chapters.chapter_questions');
        return view('pages.support_team.books.show', compact('book'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Book  $book
     * @return \Illuminate\Http\Response
     */
    public function edit(Book $book)
    {
        $classes = \App\Models\MyClass::orderBy('name')->get();
        return view('pages.support_team.books.edit', compact('book', 'classes'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Book  $book
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Book $book)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'my_class_id' => 'required|exists:my_classes,id',
            'author' => 'nullable|string',
            'content' => 'nullable|string',
            'pdf_file' => 'nullable|file|mimes:pdf|max:51200',
        ]);

        $data = $request->only('name', 'my_class_id', 'author', 'content');

        if ($request->hasFile('pdf_file')) {
            $path = $request->file('pdf_file')->store('books', 'public');
            $data['location'] = $path;
        }

        $book->update($data);

        // If pdf uploaded and no content provided, try extract
        if (empty($book->content) && !empty($book->location)) {
            $fullPath = storage_path('app/public/' . $book->location);
            $text = $this->extractTextFromPdf($fullPath);
            if ($text) {
                $book->update(['content' => $text]);
                $this->extractQuestionsFromContent($book, $text);
            } else {
                $book->update(['extracted_data' => ['error' => 'pdf_parser_missing_or_failed']]);
            }
        }

        return redirect()->route('books.show', $book)
            ->with('success', "✅ Book '{$book->name}' updated successfully!");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Book  $book
     * @return \Illuminate\Http\Response
     */
    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('books.index')
            ->with('success', "✅ Book deleted successfully!");
    }

    /**
     * Re-extract questions from existing book
     */
    public function reExtractQuestions(Book $book)
    {
        if (!$book->content) {
            return redirect()->back()->with('error', 'Book has no content to extract from');
        }

        // Delete existing chapter questions created from this book
        $book->chapters->each(function($chapter) {
            $chapter->chapter_questions()->delete();
        });

        // Re-extract
        $this->extractQuestionsFromContent($book, $book->content);

        return redirect()->back()->with('success', '✅ Questions re-extracted successfully!');
    }

    /**
     * Try to extract text from a PDF file. Requires a PHP PDF parser library (Smalot\PdfParser)
     * Returns extracted text or null on failure
     */
    private function extractTextFromPdf($filePath)
    {
        if (!file_exists($filePath)) return null;

        // If Smalot\PdfParser is installed, use it
        if (class_exists('\Smalot\PdfParser\Parser')) {
            try {
                $parser = new \Smalot\PdfParser\Parser();
                $pdf = $parser->parseFile($filePath);
                $text = $pdf->getText();
                return $text ?: null;
            } catch (\Exception $e) {
                return null;
            }
        }

        // Fallback: try to call pdftotext binary if available
        $pdftotext = trim(shell_exec('where pdftotext 2>&1')); // Windows: 'where'
        if ($pdftotext) {
            $outFile = tempnam(sys_get_temp_dir(), 'pdftext');
            $cmd = escapeshellarg($pdftotext) . ' ' . escapeshellarg($filePath) . ' ' . escapeshellarg($outFile);
            @shell_exec($cmd);
            if (file_exists($outFile)) {
                $text = file_get_contents($outFile);
                @unlink($outFile);
                return $text ?: null;
            }
        }

        return null;
    }
}
