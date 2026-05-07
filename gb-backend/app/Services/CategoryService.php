<?php

namespace App\Services;

interface CategoryService extends ModelService
{
    public function getAll(): array;
}