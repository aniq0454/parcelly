<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LockerStation extends Model
{
    use HasFactory;

    protected $fillable = [
        'station_name',
        'location_description',
        'total_compartments',
        'status',
    ];

    public function compartments(): HasMany
    {
        return $this->hasMany(Compartment::class, 'station_id');
    }
}