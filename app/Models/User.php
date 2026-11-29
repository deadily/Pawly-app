<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Article;
use App\Models\Pet;

/**
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Pet[] $pets
 */

class User extends Authenticatable
{
    use Notifiable;

    protected $primaryKey = 'userID';
 
    protected $fillable = [
        'name', 
        'email', 
        'password_hash', 
        'role_id'
    ];

    protected $hidden = [
        'password_hash',
    ];

    public function getAuthIdentifierName()
    {
        return 'userID';
    }

    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    public function isAdmin(): bool
    {
        return $this->role_id === 1;
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function articles()
    {
        return $this->hasMany(Article::class, 'user_id');
    }

    public function pets()
    {
        return $this->belongsToMany(
            Pet::class,
            'user_pets',
            'user_id',
            'pet_id',
            'userID',
            'petID'
        );
    }
}