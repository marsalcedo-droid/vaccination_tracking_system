<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('reminders', function (Blueprint $table) {
            $table->id('ReminderID'); // Primary key
            $table->unsignedBigInteger('HealthWorkerID'); // Foreign key to health_workers
            $table->date('ReminderDate'); // Date of reminder
            $table->string('Message'); // Reminder message
            $table->timestamps(); // created_at, updated_at

            // Foreign key constraint
            $table->foreign('HealthWorkerID')
                  ->references('HealthWorkerID')
                  ->on('health_workers')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('reminders');
    }
};
