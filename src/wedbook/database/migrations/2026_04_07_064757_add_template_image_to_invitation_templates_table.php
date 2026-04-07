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
        Schema::table('invitation_templates', function (Blueprint $table) {
            $table->string('template_image')->nullable()->after('template_name');
            $table->string('qr_position')->default('bottom-center')->after('include_map_link');
            $table->json('guest_name_position')->nullable()->after('qr_position');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invitation_templates', function (Blueprint $table) {
            $table->dropColumn(['template_image', 'qr_position', 'guest_name_position']);
        });
    }
};
