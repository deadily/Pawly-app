<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    public $timestamps = false;

    protected $primaryKey = 'articleID';

    protected $fillable = [
        'user_id',
        'title',
        'content',
        'banner_photo_url',
        'tag_id',
        'is_approved',
    ];

    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id', 'userID');
    }

    public function tag()
    {
        return $this->belongsTo(Tag::class, 'tag_id', 'tagID');
    }
}
