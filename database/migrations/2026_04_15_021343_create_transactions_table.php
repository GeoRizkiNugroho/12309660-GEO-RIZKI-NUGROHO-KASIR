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
    Schema::create('transactions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users'); 
        $table->foreignId('customer_id')->nullable()->constrained('customers'); 
        $table->integer('total_amount'); 
        $table->integer('points_used')->default(0); 
        $table->integer('points_earned')->default(0); 
        $table->integer('grand_total'); 
        $table->integer('cash_provided'); 
        $table->integer('change_amount'); 
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
