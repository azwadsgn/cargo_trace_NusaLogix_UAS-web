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
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama gudang / pelabuhan / kota asal/tujuan
            $table->string('city');
            $table->string('country');
            $table->decimal('latitude', 10, 7)->nullable();   // Untuk peta Leaflet.js[cite: 1]
            $table->decimal('longitude', 10, 7)->nullable();  // Untuk peta Leaflet.js[cite: 1]
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};
