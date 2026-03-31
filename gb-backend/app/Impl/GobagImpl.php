<?php


namespace App\Impl;


use App\Models\Gobag;
use App\Services\GobagService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;


class GobagImpl implements GobagService
{
    public function index(): array
    {
        return Gobag::with(['user', 'semester', 'items'])
                    ->get()
                    ->toArray();
    }


    public function show($id): array
    {
        $gobag = Gobag::with(['user', 'semester', 'items'])->findOrFail($id);

        return $gobag->toArray();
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
            Gobag::findOrFail($id)->delete();
        });
    }
}



