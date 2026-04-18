<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddClasslinkIdToStudentClassesTable extends Migration
{
    public function up()
    {
        Schema::table('student_classes', function (Blueprint $table) {
            $table->string('classlink_id')->nullable()->after('class_id');
        });
    }

    public function down()
    {
        Schema::table('student_classes', function (Blueprint $table) {
            $table->dropColumn('classlink_id');
        });
    }
}