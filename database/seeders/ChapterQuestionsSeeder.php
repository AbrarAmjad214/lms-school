<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChapterQuestionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Sample questions for each chapter (using actual chapter IDs: 2-10)
        $questions = [
            // Mathematics Chapter 1 (ID: 2)
            ['chapter_id' => 2, 'question' => 'What is 5 + 3?', 'question_type' => 'short', 'marks' => 1, 'answer' => '8', 'question_number' => 1],
            ['chapter_id' => 2, 'question' => 'Count to 10', 'question_type' => 'short', 'marks' => 2, 'answer' => '1,2,3,4,5,6,7,8,9,10', 'question_number' => 2],
            ['chapter_id' => 2, 'question' => 'Write the largest number: 5, 3, 7, 2', 'question_type' => 'short', 'marks' => 1, 'answer' => '7', 'question_number' => 3],
            
            // Mathematics Chapter 2 (ID: 3)
            ['chapter_id' => 3, 'question' => 'What is 10 + 5?', 'question_type' => 'short', 'marks' => 1, 'answer' => '15', 'question_number' => 1],
            ['chapter_id' => 3, 'question' => 'Subtract: 20 - 8', 'question_type' => 'short', 'marks' => 1, 'answer' => '12', 'question_number' => 2],
            ['chapter_id' => 3, 'question' => 'Solve: 15 + 8 - 5', 'question_type' => 'short', 'marks' => 2, 'answer' => '18', 'question_number' => 3],
            
            // Mathematics Chapter 3 (ID: 4)
            ['chapter_id' => 4, 'question' => 'What is 3 × 4?', 'question_type' => 'short', 'marks' => 1, 'answer' => '12', 'question_number' => 1],
            ['chapter_id' => 4, 'question' => 'Multiply: 5 × 6', 'question_type' => 'short', 'marks' => 1, 'answer' => '30', 'question_number' => 2],
            ['chapter_id' => 4, 'question' => '7 pencils in 4 boxes = ? pencils', 'question_type' => 'short', 'marks' => 3, 'answer' => '28', 'question_number' => 3],
            
            // English Chapter 1 (ID: 7)
            ['chapter_id' => 7, 'question' => 'What is a noun?', 'question_type' => 'short', 'marks' => 1, 'answer' => 'A word that names a person, place, or thing', 'question_number' => 1],
            ['chapter_id' => 7, 'question' => 'Find nouns: "The cat sat on the mat"', 'question_type' => 'short', 'marks' => 2, 'answer' => 'cat, mat', 'question_number' => 2],
        ];

        foreach($questions as $question) {
            $question['created_at'] = now();
            $question['updated_at'] = now();
            DB::table('chapter_questions')->insert($question);
        }

        $this->command->info('✅ Chapter questions seeded successfully!');
    }
}

