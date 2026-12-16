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
        Schema::create('court_unavailabilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('court_id')
                ->nullable()
                ->constrained('courts')
                ->cascadeOnDelete();
            $table->date('unavailable_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('reason', 150);
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamps();

            $table->index(['unavailable_date', 'court_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('court_unavailabilities');
    }
};
