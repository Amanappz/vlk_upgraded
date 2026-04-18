<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAboutUsUpperSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('about_us_upper_settings', function (Blueprint $table) {
            $table->id();
            $table->enum('section',['text','card','team'])->default('text');
            $table->string('image')->nullable();
            $table->longtext('heading')->nullable();
            $table->longtext('sub_heading')->nullable();
            $table->longtext('content')->nullable();
            $table->string('member_name')->nullable();
            $table->string('member_designation')->nullable();
            $table->enum('status',['active','inactive'])->default('active');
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
        Schema::dropIfExists('about_us_upper_settings');
    }
}
