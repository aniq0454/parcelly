<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Convert delivery_status to allow 'in_vault' and ensure compartment_id can be null
        Schema::table('parcels', function (Blueprint $table) {
            $table->string('delivery_status', 50)->default('ready_for_pickup')->change();
            $table->foreignId('compartment_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        // No destructive rollback needed for local dev
    }
};