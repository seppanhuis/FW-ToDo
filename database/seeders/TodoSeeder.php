<?php

namespace Database\Seeders;

use App\Models\Todo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TodoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Todo::create([
            'title' => 'Create Laravel application',
            'description' => 'Set up a new Laravel project with all necessary dependencies',
            'status' => 'Done'
        ]);

        Todo::create([
            'title' => 'Build todo feature',
            'description' => 'Implement CRUD functionality for managing todo items',
            'status' => 'In Progress'
        ]);

        Todo::create([
            'title' => 'Deploy to production',
            'description' => 'Configure server and deploy the application',
            'status' => 'Todo'
        ]);
    }
}
