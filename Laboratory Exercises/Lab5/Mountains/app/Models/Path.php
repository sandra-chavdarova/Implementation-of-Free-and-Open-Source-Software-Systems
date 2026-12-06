<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Path extends Model
{
    protected $guarded = ['id'];

    public function mountain(): BelongsTo
    {
        return $this->belongsTo(Mountain::class);
    }
}

