<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddContentIdColumnFoldersVideosQuestionsTable extends Migration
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
            $table->unsignedBigInteger('content_id')->nullable()->after('video_id');
            $table->foreign('content_id')->references('id')->on('my_contents');
        });

        Schema::table('folder_videos', function (Blueprint $table) 
        {
            $table->unsignedBigInteger('content_id')->nullable()->after('video_id');
            $table->foreign('content_id')->references('id')->on('my_contents');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
