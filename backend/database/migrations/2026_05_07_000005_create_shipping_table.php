<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipping', function (Blueprint $table) {
            $table->id();
            $table->foreignId('car_id')->constrained()->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $table->string('destination_country');
            $table->string('destination_port')->nullable();
            $table->string('vessel_name')->nullable();
            $table->date('etd')->nullable();
            $table->date('eta')->nullable();
            $table->enum('status', ['pending', 'booked', 'in_transit', 'arrived', 'delivered'])->default('pending');
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipping');
    }
};
