<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('aluno')->after('password');
            $table->boolean('is_active')->default(true)->after('role');
        });

        DB::statement("
            CREATE TRIGGER users_role_insert_check
            BEFORE INSERT ON users
            WHEN NEW.role NOT IN ('professor', 'aluno')
            BEGIN
                SELECT RAISE(ABORT, 'invalid user role');
            END
        ");

        DB::statement("
            CREATE TRIGGER users_role_update_check
            BEFORE UPDATE OF role ON users
            WHEN NEW.role NOT IN ('professor', 'aluno')
            BEGIN
                SELECT RAISE(ABORT, 'invalid user role');
            END
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('DROP TRIGGER IF EXISTS users_role_insert_check');
        DB::statement('DROP TRIGGER IF EXISTS users_role_update_check');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'is_active']);
        });
    }
};
