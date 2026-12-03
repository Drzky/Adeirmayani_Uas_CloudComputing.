
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('waste_records', function (Blueprint $table) {
            $table->id();

            // Kode dan informasi sampah
            $table->string('waste_code')->unique();
            $table->date('received_date');
            $table->string('waste_name');
            $table->enum('waste_type', [
                'organik',
                'anorganik',
                'residu'
            ]);

            // Asal dan berat sampah
            $table->string('source');
            $table->decimal('weight', 12, 2);
            $table->string('unit')->default('kg');

            // Lokasi dan petugas pencatat
            $table->string('storage_location')->nullable();

            $table->foreignId('recorded_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Status penanganan
            $table->enum('status', [
                'menunggu',
                'diproses',
                'selesai'
            ])->default('menunggu');

            // Keterangan tambahan
            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('waste_records');
    }
};
