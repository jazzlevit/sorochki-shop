<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('characteristics', function (Blueprint $table) {
            $table->id();
            $table->string('key', 50)->unique();   // brand, color, etc.
            $table->string('label', 100);           // Виробник, Колір, etc.
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('characteristic_values', function (Blueprint $table) {
            $table->id();
            $table->foreignId('characteristic_id')->constrained()->cascadeOnDelete();
            $table->string('value', 200);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('product_characteristic_values', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('characteristic_value_id')->constrained()->cascadeOnDelete();
            $table->unique(['product_id', 'characteristic_value_id'], 'product_to_characteristic_values_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_characteristic_values');
        Schema::dropIfExists('characteristic_values');
        Schema::dropIfExists('characteristics');
    }
};
