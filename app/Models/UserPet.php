<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserPet extends Model
{
    protected $table = 'user_pets';
    protected $primaryKey = 'coupleID';
    public const UPDATED_AT = null;

    protected $fillable = ['user_id', 'pet_id'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'userID');
    }

    public function pet()
    {
        return $this->belongsTo(Pet::class, 'pet_id', 'petID');
    }
}
