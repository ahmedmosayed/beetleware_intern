<?php

namespace App\DTOs;

class TaskUpdateDTO
{
    public function __construct(
        public ?string $title = null,
        public ?string $description = null,
        public ?int $assignee_id = null,
        public ?string $status = null,
        public ?int $priority = null,
        public ?string $due_date = null,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            title: $data['title'] ?? null,
            description: $data['description'] ?? null,
            assignee_id: $data['assignee_id'] ?? null,
            status: $data['status'] ?? null,
            priority: $data['priority'] ?? null,
            due_date: $data['due_date'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'title' => $this->title,
            'description' => $this->description,
            'assignee_id' => $this->assignee_id,
            'status' => $this->status,
            'priority' => $this->priority,
            'due_date' => $this->due_date,
        ], fn($value) => $value !== null);
    }
}
