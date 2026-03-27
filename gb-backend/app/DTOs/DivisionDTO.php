<?php

namespace App\DTOs;

class DivisionDTO
{
	public function __construct(
		public string $code,
		public string $name,
	) {}

	public static function fromRequest(array $data): self
	{
		return new self(
			code: $data['code'],
			name: $data['name'],
		);
	}

	public function toArray(): array
	{
		return [
			'code' => $this->code,
			'name' => $this->name,
		];
	}
}
