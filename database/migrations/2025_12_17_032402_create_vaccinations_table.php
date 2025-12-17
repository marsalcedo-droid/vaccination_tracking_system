<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('vaccinations', function (Blueprint $table) {
            $table->id('VaccinationID');
            $table->unsignedBigInteger('HealthWorkerID'); // FK to health_workers
            $table->string('VaccineType');
            $table->date('VaccinationDate');
            $table->string('DoseNumber');
            $table->timestamps();

            $table->foreign('HealthWorkerID')
                  ->references('HealthWorkerID')
                  ->on('health_workers')
                  ->onDelete('cascade');
        });
    }

    public function down(): void {
        Schema::dropIfExists('vaccinations');
    }
};
