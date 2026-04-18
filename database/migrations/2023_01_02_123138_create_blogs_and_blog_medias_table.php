<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBlogsAndBlogMediasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('blogs', function (Blueprint $table) {
            $table->id()->unsigned();
            $table->longtext('heading')->nullable();
            $table->longtext('sub_heading')->nullable();
            $table->string('video_url')->nullable();
            $table->longtext('content')->nullable();
            $table->timestamps();
        });

        Schema::create('blog_medias', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('blog_id');
            $table->enum('media_type',['image','video'])->default('image');
            $table->string('media')->nullable();
            $table->foreign('blog_id')->references('id')->on('blogs')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('blogs_and_blog_medias');
    }
}
