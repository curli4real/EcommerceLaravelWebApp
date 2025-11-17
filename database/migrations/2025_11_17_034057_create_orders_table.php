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
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        // Link to the users table
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        // Order details
        $table->string('status')->default('pending');
        $table->decimal('total_price', 10, 2);

        // Shipping Information
        $table->string('shipping_name');
        $table->string('shipping_address');
        $table->string('shipping_city');
        // This part is on the second half of your image
        $table->string('shipping_phone'); 

        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
