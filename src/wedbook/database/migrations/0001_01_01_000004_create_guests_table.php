<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone');
            $table->string('qr_code')->unique();
            $table->boolean('invitation_sent')->default(false);
            $table->timestamp('sent_at')->nullable();
            $table->boolean('check_in_status')->default(false);
            $table->timestamp('check_in_at')->nullable();
            $table->boolean('souvenir_taken')->default(false);
            $table->timestamp('souvenir_taken_at')->nullable();
            $table->boolean('is_attending')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guests');
    }
};