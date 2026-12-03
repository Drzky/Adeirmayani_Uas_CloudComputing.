
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('waste_sortings', function (Blueprint $table) {
            $table->id();

            $table->string('sorting_code')->unique();

            $table->foreignId('waste_record_id')
                ->constrained('waste_records')
                ->cascadeOnDelete();

            $table->date('sorting_date');

            $table->enum('waste_type', [
                'organik',
                'anorganik',
                'residu'
            ]);

            $table->decimal('weight', 12, 2);

            $table->enum('status', [
                'menunggu',
                'diproses',
                'selesai'
            ])->default('menunggu');

            $table->foreignId('sorted_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('waste_sortings');
    }
};
