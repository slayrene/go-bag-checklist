<?php

namespace App\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Foundation\Http\FormRequest;

interface GobagService extends ModelService
{ 
    public function getAuthorizedUserIds(): ?array;
    public function validatedGobags(): LengthAwarePaginator;
    public function getCount(): int;
    public function getValidatedCount(): int;
    public function getGobagsCount(): int;
    public function validateGobag(int $id, FormRequest $request): string;
    public function userGobags(int $id): LengthAwarePaginator;
}