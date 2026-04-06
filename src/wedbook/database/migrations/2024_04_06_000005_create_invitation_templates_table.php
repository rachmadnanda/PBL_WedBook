<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invitation_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->string('template_name')->default('Default');
            $table->text('message')->default('You are cordially invited to our special celebration');
            $table->string('background_color')->default('#ffffff');
            $table->string('text_color')->default('#1a1a1a');
            $table->string('accent_color')->default('#d4b88c');
            $table->json('custom_fields')->nullable();
            $table->boolean('include_qr_code')->default(true);
            $table->boolean('include_map_link')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invitation_templates');
    }
};
