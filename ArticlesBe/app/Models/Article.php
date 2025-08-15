<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Article extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'id', 
        'title', 
        'content', 
        'author', 
        'created_at', 
        'updated_at'
    ];

    public function images() : HasMany
    {
        return $this->hasMany(ArticleImage::class, 'article_id');
    }

    public function categories() : BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'article_category');
    }
}
