<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $table = 'news';

    protected $fillable = [
        'medium_id',
        'category_id',
        'author_id',
        'title',
        'slug',
        'featured_image',
        'featured_image_thumbnail', // ✅ added
        'meta_title',
        'meta_keywords',
        'meta_description',
        'description',
        'status',
        'published_at',
    ];
    public function medium()
{
    return $this->belongsTo(\App\Models\Medium::class);
}

}