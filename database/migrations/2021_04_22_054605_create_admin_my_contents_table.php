<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdminMyContentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('admin_my_contents', function (Blueprint $table) {
            $table->bigIncrements('id')->unsigned();
            $table->unsignedBigInteger('content_id');
            $table->string('video_id');
            $table->unsignedBigInteger('admin_id');
            $table->string('video_start_time');
            $table->string('video_end_time');
            $table->enum('status',['active','inactive'])->default('active');
            $table->foreign('admin_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('content_id')->references('id')->on('curriculum_folder_videos')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('admin_my_contents');
    }
}
