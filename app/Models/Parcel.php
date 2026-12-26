<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Parcel extends Model
{
    use HasFactory;

    protected $fillable = [
        'tracking_number',
        'courier_company',
        'recipient_id',
        'courier_id',
        'compartment_id',
        'delivery_status',
        'deposited_at',
        'collected_at',
    ];

    protected function casts(): array
    {
        return [
            'deposited_at' => 'datetime',
            'collected_at' => 'datetime',
        ];
    }

    public function recipient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    public function courier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'courier_id');
    }

    public function compartment(): BelongsTo
    {
        return $this->belongsTo(Compartment::class, 'compartment_id');
    }

    public function pickupTokens(): HasMany
    {
        return $this->hasMany(PickupToken::class, 'parcel_id');
    }
}