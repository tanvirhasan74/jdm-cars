<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('auction_information', function (Blueprint $table) {
            $table->id();
            $table->foreignId('car_id')->constrained()->cascadeOnDelete();
            $table->string('auction_house');
            $table->date('auction_date')->nullable();
            $table->decimal('hammer_price', 12, 2)->nullable();
            $table->string('inspection_grade')->nullable();
            $table->text('repair_history')->nullable();
            $table->timestamps();

            $table->index('car_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auction_information');
    }
};
