<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Item extends Model
{
    /** @use HasFactory<\Database\Factories\ItemFactory> */
    use HasFactory, LogsActivity;

    protected $fillable = [
        'name',
        'prescribe_quantity',
        'category_id',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function gobags(): BelongsToMany
    {
        return $this->belongsToMany(Gobag::class)
                    ->using(GobagItem::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name'])
            ->logOnlyDirty()       // only changed fields
            ->useLogName('Items')
            ->setDescriptionForEvent(function (string $eventName) {
                $user = auth()->user()?->name ?? 'System';

                return match ($eventName) {
                    'created' => "{$user} created Item: {$this->name}",
                    'updated' => "{$user} updated Item: {$this->name}",
                    'deleted' => "{$user} deleted Item: {$this->name}",
                };
            });
    }
}
