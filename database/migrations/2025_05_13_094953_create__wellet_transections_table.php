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
        Schema::create('_wellet_transections', function (Blueprint $table) {
            $table->id();
    $table->unsignedBigInteger('wallet_id');
    $table->enum('type', ['credit', 'debit']);
    $table->decimal('amount', 10, 2);
    $table->string('description')->nullable(); // e.g., "Monthly payment", "Referral bonus"
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('_wellet_transections');
    }
};
