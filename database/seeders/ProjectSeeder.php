<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\Task;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            ['name' => 'Platform Redesign', 'description' => 'Complete overhaul of the main platform UI/UX', 'status' => 'active', 'priority' => 'high', 'progress' => 78, 'color' => '#4f6ef7', 'start_date' => '2026-01-01', 'due_date' => '2026-06-30'],
            ['name' => 'Mobile App v2', 'description' => 'Second version of the mobile application', 'status' => 'active', 'priority' => 'high', 'progress' => 62, 'color' => '#10b981', 'start_date' => '2026-02-01', 'due_date' => '2026-07-31'],
            ['name' => 'API Integration', 'description' => 'Third party API integrations', 'status' => 'active', 'priority' => 'medium', 'progress' => 45, 'color' => '#f59e0b', 'start_date' => '2026-03-01', 'due_date' => '2026-05-31'],
            ['name' => 'Data Pipeline', 'description' => 'Build data processing pipeline', 'status' => 'active', 'priority' => 'medium', 'progress' => 91, 'color' => '#8b5cf6', 'start_date' => '2026-01-15', 'due_date' => '2026-04-30'],
            ['name' => 'Security Audit', 'description' => 'Full security audit and penetration testing', 'status' => 'planning', 'priority' => 'critical', 'progress' => 30, 'color' => '#ef4444', 'start_date' => '2026-04-01', 'due_date' => '2026-08-31'],
            ['name' => 'HR Portal', 'description' => 'Internal HR management portal', 'status' => 'planning', 'priority' => 'low', 'progress' => 10, 'color' => '#0ea5e9', 'start_date' => '2026-05-01', 'due_date' => '2026-09-30'],
        ];

        foreach ($projects as $data) {
            $project = Project::firstOrCreate(
                ['name' => $data['name']],
                array_merge($data, ['created_by' => 1])
            );

            // Create tasks for each project
            $taskSets = [
                [
                    ['title' => 'Setup project repository', 'status' => 'done', 'priority' => 'high'],
                    ['title' => 'Design system architecture', 'status' => 'done', 'priority' => 'high'],
                    ['title' => 'Implement core features', 'status' => 'in_progress', 'priority' => 'high'],
                    ['title' => 'Write unit tests', 'status' => 'todo', 'priority' => 'medium'],
                    ['title' => 'Deploy to staging', 'status' => 'todo', 'priority' => 'medium'],
                ],
                [
                    ['title' => 'UI mockups', 'status' => 'done', 'priority' => 'high'],
                    ['title' => 'API endpoints', 'status' => 'in_progress', 'priority' => 'high'],
                    ['title' => 'Push notifications', 'status' => 'review', 'priority' => 'medium'],
                    ['title' => 'App store submission', 'status' => 'todo', 'priority' => 'low'],
                ],
            ];

            $tasks = $taskSets[array_rand($taskSets)];
            foreach ($tasks as $order => $taskData) {
                Task::firstOrCreate(
                    ['title' => $taskData['title'], 'project_id' => $project->id],
                    array_merge($taskData, [
                        'project_id' => $project->id,
                        'created_by' => 1,
                        'order'      => $order,
                        'due_date'   => now()->addDays(rand(5, 30)),
                    ])
                );
            }
        }
    }
}