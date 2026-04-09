<?php

namespace App\DTOs;

class GobagDTO
{
    public function __construct(
        public int $user_id,
        public int $semester_id,
        public string $status = 'draft',

        // FIELDS FOR gobag_item 
        public readonly array $item_id,
        public readonly array $initial,
        public readonly array $current,
        // public readonly array $quantity,
        public readonly array $remarks,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            user_id:     $data['user_id'],
            semester_id: $data['semester_id'],
            status:      $data['status'] ?? 'draft',
            item_id:     $data['item_id'],
            initial:     $data['initial'],
            current:     $data['current'],
            // quantity:    $data['quantity'],
            remarks:     $data['remarks'],
        );
    }

    public function toArray(): array
    {
        return [
            'user_id'     => $this->user_id,
            'semester_id' => $this->semester_id,
            'status'      => $this->status,
        ];
    }
}

