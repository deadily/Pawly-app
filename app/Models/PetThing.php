<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PetThing extends Model
{
    protected $table = 'pet_things';
    protected $primaryKey = 'ownID';
    public const UPDATED_AT = null;

    protected $fillable = ['pet_id', 'thing_id'];

    public function pet()
    {
        return $this->belongsTo(Pet::class, 'pet_id', 'petID');
    }

    public function thing()
    {
        return $this->belongsTo(Thing::class, 'thing_id', 'thingID');
    }
}
