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
        // အရင်ဆုံး table ရှိမရှိ စစ်ပြီးမှ ဆောက်တာ ပိုစိတ်ချရပါတယ်
        if (!Schema::hasTable('booking')) {
            Schema::create('booking', function (Blueprint $table) {
                $table->id();
                
                /** * အရေးကြီးသည်- သင်၏ Room migration တွင် table နာမည်မှာ 'room' ဖြစ်နေပါက 
                 * constrained('room') ဟု ပြင်ရေးရပါမည်။ 
                 * အကယ်၍ Laravel standard အတိုင်း 'rooms' ဖြစ်ပါက 'rooms' ဟု ထားပါ။
                 */
                $table->foreignId('room_id')->constrained('room')->onDelete('cascade');

                $table->string('guest_name');
                $table->string('guest_phone', 20);
                $table->date('check_in');
                $table->date('check_out');
                $table->decimal('total_price', 10, 2)->nullable();
                $table->enum('status', ['pending', 'confirmed', 'cancelled'])->default('pending');
               
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking');
    }
};
