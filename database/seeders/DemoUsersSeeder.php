<?php

namespace Database\Seeders;

use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Helpers\Qs;

class DemoUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Demo Teacher
        User::create([
            'name' => 'Demo Teacher',
            'email' => 'teacher@demo.com',
            'username' => 'demoteacher',
            'user_type' => 'teacher',
            'code' => strtoupper(Str::random(10)),
            'photo' => Qs::getDefaultUserImage(),
            'password' => Hash::make('password123'),
        ]);

        // Demo Student
        User::create([
            'name' => 'Demo Student',
            'email' => 'student@demo.com',
            'username' => 'demostudent',
            'user_type' => 'student',
            'code' => strtoupper(Str::random(10)),
            'photo' => Qs::getDefaultUserImage(),
            'password' => Hash::make('password123'),
        ]);

        // Demo Parent
        User::create([
            'name' => 'Demo Parent',
            'email' => 'parent@demo.com',
            'username' => 'demoparent',
            'user_type' => 'parent',
            'code' => strtoupper(Str::random(10)),
            'photo' => Qs::getDefaultUserImage(),
            'password' => Hash::make('password123'),
        ]);

        // Demo Accountant
        User::create([
            'name' => 'Demo Accountant',
            'email' => 'accountant@demo.com',
            'username' => 'demoaccountant',
            'user_type' => 'accountant',
            'code' => strtoupper(Str::random(10)),
            'photo' => Qs::getDefaultUserImage(),
            'password' => Hash::make('password123'),
        ]);

        $this->command->info('Demo users created successfully!');
    }
}
