<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WasteRecycling extends Model
{
    use HasFactory;

    protected $table = 'waste_recyclings';

    protected $fillable = [
        'recycling_code',
        'waste_sorting_id',
        'recycling_date',
        'material_name',
        'input_weight',
        'output_name',
        'output_weight',
        'status',
        'processed_by',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'recycling_date' => 'date',
            'input_weight' => 'decimal:2',
            'output_weight' => 'decimal:2',
        ];
    }

    // Data pemilahan yang menjadi bahan daur ulang
    public function wasteSorting(): BelongsTo
    {
        return $this->belongsTo(WasteSorting::class);
    }

    // Petugas yang melakukan proses daur ulang
    public function officer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
