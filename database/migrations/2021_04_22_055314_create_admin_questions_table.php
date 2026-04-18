<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdminQuestionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Schema::create('admin_questions', function (Blueprint $table) {
            $table->bigIncrements('id')->unsigned();
            $table->unsignedBigInteger('admin_id');
            $table->unsignedBigInteger('content_id');
            $table->string('video_id');
            $table->string('question');
            $table->unsignedBigInteger('correct_answer_id')->nullable();
            $table->string('correct_answer_option')->nullable();
            $table->string('question_timing');
            $table->enum('status',['active','inactive'])->default('active');
            $table->string('video_duration');
            $table->string('progress_bar_filled');
            $table->foreign('admin_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('content_id')->references('id')->on('curriculum_folder_videos')->onDelete('cascade');
            $table->foreign('correct_answer_id')->references('id')->on('admin_answers')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('admin_questions');
    }
}
