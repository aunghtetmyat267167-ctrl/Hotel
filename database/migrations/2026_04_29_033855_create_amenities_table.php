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
    Schema::create('amenity_room', function (Blueprint $table) {
        $table->id();
        // Room ID နဲ့ Amenity ID ကို ချိတ်မယ်
        $table->foreignId('room_id')->constrained()->onDelete('cascade');
        $table->foreignId('amenity_id')->constrained()->onDelete('cascade');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('amenity_room');
}
};
