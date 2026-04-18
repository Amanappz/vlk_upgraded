<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFileActionLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('file_action_logs', function (Blueprint $table) {
            $table->id();
            $table->string('curriculum_folder_id');
            $table->string('folder_id');
            $table->longtext('folder_path');
            $table->string('file_id');
            $table->longtext('file_name');
            $table->enum('action_type',['view','download'])->default('download');
            $table->string('user_id');
            $table->string('district_id');
            $table->string('school_id');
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
        Schema::dropIfExists('file_action_logs');
    }
}
