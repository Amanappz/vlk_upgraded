<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add indexes on columns used in auth WHERE clauses.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Auth lookups
            $table->index('email', 'idx_users_email');
            $table->index('sso_id', 'idx_users_sso_id');
            $table->index('role_id', 'idx_users_role_id');
            $table->index('mobile_no', 'idx_users_mobile_no');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('idx_users_email');
            $table->dropIndex('idx_users_sso_id');
            $table->dropIndex('idx_users_role_id');
            $table->dropIndex('idx_users_mobile_no');
        });
    }
};
