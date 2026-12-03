<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WasteTransport extends Model
{
    /**
     * Kolom yang boleh diisi secara mass assignment.
     */
    protected $fillable = [
        'transport_code',
        'transport_date',
        'origin',
        'destination',
        'waste_type',
        'weight',
        'vehicle_number',
        'driver_name',
        'officer_id',
        'status',
        'description',
        'tracking_started_at',
        'tracking_stopped_at',
    ];

    /**
     * Konversi tipe data otomatis.
     */
    protected function casts(): array
    {
        return [
            'transport_date' => 'date',
            'weight' => 'decimal:2',
            'tracking_started_at' => 'datetime',
            'tracking_stopped_at' => 'datetime',
        ];
    }

    /**
     * Relasi pengangkutan dengan Petugas.
     */
    public function officer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'officer_id');
    }

    /**
     * Relasi pengangkutan dengan riwayat lokasi GPS.
     */
    public function locations(): HasMany
    {
        return $this->hasMany(WasteTransportLocation::class);
    }
}