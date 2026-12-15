<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SitePage extends Model
{
    protected $fillable = ['key', 'copy', 'seo_title', 'seo_description', 'social_image', 'page_image', 'indexable', 'published'];

    protected function casts(): array
    {
        return ['copy' => 'array', 'indexable' => 'boolean', 'published' => 'boolean'];
    }
}
