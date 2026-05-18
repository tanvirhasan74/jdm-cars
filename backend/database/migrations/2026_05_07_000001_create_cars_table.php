<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('stock_no')->unique();
            $table->string('chassis_no')->nullable();
            $table->string('manufacturer');
            $table->string('model');
            $table->unsignedSmallInteger('year');
            $table->unsignedInteger('mileage')->nullable();
            $table->string('engine')->nullable();
            $table->enum('transmission', ['automatic', 'manual', 'cvt', 'semi-automatic'])->nullable();
            $table->enum('fuel_type', ['petrol', 'diesel', 'hybrid', 'electric', 'lpg'])->nullable();
            $table->string('auction_grade')->nullable();
            $table->string('color')->nullable();
            $table->decimal('price', 12, 2)->nullable();
            $table->enum('status', ['imported', 'listed', 'reserved', 'sold', 'shipping', 'delivered'])->default('listed');
            $table->string('location')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index(['manufacturer', 'model']);
            $table->index('status');
            $table->index('year');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
