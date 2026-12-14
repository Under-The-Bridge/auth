<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Existing installations may already have these columns from the initial migration.
        $addRole = ! Schema::hasColumn('users', 'role');
        $addLastLogin = ! Schema::hasColumn('users', 'last_login_at');

        Schema::table('users', function (Blueprint $table) use ($addRole, $addLastLogin): void {
            if ($addRole) {
                $table->enum('role', ['student', 'teacher'])->default('student')->after('password');
            }

            if ($addLastLogin) {
                $table->timestamp('last_login_at')->nullable()->after('role');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['role', 'last_login_at']);
        });
    }
};
