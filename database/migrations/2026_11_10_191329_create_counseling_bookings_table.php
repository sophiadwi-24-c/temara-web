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
    Schema::create('counseling_bookings', function (Blueprint $table) {$table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');$table->string('counselor_name');
        $table->string('topic');$table->date('booking_date');
        $table->string('booking_time');$table->text('notes')->nullable();
        $table->string('status')->default('Terjadwal'); // Terjadwal, Selesai, Batal$table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('counseling_bookings');
    }
};
