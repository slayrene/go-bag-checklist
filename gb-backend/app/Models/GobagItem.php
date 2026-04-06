<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class GobagItem extends Pivot
{
    protected $table = 'gobag_item';

    protected $fillable = [
        'gobag_id', 
        'item_id', 
        'initial',
        'current',
        'quantity', 
        'is_checked', 
        'remarks'
    ];
}