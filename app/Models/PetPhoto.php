<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PetPhoto extends Model
{
    protected $primaryKey = 'photoID';
    public const UPDATED_AT = null;

    protected $fillable = [
        'pet_id',
        'photo_url',
    ];

    public function pet()
    {
        return $this->belongsTo(Pet::class, 'pet_id', 'petID');
    }
}
