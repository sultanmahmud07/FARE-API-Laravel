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
        Schema::create('hotels', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('contact')->unique();
            $table->string('email')->unique();
            $table->unsignedBigInteger('hotel_location_id');
            $table->string('address');
            $table->string('category');
            $table->string('logo');
            $table->float('rating', 2, 1)->default(0);
            $table->tinyInteger('order')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->float('admin_commission', 2, 1)->nullable();
            $table->foreign('hotel_location_id')->references('id')->on('hotel_locations');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hotels');
    }
};
