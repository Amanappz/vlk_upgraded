<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStateCurriculumFoldersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('state_curriculum_folders', function (Blueprint $table) {
            $table->bigIncrements('id')->unsigned();
            $table->BigInteger('state_id');
            $table->unsignedBigInteger('folder_id');
            $table->string('folder_name');
            $table->foreign('folder_id')->references('id')->on('curriculum_folders')->onDelete('cascade');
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
        Schema::dropIfExists('state_curriculum_folders');
    }
}
