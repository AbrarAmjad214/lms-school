<?php

namespace App\Models;

use Eloquent;

/**
 * Lga Model - Represents a Local Government Area
 * Each LGA belongs to a State
 */
class Lga extends Eloquent
{
    // Mass assignable attributes for Lga table
    protected $fillable = ['state_id', 'name'];

    /**
     * Relationship: Each LGA belongs to one State
     * @return BelongsTo - Relationship to State model
     */
    public function state()
    {
        return $this->belongsTo(State::class, 'state_id');
    }

    public function ministry()
    {
       // return $this->hasMany(Ministry::class);
    }
}
