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
            $table->string('sender_name');
            $table->string('sender_phone');
            $table->text('pickup_address');
            $table->string('receiver_name');
            $table->string('receiver_phone');
            $table->text('delivery_address');
            $table->enum('parcel_type', ['Document', 'Parcel']);
            $table->decimal('weight', 4, 2);
            $table->text('description');
            $table->decimal('amount_collect', 8, 2)->default(11);
            $table->enum('payment_method', ['Cash', 'Digital']);
            $table->enum('who_pays', ['Sender', 'Receiver']);
            $table->enum('status', ['pending', 'in_transit', 'delivered', 'cancelled'])->default('pending');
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
