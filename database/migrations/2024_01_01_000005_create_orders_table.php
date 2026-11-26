<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id('order_id');
            $table->date('order_date');
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('order_status');
            $table->string('track');
            $table->string('comments');
            $table->string('shipper');
            $table->integer('shipping_price');
            $table->integer('total_price');
            $table->string('payment_status');
            $table->string('provider');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
