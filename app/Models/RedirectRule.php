<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RedirectRule extends Model
{
    protected $fillable = ['source', 'destination', 'status', 'active'];

    protected function casts(): array
    {
        return ['status' => 'integer', 'active' => 'boolean'];
    }
}
