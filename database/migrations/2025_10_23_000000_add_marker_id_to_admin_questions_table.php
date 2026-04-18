<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMarkerIdToAdminQuestionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('admin_questions', function (Blueprint $table) {
            $table->unsignedBigInteger('marker_id')->nullable()->after('content_id');
            $table->foreign('marker_id')->references('id')->on('markers')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('admin_questions', function (Blueprint $table) {
            $table->dropForeign(['marker_id']);
            $table->dropColumn('marker_id');
        });
    }
}
