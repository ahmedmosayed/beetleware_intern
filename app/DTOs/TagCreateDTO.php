<?php

namespace App\DTOs;

class TagCreateDTO
{
    public function __construct(
        public string $name,
        public ?string $color = null,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            name: $data['name'],
            color: $data['color'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'color' => $this->color,
        ];
    }
}
