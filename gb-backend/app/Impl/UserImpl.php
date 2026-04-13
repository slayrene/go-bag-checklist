<?php

namespace App\Impl;

use App\Services\UserService;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;

class UserImpl implements UserService
{
    public function index(): array
    {
        return User::orderBy('name')->get()->map(function ($user) {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'roles' => $user->getRoleNames(),
                'position' => $user->position ? [
                    'id' => $user->position->id,
                    'name' => $user->position->name,
                ] : null,
                'division' => $user->division ? [
                    'id' => $user->division->id,
                    'name' => $user->division->name,
                ] : null,
            ];
        })->toArray();
    }

    public function show($id): array
    {
        $user = User::findOrFail($id);

        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'roles' => $user->getRoleNames(),
            'division' => $user->division ? [
                'id' => $user->division->id,
                'name' => $user->division->name,
            ] : null,
        ];
    }

    public function store(FormRequest $request): void
    {

    }

    public function update(FormRequest $request, $id): void
    {

    }

    public function delete($id): void
    {
        DB::transaction(function () use ($id) {
            User::findOrFail($id)->delete();
        });
    }
}
