<?php

namespace App\Repositories;

use App\Models\Nationality;
use App\Models\State;
use App\Models\Lga;

class LocationRepo
{
    public function getStates()
    {
        return State::all();
    }

    public function getAllStates()
    {
        return State::orderBy('name', 'asc')->get();
    }

    public function getAllNationals()
    {
        return Nationality::orderBy('name', 'asc')->get();
    }

    /**
     * Get all LGAs (Local Government Areas) for a specific State
     * 
     * @param int $state_id - The ID of the State
     * @return Collection - Collection of LGA models ordered by name
     */
    public function getLGAs($state_id)
    {
        // Query LGAs table where state_id matches, ordered alphabetically by name
        return Lga::where('state_id', $state_id)->orderBy('name', 'asc')->get();
    }

}