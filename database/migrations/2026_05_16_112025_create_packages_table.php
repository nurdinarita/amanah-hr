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
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            // BASIC
            $table->string('name');
            $table->string('slug')->unique();
            // PACKAGE TYPE
            $table->enum('type', [
                'free',
                'trial',
                'paid'
            ])->default('paid');
            // PRICE
            $table->decimal('price', 12, 2)->default(0);
            // BILLING
            $table->integer('billing_interval')->nullable(); 
            // contoh:
            // 1 = 1 bulan
            // 6 = 6 bulan
            // 12 = 12 bulan

            $table->enum('billing_period', [
                'month',
                'year'
            ])->nullable();

            // TRIAL
            $table->integer('trial_days')->nullable();

            // LIFETIME
            $table->boolean('is_lifetime')->default(false);

            // DESCRIPTION
            $table->text('description')->nullable();

            // UI
            $table->boolean('is_popular')->default(false);
            $table->integer('sort_order')->default(0);

            // STATUS
            $table->boolean('is_active')->default(true);
            $table->boolean('is_public')->default(true);

            // VERSIONING
            $table->integer('version')->default(1);

            $table->timestamps();
        });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
