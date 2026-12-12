<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SitePage extends Model
{
    protected $fillable = ['copy', 'seo_title', 'seo_description', 'social_image', 'indexable'];

    protected function casts(): array
    {
        return ['copy' => 'array', 'indexable' => 'boolean'];
    }
}
