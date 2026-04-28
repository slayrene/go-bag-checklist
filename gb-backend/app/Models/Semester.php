<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Semester extends Model
{
    /** @use HasFactory<\Database\Factories\SemesterFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'year',
        'start_date',
        'end_date',
    ];

    public function gobags(): HasMany
    {
        return $this->hasMany(Gobag::class);
    }
}
