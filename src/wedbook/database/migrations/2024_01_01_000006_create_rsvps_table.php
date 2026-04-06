<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations - Create RSVPs table
     */
    public function up(): void
    {
        Schema::create('rsvps', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('guest_id')->constrained('guests')->onDelete('cascade');
            $table->enum('attendance_status', ['hadir', 'tidak_hadir', 'ragu']);
            $table->integer('total_person')->default(1);
            $table->text('message')->nullable();
            $table->timestamps();

            $table->index('guest_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rsvps');
    }
};
