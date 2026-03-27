<?php

namespace App\DTOs;

class SemesterDTO
{
    public function __construct(
        public string $name,
        public int $year,
        public string $start_date,
        public string $end_date,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            name: $data['name'],
            year: $data['year'],
            start_date: $data['start_date'],
            end_date: $data['end_date'],
        );
    }

    public function toArray(): array
    {
        return [
            'name'          => $this->name,
            'year'          => $this->year,
            'start_date'    => $this->start_date,
            'end_date'      => $this->end_date,
        ];
    }
}
