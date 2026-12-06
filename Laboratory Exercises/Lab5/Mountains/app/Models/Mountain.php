<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mountain extends Model
{
    protected $guarded = ['id'];

    public function paths(): HasMany
    {
        return $this->hasMany(Path::class);
    }
}
