<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('userlogs', function (Blueprint $table) {
            $table->id('LogID'); // Primary key
            $table->unsignedBigInteger('UserID'); // FK to users
            $table->string('Action'); // e.g. login, logout, create reminder
            $table->string('IP')->nullable(); // optional: IP address
            $table->text('Details')->nullable(); // optional: extra info
            $table->timestamps();

            $table->foreign('UserID')
                  ->references('UserID')
                  ->on('users')
                  ->onDelete('cascade');
        });
    }

    public function down(): void {
        Schema::dropIfExists('userlogs');
    }
};
