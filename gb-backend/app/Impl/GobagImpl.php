<?php

namespace App\Impl;

use App\DTOs\GobagDTO;
use App\DTOs\ValidateGobagDTO;
use App\Models\Gobag;
use App\Models\User;
use App\Services\GobagService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class GobagImpl implements GobagService
{
    /**
     * Get the user IDs that the authenticated user can see gobags for
     * based on division.
     * If user has 'admin' role, return null (no filtering needed)
     * Otherwise, return user IDs from the authenticated user's divisions
     */
    public function getAuthorizedUserIds(): ?array
    {
        $user = Auth::user();
       
        // Check if user has 'admin' role 
        if ($user->hasRole('Super Admin')) {
            return null;
        }

        // Get the user's division IDs
        $divisionIds = $this->getUserDivisionId($user);

        // Get all user IDs from the authenticated user's divisions
        $userIds = DB::table('division_user')
                    ->whereIn('division_id', $divisionIds)
                    ->pluck('user_id')
                    ->toArray();
        
        return $userIds;
    }

    // RETURNS PAGINATED GOBAG
    public function index(string $search, int $entries): LengthAwarePaginator
    {
        $inputControl = [
            'search' => $search,
            'entries' => $entries
        ];

        return $this->paginateGobagsByStatus('submitted', $inputControl, request()->query('division_id'));
    }

    // RETURNS PAGINATED VALIDATED GOBAG
    public function validatedGobags(): LengthAwarePaginator
    {
        return $this->paginateGobagsByStatus('validated', request()->query('division_id'));
    }

    public function getCount(): int
    {  
        $query = Gobag::where('status', 'submitted');

        // Apply division-based filtering
        $accessibleUserIds = $this->getAuthorizedUserIds(); 
        if ($accessibleUserIds !== null) {
            $query->whereIn('user_id', $accessibleUserIds);
        }

        return $query->count();
    }

    public function getValidatedCount(): int
    {   
        return Gobag::where('status', 'validated')->count();
    }

    public function getGobagsCount(): int
    {   
        return Gobag::count();
    }

    public function show($id): array
    {
        $gobag = Gobag::with(['user', 'semester', 'items'])->findOrFail($id);

        return $gobag->toArray();
    }

    public function userGobags(int $id): LengthAwarePaginator 
    {
        return Gobag::where('user_id', $id)
        ->paginate(10, [
            'id',
            'status',
            'user_id',
            'semester_id',
            'created_at'
        ])->through(fn($gobag) => $this->convertToDTO($gobag));
    }

    // STORE GOBAG TO DATABASE
    public function store(FormRequest $request): void
    {
        // CONVERT INPUT REQUEST TO DTO
        $dto = GobagDTO::fromRequest($request->validated());

        // START TRANSACTION
        $gobag = DB::transaction(function() use($dto) {
            // CREATE GOBAG USING DTO
            $gobag = Gobag::create($dto->toArray());

            // MAP ITEMS BEFORE ATTACHING TO GOBAG
            $items = $this->mapItems($dto);

            // ATTACH ITEMS TO NEWLY CREATED GOBAG
            $gobag->items()->attach($items);

            return $gobag;
        });

        activity('[Gobag]')->causedBy(auth()->user())
                            ->performedOn($gobag)
                            ->withProperties([
                                'event' => 'submitted',
                            ])
                            ->log('Submitted a new gobag');
    }

    public function update(FormRequest $request, $id): void
    {
        // CONVERT INPUT REQUEST TO DTO
        $dto = GobagDTO::fromRequest($request->validated());

        $gobag = DB::transaction(function () use ($dto, $id) {
            // FIND GOBAG TO UPDATE
            $gobag = Gobag::findOrFail($id, ['id']);

            // UPDATE GOBAG CORE FIELDS (e.g. semester)
            $gobag->update([
                ...$dto->toArray(),
                'status' => 'submitted'
            ]);

            // MAP ITEMS FOR PIVOT UPDATE
            $items = $this->mapItems($dto);

            // SYNC ITEM LIST AND PIVOT VALUES
            $gobag->items()->sync($items);

            return $gobag;
        });

        activity('[Gobag]')->causedBy(auth()->user())
                            ->performedOn($gobag)
                            ->withProperties([
                                'event' => 'updated',
                            ])
                            ->log('Updated a gobag');
    }

    // VALIDATE SUBMITTED GOBAG
    public function validateGobag(int $id, FormRequest $request): string 
    {
        // CONVERT VALIDATED REQUEST INTO A DTO
        $dto = ValidateGobagDTO::formRequest($request->validated());
        $status = $this->processStatus($dto);

        $gobag = DB::transaction(function() use($id, $dto, $status) {
            // FIND GOBAG AND GET ONLY THE ID
            $gobag = Gobag::where('id', $id)->first(['id']);

            // UPDATE GOBAG STATUS TO VALIDATED
            $gobag->update(['status' => $status]);

            // mapUpdates() RETURNS A CLEAN ARRAY FOR VALIDATION UPDATES 
            $updates = $this->mapUpdates($gobag, $dto);
            
            // SYNC THE UPDATES WITHOUT DETACHING THE ITEMS
            $gobag->items()->syncWithoutDetaching($updates);

            return $gobag;
        });

        activity('[Gobag]')->causedBy(auth()->user())
                            ->performedOn($gobag)
                            ->withProperties([
                                'event' => 'validated',
                            ])
                            ->log('Validated a gobag');
        return $status;
    }

    public function delete($id): void
    {
        $gobag = Gobag::findOrFail($id);

        DB::transaction(function () use ($gobag) {
            $gobag->delete();
        });

        activity('[Gobag]')
            ->causedBy(auth()->user())
            ->performedOn($gobag)
            ->withProperties([
                'event' => 'deleted',
            ])
            ->log('Deleted a gobag');
    }

    // MAP (FLAT) ITEMS, QUANTITY, AND REMARKS
    private function mapItems(GobagDTO $dto) {
        $items = collect($dto->item_id)->mapWithKeys(fn($itemId, $index) => [
            $itemId => [
                'initial'  => $dto->initial[$index],
                'current'  => $dto->current[$index],
                // 'quantity' => $dto->quantity[$index],
                'remarks'  => $dto->remarks[$index] ?? null,
            ]
        ])->toArray();

        return $items;
    }

    /**
     * PLUCK OR GET ALL THE ITEMS ID THEN
     * ITERATES THE IDS AND MAPS EACH ITEM ID AS THE KEY
     * WITH ITS CORRESPONDING is_checked and div_rep_remarks
     * VALUE FROM THE REQUEST BASED ON THE SAME INDEX POSITION,
     * THEN CONVERTS TO ARRAY
     **/
    private function mapUpdates(Gobag $gobag, ValidateGobagDTO $dto) {
        $updates = $gobag->items->pluck('id')
                ->mapWithKeys(fn($itemId, $index) => [
                    $itemId => [
                        'is_checked'      => $dto->is_checked[$index],
                        'div_rep_remarks' => $dto->div_rep_remarks[$index] ?? null,
                    ]
                ])->toArray();
        
        return $updates;
    }

    // RETURN A FINAL STATUS OF GOBAG
    private function processStatus(ValidateGobagDTO $dto) {
        if (in_array(false, $dto->is_checked, strict: true)) return 'rejected';
        
        return 'validated';
    }

    // CONVERT GOBAG OBJECT TO DTO
    private function convertToDTO(Gobag $gobag) {
        return [
            'id'     => $gobag->id,
            'status' => $gobag->status,
            'user'   => [
                'name'      => $gobag->user->name,
                'email'     => $gobag->user->email,
                'division'  => $gobag->user->divisions[0] ?? null,
            ],
            'items'  => $gobag->items->map(fn($item) => [
                'name'       => $item->name,
                'initial'    => $item->pivot->initial,
                'current'    => $item->pivot->current,
                'is_checked' => $item->pivot->is_checked,
                'remarks'    => $item->pivot->remarks,
                'div_rep_remarks' => $item->pivot->div_rep_remarks,
            ]),
            'semester'   => $gobag->semester->only('name'),
            'created_at' => $gobag->created_at,
        ];
    }

    // Apply division-based filtering to a query
    private function paginateGobagsByStatus(string $status, array $inputControl, ?int $divisionId = null): LengthAwarePaginator
    {
        $query = Gobag::whereRelation('user', fn($query) => 
            $query->where('name', 'LIKE', '%'.$inputControl['search'].'%')
        )
        ->orWhereRelation('semester', fn($query) => 
            $query->where('name', 'LIKE', '%'.$inputControl['search'].'%'))
        ->where('status', $status);

        // Apply division-based filtering
        $accessibleUserIds = $this->getAuthorizedUserIds();
        if ($accessibleUserIds !== null) {
            $query->whereIn('user_id', $accessibleUserIds);
        }

        $this->scopeByDivision($query, $divisionId);

        return $query->paginate($inputControl['entries'], [
            'id',
            'user_id',
            'semester_id',
            'created_at'
        ])->through(fn($gobag) => $this->convertToDTO($gobag));
    }

    public function scopeByDivision($query, $divisionId)
    {
        return $query->when($divisionId, function ($q) use ($divisionId) {
            $q->whereHas('user.divisions', function ($q) use ($divisionId) {
                $q->where('divisions.id', $divisionId);
            });
        });
    }

    // Get division ID for a user
    private function getUserDivisionId(User $user)
    {
        return $user->divisions->pluck('id');
    }
}