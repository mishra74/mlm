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
        Schema::create('monthly_bonuses', function (Blueprint $table) {
            $table->id();
              $table->string('user_id');
            $table->string('join_id')->nullable();
            $table->string('payment_type')->nullable();
            $table->decimal('Amount', 10, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('monthly_bonuses');
    }
};
