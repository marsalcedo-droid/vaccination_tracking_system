<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('batches', function (Blueprint $table) {
            $table->id('BatchID'); // Primary key
            $table->string('BatchCode')->unique(); // e.g. BATCH-2025-001
            $table->string('VaccineType'); // e.g. Pfizer, Moderna
            $table->integer('Quantity'); // total doses in batch
            $table->date('ArrivalDate'); // date received
            $table->date('ExpiryDate')->nullable(); // optional expiry
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('batches');
    }
};
