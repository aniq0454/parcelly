<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Compartment extends Model
{
    use HasFactory;

    protected $fillable = [
        'station_id',
        'compartment_number',
        'size_category',
        'availability_status',
    ];

    public function station(): BelongsTo
    {
        return $this->belongsTo(LockerStation::class, 'station_id');
    }

    public function activeParcel(): HasOne
    {
        return $this->hasOne(Parcel::class, 'compartment_id')
            ->whereIn('delivery_status', ['deposited', 'ready_for_pickup', 'overdue']);
    }
}