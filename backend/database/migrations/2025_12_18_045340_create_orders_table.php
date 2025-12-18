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
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('invoice');
            $table->decimal('total', 11, 2);
            $table->decimal('discount', 11, 2);
            $table->decimal('tax', 11, 2);
            $table->decimal('shipping', 11, 2);
            $table->decimal('grand_total', 11, 2);
            $table->string('payment_type');
            $table->enum('payment_status', ['paid', 'due']);
            $table->enum('status', ['pending', 'processing', 'onDelivery', 'success', 'cancle']);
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
