<?php

namespace App\DTOs;

class CategoryDTO
{
    public function __construct (
        public readonly string $name,
    ) {}

    public static function fromRequest(array $data) : self
    {
        return new self(
            name: $data['name']
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
        ];
    }
}