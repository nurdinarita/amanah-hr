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
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('package_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->json('package_snapshot');
            $table->enum('type', ['recurring', 'lifetime'])->default('recurring');
            $table->integer('billing_interval')->nullable(); 
            $table->enum('billing_period', ['month', 'year'])->nullable();
            $table->datetime('starts_at');
            $table->datetime('ends_at')->nullable();
            $table->enum('status', ['active', 'expired'])->default('active');
            $table->timestamps();
            $table->index('status');
            $table->index('ends_at');
        });       
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
