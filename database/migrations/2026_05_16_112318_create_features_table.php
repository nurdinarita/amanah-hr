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
        Schema::create('features', function (Blueprint $table) {
            $table->id();

            // unique key system
            // contoh:
            // payroll
            // attendance
            // employee_limit
            $table->string('key')->unique();

            // nama fitur
            $table->string('name');

            // deskripsi fitur
            $table->text('description')->nullable();

            // tipe fitur
            $table->enum('type', [
                'boolean',
                'limit',
                'text'
            ])->default('boolean');

            // urutan tampil UI
            $table->integer('sort_order')->default(0);

            // tampil di pricing page?
            $table->boolean('is_visible')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('features');
    }
};
