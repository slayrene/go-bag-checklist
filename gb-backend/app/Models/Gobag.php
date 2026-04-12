<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;

class Gobag extends Model
{
    /** @use HasFactory<\Database\Factories\GobagFactory> */
    use HasFactory;

    protected static function booted(): void
    {
        static::creating(function (self $gobag): void {
            $authenticatedUserId = Auth::id();

            if ($authenticatedUserId === null) {
                throw new AuthenticationException('Unauthenticated.');
            }

            $gobag->user_id = $authenticatedUserId;
        });
    }

    protected $fillable = [
        'user_id',
        'semester_id',
        'status',
        'submitted_at',
    ];

    protected $attributes = [
        'status' => 'submitted'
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
                    ->withPivot(['initial', 'current', 'is_checked', 'remarks', 'div_rep_remarks'])
                    ->using(GobagItem::class);
    }
}
