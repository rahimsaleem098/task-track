<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Role;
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
        $this->call(RolePermissionSeeder::class);

        $managerRole = Role::where('slug', 'manager')->firstOrFail();
        $employeeRole = Role::where('slug', 'employee')->firstOrFail();

        User::query()
            ->whereNull('role_id')
            ->update(['role_id' => $employeeRole->id]);

        $user = User::firstOrCreate(
            ['email' => 'demo@tasktrack.test'],
            ['name' => 'Demo User', 'password' => 'password'],
        );
        $user->role()->associate($managerRole);
        $user->save();

        if (! $user->projects()->exists()) {
            Project::factory()
                ->count(5)
                ->for($user)
                ->create();
        }

        $user->projects()->with('tasks')->get()->each(function (Project $project): void {
            if (! $project->tasks->isEmpty()) {
                return;
            }

            Task::factory()->count(10)->for($project)->create();
        });
    }
}
