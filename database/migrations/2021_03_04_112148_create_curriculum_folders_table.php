<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCurriculumFoldersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('curriculum_folders', function (Blueprint $table) {
            $table->bigIncrements('id')->unsigned();
            $table->string('folder_name');
            $table->string('parent_folder_id')->nullable();
            $table->unsignedBigInteger('admin_id')->nullable();
            $table->enum('status',['active','inactive'])->default('active');
            $table->foreign('admin_id')->references('id')->on('users');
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
        Schema::dropIfExists('curriculum_folders');
    }
}
