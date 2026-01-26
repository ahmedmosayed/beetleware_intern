<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed predefined tags.
     */
    public function run(): void
    {
        $tags = [
            'bug',
            'feature',
            'enhancement',
            'documentation',
            'testing',
            'performance',
            'security',
            'backend',
            'frontend',
            'database',
            'api',
            'urgent',
            'high-priority',
            'low-priority',
            'refactoring',
            'critical',
            'design',
            'infrastructure',
            'devops',
            'deployment',
        ];

        foreach ($tags as $tag) {
            Tag::firstOrCreate([
                'name' => $tag,
            ], [
                'color' => $this->getRandomColor(),
            ]);
        }
    }

    /**
     * Get random color for tag.
     */
    private function getRandomColor(): string
    {
        $colors = ['#FF6B6B', '#4ECDC4', '#45B7D1', '#FFA07A', '#98D8C8', '#F7DC6F', '#BB8FCE', '#85C1E2'];
        return $colors[array_rand($colors)];
    }
}
