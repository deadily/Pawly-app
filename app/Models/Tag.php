<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    public $timestamps = false;

    // Укажите здесь точное имя первичного ключа из таблицы tags (например, 'tagID' или 'tag_id')
    protected $primaryKey = 'tagID'; 

    protected $fillable = ['name'];
}