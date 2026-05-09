<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Position extends Model
{
    /** @use HasFactory<\Database\Factories\PositionFactory> */
    use HasFactory, LogsActivity;

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name'])
            ->logOnlyDirty()       // only changed fields
            ->useLogName('Positions')
            ->setDescriptionForEvent(function (string $eventName) {
                $user = auth()->user()?->name ?? 'System';

                return match ($eventName) {
                    'created' => "{$user} created Position: {$this->name}",
                    'updated' => "{$user} updated Position: {$this->name}",
                    'deleted' => "{$user} deleted Position: {$this->name}",
                };
            });
    }
}
