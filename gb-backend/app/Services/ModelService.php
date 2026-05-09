<?php

namespace App\Services;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ModelService
{
    public function index(string $search, int $entries): LengthAwarePaginator;
    public function store(FormRequest $request) : void;
    public function show($id) : array;
    public function update(FormRequest $request, $id) : void;
    public function delete($id) : void;
}