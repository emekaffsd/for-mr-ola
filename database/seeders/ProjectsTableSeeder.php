<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Project;

class ProjectsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Project::create([
            'title' => 'Task 1',
            'description' => 'First task you are given',
            'assigned_user_id' => 2, 
            'task' => 'do something', 
        ]);

        Project::create([
            'title' => 'Task 2',
            'description' => 'Second task you are given',
            'assigned_user_id' => 2, 
            'task' => 'do another thing', 
        ]);

        Project::create([
            'title' => 'Task 3',
            'description' => 'Third task you are given',
            'assigned_user_id' => 3, 
            'task' => 'do another something', 
        ]);

        Project::create([
            'title' => 'Task 4',
            'description' => '4th task you are given',
            'assigned_user_id' => 6, 
            'task' => 'Build a site', 
        ]);

        Project::create([
            'title' => 'Task 5',
            'description' => '5th task you are given',
            'assigned_user_id' => 10, 
            'task' => 'build a map', 
        ]);

        Project::create([
            'title' => 'Task 6',
            'description' => '6th task you are given',
            'assigned_user_id' => 12, 
            'task' => 'build a net', 
        ]);

        Project::create([
            'title' => 'Task 7',
            'description' => '7th task you are given',
            'assigned_user_id' => 8, 
            'task' => 'Buy a kit', 
        ]);

        Project::create([
            'title' => 'Task 8',
            'description' => '8th task you are given',
            'assigned_user_id' => 10, 
            'task' => 'Build a controller', 
        ]);

        Project::create([
            'title' => 'Task 9',
            'description' => '9th task you are given',
            'assigned_user_id' => 4, 
            'task' => 'build a toy', 
        ]);

        Project::create([
            'title' => 'Task 10',
            'description' => '10th task you are given',
            'assigned_user_id' => 9, 
            'task' => 'Buy a sandal', 
        ]);

        Project::create([
            'title' => 'Task 11',
            'description' => '11th task you are given',
            'assigned_user_id' => 5, 
            'task' => 'Build a mobile', 
        ]);

        Project::create([
            'title' => 'Task 12',
            'description' => '12th task you are given',
            'assigned_user_id' => 7, 
            'task' => 'Buy a pen', 
        ]);
    }
}
