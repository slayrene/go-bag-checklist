<?php

namespace App\Impl;

use App\Models\Gobag;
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
                'gobags' => $user->gobags()->count(),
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

    // GET USER'S GOBAGS
    public function gobags($id) 
    {
        return Gobag::where('user_id', $id)
                    ->get(['id', 'semester_id'])
                    ->map(fn($gobag) => $this->gobagsDTO($gobag));
                    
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

    // CONVERT GOBAG OBJECT TO DTO
    private function gobagsDTO(Gobag $gobag): array {
        return [
            'semester' => $gobag->semester->name,
            'item_count' => $gobag->items()->count(),
            'items'    => $gobag->items->map(fn($item) => [
                'name' => $item->name
            ])
        ];
    }
}
