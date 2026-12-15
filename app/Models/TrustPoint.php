<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrustPoint extends Model
{
    protected $guarded = ['id'];

    public const ICONS = [
        'shield' => 'Shield',
        'tools' => 'Tools',
        'gear' => 'Gear',
        'clock' => 'Clock',
        'building' => 'Building',
        'award' => 'Award',
        'calendar' => 'Calendar',
    ];
}
