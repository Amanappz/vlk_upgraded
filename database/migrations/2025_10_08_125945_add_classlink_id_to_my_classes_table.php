<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddClasslinkIdToMyClassesTable extends Migration
{
    public function up()
    {
        Schema::table('my_classes', function (Blueprint $table) {
            $table->string('classlink_id')->nullable()->after('class_code');
        });
    }

    public function down()
    {
        Schema::table('my_classes', function (Blueprint $table) {
            $table->dropColumn('classlink_id');
        });
    }
}