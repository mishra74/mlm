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
        Schema::create('_user_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('user_id');
            $table->string('name')->nullable();      
            $table->string('phone_no')->nullable();      
            $table->string('whats_app_no')->nullable();      
            $table->string('country')->nullable();      
            $table->string('state')->nullable();      
            $table->string('city')->nullable();      
            $table->string('address')->nullable();      
            $table->string('profile_image')->nullable();      
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('_user_profiles');
    }
};
