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
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('package_id')->constrained()->cascadeOnDelete();
            // invoice internal
            $table->string('invoice_number')->unique();
            // order id untuk midtrans
            $table->string('midtrans_order_id')->unique()->nullable();
            // token snap
            $table->text('snap_token')->nullable();
            // redirect payment url
            $table->text('snap_redirect_url')->nullable();
            // payment type
            $table->string('payment_type')->nullable();
            // bank / ewallet
            $table->string('payment_channel')->nullable();
            // transaction id midtrans
            $table->string('transaction_id')->nullable();
            // total pembayaran
            $table->decimal('amount', 15, 2);
            // response mentah midtrans
            $table->json('payload')->nullable();
            // waktu dibayar
            $table->timestamp('paid_at')->nullable();
            // expired invoice
            $table->timestamp('expired_at')->nullable();
            $table->enum('status', [
                'pending',
                'paid',
                'failed',
                'expired',
                'cancelled',
                'refunded'
            ])->default('pending');

            $table->timestamps();

            $table->index('status');
            $table->index('midtrans_order_id');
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
