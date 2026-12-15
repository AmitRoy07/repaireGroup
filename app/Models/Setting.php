<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $guarded = ['id'];

    public static function current(): self
    {
        $attributes = request()->attributes;
        if (! $attributes->has(self::class)) {
            $attributes->set(self::class, self::first() ?? new self(['business_name' => 'Repair Group']));
        }

        return $attributes->get(self::class);
    }

    protected function casts(): array
    {
        return ['social_links' => 'array'];
    }
}
