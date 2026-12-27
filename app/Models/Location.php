<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    public function trekRoute(): BelongsTo
    {
        return $this->belongsTo(TrekRoute::class);
    }

    public function trails(): HasMany
    {
        return $this->hasMany(Trail::class, 'start_location_id');
    }
}
