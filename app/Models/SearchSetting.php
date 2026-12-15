<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SearchSetting extends Model
{
    protected $fillable = ['id', 'sitemap_enabled', 'include_sitemap_in_robots', 'robots_rules', 'extra_paths'];

    protected function casts(): array
    {
        return ['sitemap_enabled' => 'boolean', 'include_sitemap_in_robots' => 'boolean'];
    }
}
