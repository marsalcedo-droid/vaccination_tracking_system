<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('doctors', function (Blueprint $table) {
            $table->id('DoctorID'); // Primary key
            $table->string('Name'); // Doctor name
            $table->string('Specialization'); // e.g. Pediatrics, Internal Medicine
            $table->string('ContactNumber')->nullable(); // optional
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('doctors');
    }
};
