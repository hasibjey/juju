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
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('stakeholder');
            $table->string('code')->unique(); // coupon code, e.g., SAVE10
            $table->enum('type', ['percentage', 'fixed', 'free_shipping'])->default('fixed'); // type of coupon
            $table->integer('value')->default(0); // discount value
            $table->decimal('min_order', 10, 2)->default(0); // minimum order amount
            $table->integer('max_uses')->nullable(); // max times coupon can be used
            $table->date('start_date')->nullable(); // valid from
            $table->date('end_date')->nullable(); // valid until
            $table->boolean('status')->default(1); // active/inactive
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
