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
        Schema::create('compartments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('station_id')->constrained('locker_stations')->cascadeOnDelete();
            $table->string('compartment_number');
            $table->enum('size_category', ['small', 'medium', 'large']);
            $table->enum('availability_status', ['vacant', 'occupied', 'maintenance'])->default('vacant');
            $table->timestamps();

            $table->unique(['station_id', 'compartment_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('compartments');
    }
};