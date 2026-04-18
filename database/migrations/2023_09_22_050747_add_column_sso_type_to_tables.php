<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnSsoTypeToTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('student_classes', function (Blueprint $table) {
            $table->string('sso_type')->nullable();
        });

        Schema::table('my_classes', function (Blueprint $table) {
            $table->string('sso_type')->nullable();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('sso_type')->nullable();
        });

        Schema::table('district_school_users', function (Blueprint $table) {
            $table->string('sso_type')->nullable();
        });

        Schema::table('district_schools', function (Blueprint $table) {
            $table->string('sso_type')->nullable();
        });

        Schema::table('schools', function (Blueprint $table) {
            $table->string('sso_type')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('student_classes', function (Blueprint $table) {
            $table->dropColumn('sso_type')->nullable();
        });

        Schema::table('my_classes', function (Blueprint $table) {
            $table->dropColumn('sso_type')->nullable();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('sso_type')->nullable();
        });

        Schema::table('district_school_users', function (Blueprint $table) {
            $table->dropColumn('sso_type')->nullable();
        });

        Schema::table('district_schools', function (Blueprint $table) {
            $table->dropColumn('sso_type')->nullable();
        });

        Schema::table('schools', function (Blueprint $table) {
            $table->dropColumn('sso_type')->nullable();
        });
    }
}
