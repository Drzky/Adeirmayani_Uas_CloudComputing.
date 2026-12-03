
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('waste_transports', function (Blueprint $table) {
            $table->id();

            $table->string('transport_code')->unique();

            $table->date('transport_date');

            $table->string('origin');
            $table->string('destination');

            $table->enum('waste_type', [
                'organik',
                'anorganik',
                'residu'
            ]);

            $table->decimal('weight', 12, 2);
            $table->string('vehicle_number');
            $table->string('driver_name');

            $table->foreignId('officer_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->enum('status', [
                'dijadwalkan',
                'dalam_perjalanan',
                'selesai'
            ])->default('dijadwalkan');

            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('waste_transports');
    }
};
