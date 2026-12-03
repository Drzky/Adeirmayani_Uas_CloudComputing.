<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WasteSorting extends Model
{
    use HasFactory;

    protected $table = 'waste_sortings';

    protected $fillable = [
        'sorting_code',
        'waste_record_id',
        'sorting_date',
        'waste_type',
        'weight',
        'status',
        'sorted_by',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'sorting_date' => 'date',
            'weight' => 'decimal:2',
        ];
    }

    // Data sampah asal yang dipilah
    public function wasteRecord(): BelongsTo
    {
        return $this->belongsTo(WasteRecord::class);
    }

    // Petugas yang melakukan pemilahan
    public function officer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sorted_by');
    }

    // Hasil pemilahan yang diproses menjadi daur ulang
    public function recyclings(): HasMany
    {
        return $this->hasMany(WasteRecycling::class);
    }
}