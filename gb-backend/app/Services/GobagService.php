<?php

namespace App\Services;

use Illuminate\Foundation\Http\FormRequest;

interface GobagService extends ModelService
{ 
    public function getCount(): int;
    public function validateChecklist(int $id, FormRequest $request): void;
}



