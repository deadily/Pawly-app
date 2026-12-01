<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Type extends Model
{
    protected $primaryKey = 'typeID';
    public $timestamps = false;

    protected $fillable = ['name', 'icon_url'];
}
