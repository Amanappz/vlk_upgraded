<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsDownloadViewCurriculumFolderFilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('curriculum_folder_files', function (Blueprint $table) 
        {
            $table->enum('is_downloadable',['no','yes'])->default('yes')->after('link');
            $table->enum('is_viewable',['no','yes'])->default('yes')->after('is_downloadable');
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
