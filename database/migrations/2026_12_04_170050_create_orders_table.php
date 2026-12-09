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
            $table->string('order_number', 50)->unique();
            $table->foreignId('customer_id')->constrained('customers')->restrictOnDelete();
            $table->foreignId('delivery_zone_id')->constrained('delivery_zones')->restrictOnDelete();
            $table->foreignId('courier_id')->nullable()->constrained('couriers')->nullOnDelete();
            $table->string('recipient_name', 100);
            $table->string('recipient_phone', 20);
            $table->text('delivery_address');
            $table->date('delivery_date');
            $table->time('delivery_time')->nullable();
            $table->text('greeting_text')->nullable();
            $table->unsignedBigInteger('subtotal')->default(0);
            $table->unsignedBigInteger('shipping_fee')->default(0);
            $table->unsignedBigInteger('total_amount')->default(0);
            $table->string('order_status', 30)->default('PENDING')->index();
            $table->string('payment_status', 30)->default('UNPAID')->index();
            $table->text('notes')->nullable();
            $table->string('packing_photo')->nullable();
            $table->dateTime('packed_at')->nullable();
            $table->string('delivery_proof')->nullable();
            $table->dateTime('delivered_at')->nullable();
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
