<?php

namespace App\DTOs;

class TaskCreateDTO
{
    public function __construct(
        public string $title,
        public ?string $description = null,
        public ?int $assignee_id = null,
        public ?int $priority = 0,
        public ?string $due_date = null,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            title: $data['title'],
            description: $data['description'] ?? null,
            assignee_id: $data['assignee_id'] ?? null,
            priority: $data['priority'] ?? 0,
            due_date: $data['due_date'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'description' => $this->description,
            'assignee_id' => $this->assignee_id,
            'priority' => $this->priority,
            'due_date' => $this->due_date,
            'status' => 'draft',
        ];
    }
}
