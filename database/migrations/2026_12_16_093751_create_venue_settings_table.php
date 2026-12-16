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
        Schema::create('venue_settings', function (Blueprint $table) {
            $table->id();
            $table->string('venue_name', 150)->default('Manor Booking Lapangan');
            $table->text('description')->nullable();
            $table->text('address');
            $table->text('google_maps_url')->nullable();
            $table->time('open_time');
            $table->time('close_time');
            $table->string('contact_whatsapp', 20)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('venue_settings');
    }
};
