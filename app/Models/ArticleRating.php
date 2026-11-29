<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArticleRating extends Model
{
    protected $fillable = [
        'article_id',
        'user_id',
        'rating',
    ];
}
