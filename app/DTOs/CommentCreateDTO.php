<?php

namespace App\DTOs;

class CommentCreateDTO
{
    public function __construct(
        public string $content,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            content: $data['content'],
        );
    }

    public function toArray(): array
    {
        return [
            'content' => $this->content,
        ];
    }
}
