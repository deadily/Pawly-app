<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Pet[] $pets
 */
class User extends Authenticatable
{
    use Notifiable;

    public const ROLE_ADMIN = 1;
    public const ROLE_USER = 2;

    protected $primaryKey = 'userID';

    protected $fillable = [
        'name',
        'email',
        'password_hash',
        'role_id',
    ];

    protected $hidden = [
        'password_hash',
    ];

    protected function casts(): array
    {
        return [
            'role_id' => 'integer',
        ];
    }

    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    public function isAdmin(): bool
    {
        return $this->role_id === self::ROLE_ADMIN;
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id', 'roleID');
    }

    public function articles()
    {
        return $this->hasMany(Article::class, 'user_id', 'userID');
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
