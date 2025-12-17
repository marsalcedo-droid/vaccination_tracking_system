<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('users', function (Blueprint $table) {
            $table->id('UserID'); // Primary key
            $table->string('name'); // Full name
            $table->string('email')->unique(); // Email address
            $table->string('password'); // Hashed password
            $table->string('role')->default('user'); // Optional: admin/user
            $table->rememberToken(); // For "remember me"
            $table->timestamps(); // created_at, updated_at
        });
    }

    public function down(): void {
        Schema::dropIfExists('users');
    }
};
