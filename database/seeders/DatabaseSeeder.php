<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $users = [];
        for ($i = 1; $i <= 3; $i++) {
            $users[] = \App\Models\User::firstOrCreate(
                ['email' => "user{$i}@example.com"],
                [
                    'name' => "User {$i}",
                    'password' => \Illuminate\Support\Facades\Hash::make('password'),
                ]
            );
        }


        $categoriesData = [
            ['name' => 'Work', 'color' => '#ab5149'],
            ['name' => 'Study', 'color' => '#f08a0d'],
            ['name' => 'Health', 'color' => '#198754'],
            ['name' => 'Home', 'color' => '#2407ff'],
            ['name' => 'Personal', 'color' => '#6c757d'],
        ];

        $categories = [];
        foreach ($categoriesData as $data) {
            $categories[] = \App\Models\Category::firstOrCreate(['name' => $data['name']], $data);
        }

        $task1 = \App\Models\Task::create([
            'user_id' => $users[0]->id,
            'category_id' => $categories[0]->id,
            'title' => 'First work task',
            'status' => 'pending',
        ]);

        $task2 = \App\Models\Task::create([
            'user_id' => $users[1]->id,
            'category_id' => $categories[1]->id,
            'title' => 'Review university lessons',
            'status' => 'completed',
        ]);

        $task3 = \App\Models\Task::create([
            'user_id' => $users[2]->id,
            'category_id' => $categories[2]->id,
            'title' => 'Morning exercise',
            'status' => 'pending',
        ]);

        $task4 = \App\Models\Task::create([
            'user_id' => $users[0]->id,
            'category_id' => $categories[3]->id,
            'title' => 'Buy home groceries',
            'status' => 'pending',
        ]);

        // Soft delete
        $task4->delete();
    }
}
