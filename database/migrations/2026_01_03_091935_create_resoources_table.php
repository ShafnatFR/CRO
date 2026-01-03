<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('resoources', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['lab_komputer', 'kelas', 'ruang_sidang'])->default('lab_komputer');
            $table->integer('min_booking_hours')->default(1);
            $table->integer('max_booking_hours')->default(2);
            $table->boolean('available')->default(true);
            $table->boolean('require_approval')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resoources');
    }
};
