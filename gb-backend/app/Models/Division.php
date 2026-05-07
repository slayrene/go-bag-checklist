<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Division extends Model
{
    /** @use HasFactory<\Database\Factories\DivisionFactory> */
    use HasFactory, LogsActivity;

    protected $fillable = [
        'code',
        'name',
        'user_id',
    ];

    public function representative(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name'])
            ->logOnlyDirty()       // only changed fields
            ->useLogName('Division')
            ->setDescriptionForEvent(function (string $eventName) {
                $user = auth()->user()?->name ?? 'System';

                return match ($eventName) {
                    'created' => "{$user} created Division: {$this->name}",
                    'updated' => "{$user} updated Division: {$this->name}",
                    'deleted' => "{$user} deleted Division: {$this->name}",
                };
            });
    }
}
