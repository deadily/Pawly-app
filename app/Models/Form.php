<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Form extends Model
{
    protected $primaryKey = 'formID';
    public $timestamps = false;

    protected $fillable = ['name', 'description'];

    public function things()
    {
        return $this->hasMany(Thing::class, 'form_id', 'formID');
    }
}
