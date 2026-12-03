
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('waste_transport_locations', function (Blueprint $table) {
            $table->id();

            // Relasi dengan tugas pengangkutan
            $table->foreignId('waste_transport_id')
                ->constrained('waste_transports')
                ->cascadeOnDelete();

            // Relasi dengan akun Petugas
            $table->foreignId('officer_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Koordinat GPS
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);

            // Akurasi GPS dalam meter
            $table->decimal('accuracy', 8, 2)->nullable();

            // Waktu lokasi direkam
            $table->timestamp('recorded_at');

            $table->timestamps();

            $table->index(
                ['waste_transport_id', 'recorded_at'],
                'transport_location_time_index'
            );

            $table->index(
                ['officer_id', 'recorded_at'],
                'officer_location_time_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('waste_transport_locations');
    }
};
