<?php

namespace App\Services;

use Illuminate\Foundation\Http\FormRequest;

interface ModelService
{
    public function index(); // TEMPORARILY REMOVE STRICT RETURN TYPE
    public function store(FormRequest $request) : void;
    public function show($id) : array;
    public function update(FormRequest $request, $id) : void;
    public function delete($id) : void;
}