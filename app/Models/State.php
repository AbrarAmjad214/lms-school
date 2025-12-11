<?php

namespace App\Models;

use Eloquent;

/**
 * State Model - Represents a State/Region
 * Each State has many Local Government Areas (LGAs)
 */
class State extends Eloquent
{
    // Mass assignable attributes for States table
    protected $fillable = ['name'];

    /**
     * Relationship: Each State has many LGAs
     * @return HasMany - Collection of LGA models related by state_id
     */
    public function lgas()
    {
        return $this->hasMany(Lga::class, 'state_id');
    }

    public function ministry()
    {
       // return $this->hasMany(Ministry::class);
    }
}
