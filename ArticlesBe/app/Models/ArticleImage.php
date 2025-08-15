<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class ArticleImage extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'id', 
        'article_id', 
        'image_url', 
        'is_highlight', 
        'order'
    ];

    public function article() : BelongsTo
    {
        return $this->belongsTo(Article::class, 'article_id');
    }
}
