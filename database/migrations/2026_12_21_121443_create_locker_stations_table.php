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
        Schema::create('locker_stations', function (Blueprint $table) {
            $table->id();
            $table->string('station_name');
            $table->string('location_description')->nullable();
            $table->unsignedInteger('total_compartments')->default(0);
            $table->enum('status', ['active', 'maintenance', 'offline'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('locker_stations');
    }
};