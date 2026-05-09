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
use Illuminate\Database\Eloquent\Builder;

class UserImpl implements UserService
{
    public function index(string $search, int $entries): LengthAwarePaginator
    {
        return User::with([ 'position:id,name', 'divisions:id,name,code'])
                    ->when($search, fn($query) => $query->whereFullText(
                        'name', $search . '*',
                        ['mode' => 'boolean']
                    ))
                    ->withCount('gobags')
                    ->select('id', 'name', 'email', 'position_id', 'created_at')
                    ->orderBy('created_at', 'desc')
                    ->paginate($entries)
                    ->through(fn (User $user) => $this->convertToDTO($user));
    }

    public function show($id): array
    {
        $user = User::select('id', 'name', 'email')
                ->with(['divisions:id,name'])
                ->findOrFail($id);


        $division = $user->divisions->first();

        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'roles' => $user->getRoleNames(),
            'division' => $division ? [
                'id' => $division->id,
                'name' => $division->name,
            ] : null,
        ];
    }

    public function getCount(): int
    {
        return User::count();
    }

    public function usersWithNoCurrentYearGobag(): array
    {
        return User::with(['divisions:id,name'])
            ->whereDoesntHave('gobags', fn(Builder $query) => $query
                ->whereHas('semester', fn(Builder $q) => $q->where('year', now()->year))
                ->orWhereYear('gobags.created_at', now()->year)
            )
            ->orderBy('name')
            ->get(['id', 'name', 'email'])
            ->map(fn(User $user) => [
                'id'       => $user->id,
                'name'     => $user->name,
                'email'    => $user->email,
                'division' => $user->divisions->first()?->only(['id', 'name']),
            ])
            ->values()
            ->toArray();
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
            $division = $this->getCurrentDivision($user);
            $oldDivisionId = $division ? $division->id : null;

            // Prepare update data
            $user->update($dto->toArray());

            // Sync division and roles after update
            $this->syncDivision($user, $dto->division_id, $oldDivisionId);
            $this->syncRoles($user, $dto->roles);
        });
    }

    public function delete($id): void
    {
        DB::transaction(function () use ($id) {
            User::findOrFail($id)->delete();
        });
    }

    public function me($request)
    {
        $user = $request->user();

        if (!$user) {
            return null;
        }

        $division = $this->getCurrentDivision($user);

        return [
            'id'    => $user->id,
            'name'  => $user->name,
            'email' => $user->email,
            'roles' => $user->getRoleNames(),
            'permissions' => $user->getAllPermissions()->pluck('name'),
            'division'    => $division ? [
                'id'   => $division->id,
                'name' => $division->name,
                'code' => $division->code,
            ] : null,
        ];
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
                'code' => $user->divisions->first()->code,
            ] : null,
            'created_at' => $user->created_at,
        ];
    }

    private function getCurrentDivision(User $user): ?Division
    {
        return $user->divisions->first();
    }

    private function syncDivision(User $user, ?int $newDivisionId, ?int $oldDivisionId): void
    {
        if (empty($newDivisionId)) {
            return;
        }

        // If division changed and user was the old division's representative, clear it
        if ($oldDivisionId && $oldDivisionId !== $newDivisionId) {
            Division::where('user_id', $user->id)
                ->where('id', $oldDivisionId)
                ->update(['user_id' => null]);
        }

        $user->divisions()->sync([$newDivisionId]);
    }

    private function syncRoles(User $user, ?array $roles): void
    {
        if (empty($roles)) {
            return;
        }

        $user->syncRoles($roles);
    }
}
