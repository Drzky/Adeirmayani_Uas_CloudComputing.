
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('waste_recyclings', function (Blueprint $table) {
            $table->id();

            $table->string('recycling_code')->unique();

            $table->foreignId('waste_sorting_id')
                ->constrained('waste_sortings')
                ->cascadeOnDelete();

            $table->date('recycling_date');

            $table->string('material_name');

            $table->decimal('input_weight', 12, 2);

            $table->string('output_name');

            $table->decimal('output_weight', 12, 2);

            $table->enum('status', [
                'menunggu',
                'diproses',
                'selesai'
            ])->default('menunggu');

            $table->foreignId('processed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('waste_recyclings');
    }
};
