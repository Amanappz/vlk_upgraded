<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class SubscriptionTransaction extends Model
{
    use SoftDeletes;
    protected $fillable = ['id','teacher_id','subscription_plan_id','transaction_id','transaction_type','transaction_payment_type','transaction_time','transaction_subscription_amount','transaction_fees_amount','transaction_tax_amount','transaction_currency_code','transaction_status','transaction_pending_reason','seller_paypal_account_id','created_at','updated_at','deleted_at'];
}
