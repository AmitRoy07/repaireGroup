<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Technician extends Model
{
    protected $fillable = ['name', 'phone', 'specialization', 'active'];

    protected function casts(): array
    {
        return ['active' => 'boolean'];
    }
}
