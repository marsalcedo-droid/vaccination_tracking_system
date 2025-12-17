<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('health_workers', function (Blueprint $table) {
            $table->id('HealthWorkerID'); // BIGINT UNSIGNED auto increment
            $table->string('Name');
            $table->string('Position')->nullable();
            $table->string('ContactNumber')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('health_workers');
    }
};
