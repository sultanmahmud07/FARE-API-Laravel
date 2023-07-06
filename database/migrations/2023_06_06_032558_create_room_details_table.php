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
        Schema::create('room_details', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->boolean('hide');
            $table->tinyInteger('order')->nullable();
            $table->unsignedBigInteger('room_category_id');
            $table->unsignedBigInteger('hotel_id');
            $table->string('food_package');
            $table->string('size')->nullable();
            $table->string('smoking');
            $table->string('language');
            $table->tinyInteger('parking');
            $table->tinyInteger('adult')->nullable();
            $table->tinyInteger('child')->nullable();
            $table->Integer('price');
            $table->Integer('discount')->default(0);
            $table->tinyInteger('available')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->foreign('room_category_id')->references('id')->on('room_categories');
            $table->foreign('hotel_id')->references('id')->on('hotels');
//            $table->foreign('food_id')->references('id')->on('food_packages');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('room_details');
    }
};
