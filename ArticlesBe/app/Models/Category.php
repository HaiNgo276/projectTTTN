<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'id', 
        'category_name'
    ];

    public function subCategories() : HasMany
    {
        return $this->hasMany(SubCategory::class, 'category_id');
    }

    public function articles() : BelongsToMany
    {
        return $this->belongsToMany(Article::class, 'article_category');
    }
}
