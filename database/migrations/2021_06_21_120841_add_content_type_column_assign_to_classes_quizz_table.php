<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddContentTypeColumnAssignToClassesQuizzTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('assign_to_class_quizzes', function (Blueprint $table) 
        {
            $table->dropForeign('assign_to_class_quizzes_file_id_foreign');
        });

        Schema::table('assign_to_class_quizzes', function (Blueprint $table) 
        {
            $table->enum('content_type',['admin','teacher'])->default('admin')->after('file_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('classes_quizz', function (Blueprint $table) {
            //
        });
    }
}
