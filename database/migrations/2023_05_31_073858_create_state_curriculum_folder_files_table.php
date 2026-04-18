<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStateCurriculumFolderFilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('state_curriculum_folder_files', function (Blueprint $table) {
            $table->bigIncrements('id')->unsigned();
            $table->BigInteger('state_id');
            $table->unsignedBigInteger('file_id');
            $table->string('file_name');
            $table->foreign('file_id')->references('id')->on('curriculum_folder_files')->onDelete('cascade');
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
        Schema::dropIfExists('state_curriculum_folder_files');
    }
}
