
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nik', 16)->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('birth_place')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('gender', 20)->nullable();
            $table->text('address')->nullable();

            $table->string('education')->nullable();
            $table->string('school_name')->nullable();
            $table->string('major')->nullable();
            $table->year('graduation_year')->nullable();

            $table->string('position')->nullable();
            $table->text('experience')->nullable();
            $table->text('skills')->nullable();
            $table->text('motivation')->nullable();
            $table->date('available_date')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'nik',
                'phone',
                'birth_place',
                'birth_date',
                'gender',
                'address',
                'education',
                'school_name',
                'major',
                'graduation_year',
                'position',
                'experience',
                'skills',
                'motivation',
                'available_date',
            ]);
        });
    }
};
