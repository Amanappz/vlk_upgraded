<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLiveVideoStatisticsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('live_video_statistics', function (Blueprint $table) {
            $table->bigIncrements('id')->unsigned();
            $table->string('video_id');
            $table->string('role_id');
            $table->unsignedBigInteger('user_id');
            $table->BigInteger('watched_count');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->date('created_at');
            $table->date('updated_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('live_video_statistics');
    }
}
