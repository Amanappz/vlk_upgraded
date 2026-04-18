<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssignToClassesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('assign_to_classes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('class_id');
            $table->unsignedBigInteger('content_id');
            $table->enum('assign_type',['all','manually'])->default('all');
            $table->datetime('start_date');
            $table->datetime('due_date')->nullable();
            $table->string('prevent_skipping');
            $table->string('turn_on_cc');
            $table->unsignedBigInteger('teacher_id')->nullable();
            $table->foreign('class_id')->references('id')->on('my_classes')->onDelete('cascade');
            $table->foreign('content_id')->references('id')->on('my_contents')->onDelete('cascade');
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
        Schema::dropIfExists('assign_to_classes');
    }
}
