<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Demo User',
            'email' => 'demo@tasktrack.test',
        ]);

        $projects = Project::factory()
            ->count(5)
            ->for($user)
            ->create();

        $projects->each(function (Project $project): void {
            Task::factory()
                ->count(10)
                ->for($project)
                ->create();
        });
    }
}
