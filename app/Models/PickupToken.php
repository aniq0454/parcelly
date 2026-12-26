<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PickupToken extends Model
{
    use HasFactory;

    protected $fillable = [
        'parcel_id',
        'passcode_hash',
        'qr_code_url',
        'expires_at',
        'is_used',
        'is_delegated',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'is_used' => 'boolean',
            'is_delegated' => 'boolean',
        ];
    }

    public function parcel(): BelongsTo
    {
        return $this->belongsTo(Parcel::class, 'parcel_id');
    }
}