<?php

namespace App\DTOs;

class GobagDTO
{
    public function __construct(
        public int $semester_id,

        // FIELDS FOR gobag_item 
        public readonly array $item_id,
        public readonly array $initial,
        public readonly array $current,
        // public readonly array $quantity,
        public readonly array $remarks
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            semester_id: $data['semester_id'],
            item_id:     $data['item_id'],
            initial:     $data['initial'],
            current:     $data['current'],
            // quantity:    $data['quantity'],
            remarks:     $data['remarks']
        );
    }

    public function toArray(): array
    {
        return [
            'semester_id' => $this->semester_id
        ];
    }
}

