<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WasteRecord extends Model
{
    protected $fillable = [
        'waste_code',
        'received_date',
        'waste_name',
        'waste_type',
        'source',
        'weight',
        'unit',
        'storage_location',
        'recorded_by',
        'status',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'received_date' => 'date',
            'weight' => 'decimal:2',
        ];
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}