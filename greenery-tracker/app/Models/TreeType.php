<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TreeType extends Model
{
    protected $fillable = ['name', 'description'];

    public function events(): HasMany
    {
        return $this->hasMany(PlantationEvent::class);
    }
}
