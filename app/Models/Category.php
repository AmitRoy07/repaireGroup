<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $guarded = ['id'];

    public function faqs()
    {
        return $this->hasMany(Faq::class);
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }
}
