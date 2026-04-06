<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations - Create Scan Logs table
     */
    public function up(): void
    {
        Schema::create('scan_logs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('guest_id')->constrained('guests')->onDelete('cascade');
            $table->foreignId('scanner_id')->nullable()->constrained('users')->onDelete('set null');
            $table->enum('scan_type', ['check-in', 'souvenir']);
            $table->timestamp('scanned_at')->useCurrent();

            $table->index('guest_id');
            $table->index('scanner_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scan_logs');
    }
};
