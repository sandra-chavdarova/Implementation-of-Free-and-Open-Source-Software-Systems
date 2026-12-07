<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Theater extends Model
{
    protected $guarded = ['id'];

    public function plays(): HasMany
    {
        return $this->hasMany(Play::class);
    }

}
