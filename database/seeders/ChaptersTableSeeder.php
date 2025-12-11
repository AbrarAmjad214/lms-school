<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChaptersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // First, create some sample books if needed
        $mathBookId = DB::table('books')->insertGetId([
            'name' => 'Mathematics Textbook',
            'my_class_id' => 1,
            'author' => 'Education Team',
            'book_type' => 'textbook',
            'total_copies' => 50,
            'issued_copies' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $englishBookId = DB::table('books')->insertGetId([
            'name' => 'English Language Textbook',
            'my_class_id' => 1,
            'author' => 'Education Team',
            'book_type' => 'textbook',
            'total_copies' => 50,
            'issued_copies' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Now seed chapters
        $chapters = [
            // Mathematics Chapters
            ['name' => 'Chapter 1: Numbers and Counting', 'book_id' => $mathBookId, 'subject_id' => 1, 'chapter_number' => 1, 'total_questions' => 8],
            ['name' => 'Chapter 2: Addition and Subtraction', 'book_id' => $mathBookId, 'subject_id' => 1, 'chapter_number' => 2, 'total_questions' => 10],
            ['name' => 'Chapter 3: Multiplication', 'book_id' => $mathBookId, 'subject_id' => 1, 'chapter_number' => 3, 'total_questions' => 12],
            ['name' => 'Chapter 4: Division', 'book_id' => $mathBookId, 'subject_id' => 1, 'chapter_number' => 4, 'total_questions' => 10],
            ['name' => 'Chapter 5: Fractions', 'book_id' => $mathBookId, 'subject_id' => 1, 'chapter_number' => 5, 'total_questions' => 8],
            
            // English Chapters
            ['name' => 'Chapter 1: Basic Grammar', 'book_id' => $englishBookId, 'subject_id' => 2, 'chapter_number' => 1, 'total_questions' => 7],
            ['name' => 'Chapter 2: Vocabulary', 'book_id' => $englishBookId, 'subject_id' => 2, 'chapter_number' => 2, 'total_questions' => 9],
            ['name' => 'Chapter 3: Reading Comprehension', 'book_id' => $englishBookId, 'subject_id' => 2, 'chapter_number' => 3, 'total_questions' => 5],
            ['name' => 'Chapter 4: Writing Skills', 'book_id' => $englishBookId, 'subject_id' => 2, 'chapter_number' => 4, 'total_questions' => 6],
        ];

        foreach($chapters as $chapter) {
            $chapter['description'] = 'Chapter on ' . $chapter['name'];
            $chapter['created_at'] = now();
            $chapter['updated_at'] = now();
            
            DB::table('chapters')->insert($chapter);
        }

        $this->command->info('✅ Chapters seeded successfully!');
    }
}
