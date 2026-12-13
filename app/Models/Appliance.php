<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Appliance extends Model
{
    protected $guarded = ['id'];

    public function displayName(): string
    {
        return implode(' · ', array_filter([$this->name, $this->brand, $this->model_number, $this->serial_number, '#'.$this->getKey()]));
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
