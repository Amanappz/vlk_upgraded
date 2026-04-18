<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubscriptionTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('subscription_transactions', function (Blueprint $table) {
            $table->bigIncrements('id')->unsigned();
            $table->BigInteger('teacher_id');
            $table->BigInteger('subscription_plan_id');
            $table->string('transaction_id');
            $table->string('transaction_type');
            $table->string('transaction_payment_type');
            $table->dateTime('transaction_time');
            $table->float('transaction_subscription_amount',8,2);
            $table->float('transaction_fees_amount',8,2);
            $table->float('transaction_tax_amount',8,2);
            $table->string('transaction_currency_code');
            $table->enum('transaction_status',['completed','pending']);
            $table->longtext('transaction_pending_reason')->nullable();
            $table->string('seller_paypal_account_id')->nullable();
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
        Schema::dropIfExists('subscription_transactions');
    }
}
