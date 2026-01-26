<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed projects for users.
     */
    public function run(): void
    {
        $users = User::where('email', '!=', 'admin@beetleware.com')->get();

        $projectNames = [
            'Website Redesign',
            'Mobile App Development',
            'Backend API Refactoring',
            'Dashboard Enhancement',
            'Performance Optimization',
            'Security Audit',
            'Database Migration',
            'Payment Integration',
            'Email System Upgrade',
            'Analytics Implementation',
        ];

        $descriptions = [
            'Redesign the company website with modern UI/UX',
            'Build cross-platform mobile application',
            'Refactor API for better performance',
            'Enhance dashboard with new features',
            'Optimize application performance metrics',
            'Conduct comprehensive security audit',
            'Migrate from old to new database',
            'Integrate payment gateway',
            'Upgrade email system infrastructure',
            'Implement advanced analytics tracking',
        ];

        foreach ($users as $index => $user) {
            for ($i = 0; $i < 3; $i++) {
                $projectIndex = ($index * 3 + $i) % count($projectNames);
                Project::create([
                    'user_id' => $user->id,
                    'name' => $projectNames[$projectIndex] . ' #' . ($i + 1),
                    'description' => $descriptions[$projectIndex],
                    'status' => collect(['active', 'archived'])->random(),
                ]);
            }
        }
    }
}
