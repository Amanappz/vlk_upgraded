<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyAnswerIdColumnInTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('questions', function (Blueprint $table) 
        {
            $table->dropForeign('questions_correct_answer_id_foreign');
        });

         \DB::statement('ALTER TABLE `questions` CHANGE `correct_answer_id` `correct_answer_id` LONGTEXT NULL DEFAULT NULL;');

        Schema::table('student_assignments', function (Blueprint $table) 
        {
            $table->dropForeign('student_assignments_answer_id_foreign');
        });

         \DB::statement('ALTER TABLE `student_assignments` CHANGE `answer_id` `answer_id` LONGTEXT NOT NULL;');

        Schema::table('admin_questions', function (Blueprint $table) 
        {
            $table->dropForeign('admin_questions_correct_answer_id_foreign');
        });

         \DB::statement('ALTER TABLE `admin_questions` CHANGE `correct_answer_id` `correct_answer_id` LONGTEXT NULL DEFAULT NULL;');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tables', function (Blueprint $table) {
            //
        });
    }
}
