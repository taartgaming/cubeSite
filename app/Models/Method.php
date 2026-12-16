<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Method extends Model
{
    protected $fillable = [
        'description',
    ];

    public function movesets(): HasMany
    {
        return $this->hasMany(Moveset::class);
    }
}
