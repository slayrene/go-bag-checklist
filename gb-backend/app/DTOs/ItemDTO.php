<?php

namespace App\DTOs;

class ItemDTO
{
    public function __construct(
        public string $name,
        public int  $prescribe_quantity,
        public int  $category_id,
    ) {}

    public static function fromRequest(array $data) : self 
    {
        return new self(
            name: $data['name'],
            prescribe_quantity: $data['prescribe_quantity'],
            category_id: $data['category_id']
        );
    }

    public function toArray() : array
    {
        return [
            'name'                  => $this->name,
            'prescribe_quantity'    => $this->prescribe_quantity,
            'category_id'           => $this->category_id,
        ];
    }
}