<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('vaccines', function (Blueprint $table) {
            $table->id('VaccineID'); // Primary key
            $table->string('Name'); // Vaccine name
            $table->string('Manufacturer')->nullable(); // e.g. Pfizer Inc.
            $table->string('Type')->nullable(); // e.g. mRNA, Inactivated
            $table->integer('DosesRequired')->default(2); // number of doses
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('vaccines');
    }
};
