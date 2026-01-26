<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TaskTagSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed task-tag relationships.
     */
    public function run(): void
    {
        $tasks = Task::all();
        $tags = Tag::all()->toArray();

        foreach ($tasks as $task) {
            // Randomly attach 1-5 tags to each task
            $tagCount = rand(1, 5);
            $randomTags = array_rand($tags, min($tagCount, count($tags)));

            // Handle case where only 1 tag is selected (array_rand returns scalar)
            if (!is_array($randomTags)) {
                $randomTags = [$randomTags];
            }

            foreach ($randomTags as $tagIndex) {
                $task->tags()->attach($tags[$tagIndex]['id']);
            }
        }
    }
}
