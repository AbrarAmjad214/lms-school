<?php

namespace Database\Seeders;

use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExamsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('exams')->delete();

        $data = [
            ['name' => 'First Term Exam', 'term' => 1, 'year' => date('Y')],
            ['name' => 'Second Term Exam', 'term' => 2, 'year' => date('Y')],
            ['name' => 'Third Term Exam', 'term' => 3, 'year' => date('Y')],
        ];

        DB::table('exams')->insert($data);
        $this->command->info('Exams seeded successfully!');
    }
}
