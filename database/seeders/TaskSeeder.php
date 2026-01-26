<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed tasks for projects.
     */
    public function run(): void
    {
        $projects = Project::all();
        $users = User::all();

        $taskTitles = [
            'Setup Development Environment',
            'Design Database Schema',
            'Implement Authentication',
            'Create API Endpoints',
            'Write Unit Tests',
            'Setup CI/CD Pipeline',
            'Code Review',
            'Performance Testing',
            'Documentation',
            'Deploy to Production',
            'Fix Bugs',
            'Optimize Queries',
            'Setup Monitoring',
            'Create Admin Panel',
            'Implement Caching',
        ];

        $taskDescriptions = [
            'Set up local development environment and dependencies',
            'Design and implement database schema',
            'Implement user authentication system',
            'Create RESTful API endpoints',
            'Write comprehensive unit tests',
            'Setup continuous integration/deployment',
            'Review code changes and provide feedback',
            'Perform performance testing',
            'Write technical documentation',
            'Deploy application to production',
            'Fix reported bugs',
            'Optimize database queries',
            'Setup monitoring and alerting',
            'Create admin dashboard',
            'Implement caching layer',
        ];

        foreach ($projects as $project) {
            $taskCount = rand(3, 8);

            for ($i = 0; $i < $taskCount; $i++) {
                $taskIndex = ($i) % count($taskTitles);
                $assigneeId = $users->count() > 1 ? $users->random()->id : $project->user_id;

                Task::create([
                    'project_id' => $project->id,
                    'creator_id' => $project->user_id,
                    'assignee_id' => $assigneeId,
                    'title' => $taskTitles[$taskIndex] . ' - ' . $project->name,
                    'description' => $taskDescriptions[$taskIndex],
                    'status' => collect(['draft', 'in_progress', 'done', 'archived'])->random(),
                    'priority' => rand(0, 3),
                ]);
            }
        }
    }
}
