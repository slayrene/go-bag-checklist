<?php

namespace App\Services;

interface CategoryService extends ModelService
{
    public function withItems(string $search = '', int $entries = 10): array;
}