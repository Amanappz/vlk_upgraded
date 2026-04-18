<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableAssignToClassFiles extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('assign_to_class_files', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('class_id');
            $table->unsignedBigInteger('file_id');
            $table->enum('content_type',['admin','teacher'])->default('admin');
            $table->enum('assign_type',['all','manually'])->default('all');
            $table->enum('assign_status',[0,1])->default(1);
            $table->unsignedBigInteger('teacher_id')->nullable();
            $table->foreign('class_id')->references('id')->on('my_classes')->onDelete('cascade');
            // $table->foreign('file_id')->references('id')->on('curriculum_folder_files')->onDelete('cascade');
            $table->foreign('teacher_id')->references('id')->on('users');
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
        Schema::dropIfExists('table_assign_to_class_files');
    }
}
