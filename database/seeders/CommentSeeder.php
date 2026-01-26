<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed comments for tasks.
     */
    public function run(): void
    {
        $tasks = Task::all();
        $users = User::all();

        $comments = [
            'Started working on this task.',
            'Need more clarification on requirements.',
            'Almost done, review in progress.',
            'Completed the initial implementation.',
            'Fixed the issues mentioned in review.',
            'Ready for testing.',
            'All tests passed successfully.',
            'Deployed to staging environment.',
            'Waiting for approval from manager.',
            'This looks good, merging to main.',
            'Found a bug, investigating.',
            'Performance looks better after optimization.',
            'Documentation updated.',
            'Ready for production deployment.',
            'Closed after successful delivery.',
        ];

        foreach ($tasks as $task) {
            // Only add comments to non-archived tasks
            if ($task->status !== 'archived') {
                $commentCount = rand(1, 4);

                for ($i = 0; $i < $commentCount; $i++) {
                    $user = $users->random();
                    $commentText = $comments[array_rand($comments)];

                    Comment::create([
                        'task_id' => $task->id,
                        'user_id' => $user->id,
                        'content' => $commentText . ' (Comment ' . ($i + 1) . ')',
                    ]);
                }
            }
        }
    }
}
