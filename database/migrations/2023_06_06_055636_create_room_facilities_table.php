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
        Schema::create('room_facilities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('room_details_id');
            $table->unsignedBigInteger('facility_id');
            $table->unsignedBigInteger('facility_item_id');
            $table->foreign('room_id')->references('id')->on('room_details');
            $table->foreign('facility_id')->references('id')->on('facilities');
            $table->foreign('facility_item_id')->references('id')->on('facility_items');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('room_facilities');
    }
};
