<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organization extends Model
{
    protected $fillable = ['name', 'type', 'description'];

    public const TYPE_COMMUNITY_LEADER = 'community_leader';
    public const TYPE_ENVIRONMENTAL = 'environmental_organization';

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
