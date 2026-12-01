<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Thing extends Model
{
    protected $primaryKey = 'thingID';
    public $timestamps = false;

    protected $fillable = ['name', 'description', 'form_id', 'photo_url'];

    public function form()
    {
        return $this->belongsTo(Form::class, 'form_id', 'formID');
    }
}
