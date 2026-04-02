<?php

namespace App\DTOs;

class RoleDTO
{
    // CREATE NEW RoleDTO
    public function __construct(
        public readonly string $name,
        public readonly array $permissionId,
    ){}

    /**
     * CONVERT RAW DATA
     * TO RoleDTO
     */
    public static function formData(array $data): self
    {
        return new self(
            name: $data['name'],
            permissionId: $data['permission_id'],
        );
    }

    /**
     * MAP THE FIELDS
     * BACK TO ARRAY 
     */
    public function toArray(): array
    {
        return [
            'name'          => $this->name,
            'permission_id' => $this->permissionId,
        ];
    }
}