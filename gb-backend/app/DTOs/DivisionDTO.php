<?php

namespace App\DTOs;

class DivisionDTO
{
	public function __construct(
		public readonly string $code,
		public readonly string $name,
		public readonly ?int $user_id = null,
	) {}

	public static function fromRequest(array $data): self
	{
		return new self(
			code: $data['code'],
			name: $data['name'],
			user_id: $data['user_id'] ?? null,
		);
	}

	public function toArray(): array
	{
		return [
			'code' => $this->code,
			'name' => $this->name,
			'user_id' => $this->user_id,
		];
	}
}
