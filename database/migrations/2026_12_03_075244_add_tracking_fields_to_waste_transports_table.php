
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('waste_transports', function (Blueprint $table) {
            $table->timestamp('tracking_started_at')->nullable();
            $table->timestamp('tracking_stopped_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('waste_transports', function (Blueprint $table) {
            $table->dropColumn([
                'tracking_started_at',
                'tracking_stopped_at',
            ]);
        });
    }
};
