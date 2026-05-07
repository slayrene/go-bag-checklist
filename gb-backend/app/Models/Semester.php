<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Semester extends Model
{
    /** @use HasFactory<\Database\Factories\SemesterFactory> */
    use HasFactory, LogsActivity;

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

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name'])
            ->logOnlyDirty()       // only changed fields
            ->useLogName('Semesters')
            ->setDescriptionForEvent(function (string $eventName) {
                $user = auth()->user()?->name ?? 'System';

                return match ($eventName) {
                    'created' => "{$user} created Semester: {$this->name}",
                    'updated' => "{$user} updated Semester: {$this->name}",
                    'deleted' => "{$user} deleted Semester: {$this->name}",
                };
            });
    }
}