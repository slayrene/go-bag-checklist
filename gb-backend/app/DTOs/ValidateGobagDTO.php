<?php

namespace App\DTOs;

class ValidateGobagDTO
{
    public function __construct(
        public readonly array $is_checked,
        public readonly array $div_rep_remarks,
    ) {}

    public static function formRequest(array $data): self
    {
        return new self(
            is_checked:      $data['is_checked'],
            div_rep_remarks: $data['div_rep_remarks'] ?? null
        );
    }
}

