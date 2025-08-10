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
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            
            // Use unsignedBigInteger if it's referencing a users table (foreign key)
            $table->unsignedBigInteger('user_id')->nullable();
    
            // Use decimal for money-related fields instead of float
            $table->decimal('balance', 10, 2)->nullable();
            $table->decimal('monthly_payment', 10, 2)->nullable();
    
            $table->timestamps();
    
            // If this references the users table:
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }
    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};
