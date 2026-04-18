<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTempMyClassesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('temp_my_classes', function (Blueprint $table) {
            $table->id();
            $table->string('class_uuid');
            $table->string('class_id');
            $table->string('teacher_uuid');
            $table->string('teacher_id');
            $table->string('assigned_teacher_id');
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
        Schema::dropIfExists('temp_my_classes');
    }
}
