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
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('hotel_room_id')->nullable()
                ->constrained('hotels','id')->cascadeOnDelete();
            $table->string('room_number')->nullable();
            $table->unique(['hotel_room_id', 'room_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['hotel_room_id', 'room_number']);
            $table->dropColumn('hotel_room_id');
            $table->dropColumn('room_number');
        });
    }
};
