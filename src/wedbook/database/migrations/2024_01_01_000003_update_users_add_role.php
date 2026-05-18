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
            if (Schema::hasColumn('users', 'role')) {
                $table->string('role')->change(); // Mengubah sementara menjadi string
            }
        });

        DB::statement("CREATE TYPE role_enum AS ENUM ('admin', 'scanner', 'super_admin')");
        DB::statement("ALTER TABLE users ALTER COLUMN role TYPE role_enum USING role::role_enum");

        Schema::table('events', function (Blueprint $table) {
            if (!Schema::hasColumn('events', 'status')) {
                $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->after('description');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE users ALTER COLUMN role TYPE VARCHAR");
        DB::statement("DROP TYPE IF EXISTS role_enum");

        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->change();
        });

        Schema::table('events', function (Blueprint $table) {
            if (Schema::hasColumn('events', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};

