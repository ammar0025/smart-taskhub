<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Team;
use App\Models\Task;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@taskhub.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create manager user
        $manager = User::create([
            'name' => 'Manager User',
            'email' => 'manager@taskhub.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
        ]);

        // Create member users
        $member1 = User::create([
            'name' => 'Member One',
            'email' => 'member1@taskhub.com',
            'password' => Hash::make('password'),
            'role' => 'member',
        ]);

        $member2 = User::create([
            'name' => 'Member Two',
            'email' => 'member2@taskhub.com',
            'password' => Hash::make('password'),
            'role' => 'member',
        ]);

        // Create teams
        $team1 = Team::create([
            'name' => 'Development Team',
            'description' => 'Main development team',
            'created_by' => $admin->id,
        ]);

        $team2 = Team::create([
            'name' => 'Marketing Team',
            'description' => 'Marketing and communications',
            'created_by' => $manager->id,
        ]);

        // Add users to teams
        $team1->users()->attach([
            $admin->id => ['role' => 'owner'],
            $manager->id => ['role' => 'member'],
            $member1->id => ['role' => 'member'],
            $member2->id => ['role' => 'member'],
        ]);

        $team2->users()->attach([
            $manager->id => ['role' => 'owner'],
            $member1->id => ['role' => 'member'],
        ]);

        // Create tasks
        Task::create([
            'title' => 'Implement user authentication',
            'description' => 'Set up Laravel Sanctum for API authentication',
            'status' => 'completed',
            'priority' => 'high',
            'due_date' => now()->addDays(5),
            'team_id' => $team1->id,
            'created_by' => $admin->id,
            'assigned_to' => $member1->id,
            'completed_at' => now()->subDays(2),
        ]);

        Task::create([
            'title' => 'Design landing page',
            'description' => 'Create modern and responsive landing page design',
            'status' => 'in_progress',
            'priority' => 'medium',
            'due_date' => now()->addDays(7),
            'team_id' => $team2->id,
            'created_by' => $manager->id,
            'assigned_to' => $member1->id,
        ]);

        Task::create([
            'title' => 'Setup CI/CD pipeline',
            'description' => 'Configure GitHub Actions for automated testing and deployment',
            'status' => 'pending',
            'priority' => 'urgent',
            'due_date' => now()->addDays(3),
            'team_id' => $team1->id,
            'created_by' => $admin->id,
            'assigned_to' => $member2->id,
        ]);

        Task::create([
            'title' => 'Write API documentation',
            'description' => 'Document all API endpoints with examples',
            'status' => 'pending',
            'priority' => 'low',
            'due_date' => now()->addDays(14),
            'team_id' => $team1->id,
            'created_by' => $manager->id,
        ]);
    }
}

