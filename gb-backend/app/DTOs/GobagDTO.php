<?php

namespace App\DTOs;

class GobagDTO
{
    public function __construct(
        public int $user_id,
        public int $semester_id,
        public string $status = 'draft',
    ) {}


    public static function fromRequest(array $data): self
    {
        return new self(
            user_id:        $data['user_id'],
            semester_id:    $data['semester_id'],
            status:         $data['status'] ?? 'draft',
        );
    }


    public function toArray(): array
    {
        return [
            'user_id'       => $this->user_id,
            'semester_id'   => $this->semester_id,
            'status'        => $this->status,
        ];
    }
}



