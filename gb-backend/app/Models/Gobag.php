<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Model;

class Gobag extends Model
{
    /** @use HasFactory<\Database\Factories\GobagFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'user_id',
        'semester_id',
        'status',
        'submitted_at',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    public function items(): BelongsToMany
    {
        return $this->belongsToMany(Item::class)
                    ->withPivot(['initial', 'current', 'quantity'])
                    ->using(GobagItem::class);
    }
}
