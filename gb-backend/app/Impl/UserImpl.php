<?php

namespace App\Impl;

use App\DTOs\UserDTO;
use App\Models\Division;
use App\Models\Gobag;
use App\Services\UserService;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;

class UserImpl implements UserService
{
    public function index(): LengthAwarePaginator
    {
        return User::with('position', 'divisions')
            ->withCount('gobags')
            ->select('id', 'name', 'email', 'position_id', 'created_at')
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->through(fn (User $user) => $this->convertToDTO($user));
    }

    public function show($id): array
    {
        $user = User::findOrFail($id);

        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'roles' => $user->getRoleNames(),
            'division' => $user->divisions->isNotEmpty() ? [
                'id' => $user->divisions->first()->id,
                'name' => $user->divisions->first()->name,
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
        DB::transaction(function () use ($request) {
            $dto = UserDTO::fromRequest($request->validated());
            
            // Create user with validated data
            $user = User::create($dto->toArray());

            // Assign division if provided
            if (!empty($dto->division_id)) {
                $user->divisions()->attach($dto->division_id);
            }

            // Assign roles if provided
            if (!empty($dto->roles)) {
                $user->syncRoles($dto->roles);
            }
        });
    }

    public function update(FormRequest $request, $id): void
    {
        DB::transaction(function () use ($request, $id) {
            $dto = UserDTO::fromRequest($request->validated());
            $user = User::findOrFail($id);

            // Get old division before update
            $oldDivisionId = null;
            if ($user->divisions->isNotEmpty()) {
                $oldDivisionId = $user->divisions->first()->id;
            }

            // Prepare update data
            $updateData = $dto->toArray();

            $user->update($updateData);

            // Sync division if provided
            if (!empty($dto->division_id)) {
                $newDivisionId = $dto->division_id;
                
                // If division changed and user was the old division's representative, clear it
                if ($oldDivisionId && $oldDivisionId !== $newDivisionId) {
                    Division::where('user_id', $user->id)
                            ->where('id', $oldDivisionId)
                            ->update(['user_id' => null]);
                }
                
                $user->divisions()->sync([$newDivisionId]);
            }

            // Sync roles if provided
            if (!empty($dto->roles)) {
                $user->syncRoles($dto->roles);
            }
        });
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

    // CONVERT USER OBJECT TO DTO
    private function convertToDTO(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'gobags' => $user->gobags()->count(),
            'roles' => $user->getRoleNames(),
            'position' => $user->position ? [
                'id' => $user->position->id,
                'name' => $user->position->name,
            ] : null,
            'division' => $user->divisions->isNotEmpty() ? [
                'id' => $user->divisions->first()->id,
                'name' => $user->divisions->first()->name,
            ] : null,
            'created_at' => $user->created_at,
        ];
    }
}
