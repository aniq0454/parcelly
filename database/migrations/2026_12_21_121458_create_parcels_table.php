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
        Schema::create('parcels', function (Blueprint $table) {
            $table->id();
            $table->string('tracking_number')->unique();
            $table->string('courier_company')->nullable();
            $table->foreignId('recipient_id')->constrained('users');
            $table->foreignId('courier_id')->constrained('users');
            $table->foreignId('compartment_id')->nullable()->constrained('compartments')->nullOnDelete();
            $table->enum('delivery_status', [
                'deposited',
                'ready_for_pickup',
                'collected',
                'overdue',
                'manual_mailroom',
            ])->default('deposited');
            $table->timestamp('deposited_at')->nullable();
            $table->timestamp('collected_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parcels');
    }
};