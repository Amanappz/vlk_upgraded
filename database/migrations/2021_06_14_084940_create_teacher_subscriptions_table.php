<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTeacherSubscriptionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('teacher_subscriptions', function (Blueprint $table) {
            $table->bigIncrements('id')->unsigned();
            $table->BigInteger('teacher_id');
            $table->BigInteger('subscription_plan_id');
            $table->BigInteger('transaction_id');
            $table->date('subscription_start_date');
            $table->date('subscription_end_date');
            $table->enum('status',['active','inactive','renew'])->default('inactive');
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
        Schema::dropIfExists('teacher_subscriptions');
    }
}
