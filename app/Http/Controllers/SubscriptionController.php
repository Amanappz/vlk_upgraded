<?php
  
namespace App\Http\Controllers;
  
use Illuminate\Http\Request;
use Srmklive\PayPal\Facades\PayPal;
use Srmklive\PayPal\Services\ExpressCheckout;
use App\Models\SubscriptionPlan;
use App\Models\TeacherSubscription;
use App\Models\SubscriptionTransaction;
use Auth;
use Square\SquareClient;
use Square\LocationsApi;
use Square\Exceptions\ApiException;
use Square\Http\ApiResponse;
use Square\Models\ListLocationsResponse;
use Square\Environment;
use Square\Models\CreatePaymentRequest;
use Square\Models\Money;
use Illuminate\Support\Str;
   
class SubscriptionController extends Controller
{
    public function __construct()
    {
        $this->provider = new ExpressCheckout();
    }

    /**
     * Responds with a welcome message with instructions
     *
     * @return \Illuminate\Http\Response
     */
    public function payment($plan_id)
    {
        if($plan_id)
        {
            $plan_info = SubscriptionPlan::where('id',$plan_id)->where('status','active')->first();
            // $teacher_subscription_info = TeacherSubscription::where(['teacher_id'=>Auth::User()->id])->first();
            if($plan_info)
            {
                // if($plan_info['plan_type'] == 'yearly')
                // {
                //     if($teacher_subscription_info)
                //     {
                //         $teacher_plan_info = SubscriptionPlan::where(['id'=>$teacher_subscription_info['subscription_plan_id']])->first();
                //         if($teacher_plan_info && $teacher_plan_info['plan_type'] == 'monthly')
                //         {

                //         }
                //     }
                //     else
                //     {
                //         $plan_price = $plan_info['price'];
                //     }
                // }
                $plan_info_array = [];
                $plan_info_array['items'] = [
                    [
                        'name' =>  $plan_info['name'],
                        'price' => $plan_info['price'],
                        'desc'  => $plan_info['name'],
                        'qty' => 1
                    ]
                ];
  
                $plan_info_array['invoice_id'] = date('dmyHis');
                $plan_info_array['invoice_description'] = "Order #{$plan_info_array['invoice_id']} Invoice";
                $plan_info_array['return_url'] = route('payment.success',['id'=>$plan_id]);
                $plan_info_array['cancel_url'] = route('payment.cancel');
                $plan_info_array['total'] = $plan_info['price'];
          
                $provider = $this->provider;
  
                $response = $provider->setExpressCheckout($plan_info_array);

                $response = $provider->setExpressCheckout($plan_info_array, true);
  
                return redirect($response['paypal_link']);
            }
            else
            {
                return redirect('teacher/'.'subscription-plans')->with('message', 'Plan does not exist.');
            }
        }
        else
        {
            return redirect('teacher/'.'subscription-plans')->with('message', 'Something went wrong.');
        }

    }
   
    /**
     * Responds with a welcome message with instructions
     *
     * @return \Illuminate\Http\Response
     */
    public function cancel()
    {
        return redirect('teacher/'.'subscription-plans')->with('message', 'Payment has been cancelled.');
    }
  
    /**
     * Responds with a welcome message with instructions
     *
     * @return \Illuminate\Http\Response
     */
    public function success(Request $request)
    {
        $plan_id = $request->id;
        $provider = $this->provider;
        $checkout_details = $provider->getExpressCheckoutDetails($request->token);
        // dd($checkout_details);

        if(in_array(strtoupper($checkout_details['ACK']), ['SUCCESS', 'SUCCESSWITHWARNING']))
        {
            $plan_info_array = [];
            $plan_info_array['items'] = [
                [
                    'name' => $checkout_details['L_PAYMENTREQUEST_0_NAME0'],
                    'price' => $checkout_details['L_PAYMENTREQUEST_0_AMT0'],
                    'desc'  => $checkout_details['L_PAYMENTREQUEST_0_DESC0'],
                    'qty' => $checkout_details['L_PAYMENTREQUEST_0_QTY0'],
                ]
            ];
      
            $plan_info_array['invoice_id'] = $checkout_details['PAYMENTREQUEST_0_INVNUM'];
            $plan_info_array['invoice_description'] = $checkout_details['PAYMENTREQUEST_0_DESC'];
            $plan_info_array['total'] = $checkout_details['PAYMENTREQUEST_0_AMT'];

            $response = $provider->doExpressCheckoutPayment($plan_info_array, $request->token, $request->PayerID);
            if (isset($response['PAYMENTINFO_0_PAYMENTSTATUS']) &&  $response['PAYMENTINFO_0_PAYMENTSTATUS'] == 'Completed' && in_array(strtoupper($response['ACK']), ['SUCCESS', 'SUCCESSWITHWARNING'])) 
            {
                $transaction = new SubscriptionTransaction();
                $transaction->teacher_id = Auth::User()->id;
                $transaction->subscription_plan_id = $plan_id;
                $transaction->transaction_id = $response['PAYMENTINFO_0_TRANSACTIONID'];
                $transaction->transaction_type = $response['PAYMENTINFO_0_TRANSACTIONTYPE'];
                $transaction->transaction_payment_type = $response['PAYMENTINFO_0_PAYMENTTYPE'];
                $transaction->transaction_time = date('Y-m-d H:i:s');
                $transaction->transaction_subscription_amount = $response['PAYMENTINFO_0_AMT'];
                $transaction->transaction_fees_amount = $response['PAYMENTINFO_0_FEEAMT'];
                $transaction->transaction_tax_amount = $response['PAYMENTINFO_0_TAXAMT'];
                $transaction->transaction_currency_code  = $response['PAYMENTINFO_0_CURRENCYCODE'];
                $transaction->transaction_status = $response['PAYMENTINFO_0_PAYMENTSTATUS'];
                $transaction->transaction_pending_reason = $response['PAYMENTINFO_0_PENDINGREASON'];
                $transaction->seller_paypal_account_id = $response['PAYMENTINFO_0_SELLERPAYPALACCOUNTID'];
                $transaction->save();

                $plan_info = SubscriptionPlan::where('id',$plan_id)->first();
                $current_date = date('Y-m-d');
                if($plan_info->plan_type == 'monthly')
                {
                    $date = strtotime($current_date);
                    $final_date = date("Y-m-d", strtotime("+1 month", $date));

                }
                elseif($plan_info->plan_type == 'yearly')
                {
                    $date = strtotime($current_date);
                    $final_date = date("Y-m-d", strtotime("+1 year", $date));
                }
                TeacherSubscription::updateOrCreate(
                [
                'teacher_id' => Auth::User()->id
                ],
                [
                "teacher_id" => Auth::User()->id,
                "subscription_plan_id" => $plan_id,
                "transaction_id" => $transaction->id,
                "subscription_start_date" => date('Y-m-d'),
                "subscription_end_date" => $final_date,
                "status" => 'active',
                ]);

                return redirect('teacher/'.'subscription-plans')->with('message', 'Payment has been done successfully!!.');

            }
            elseif(isset($response['PAYMENTINFO_0_PAYMENTSTATUS']) && $response['PAYMENTINFO_0_PAYMENTSTATUS'] == 'Pending' && in_array(strtoupper($response['ACK']), ['SUCCESS', 'SUCCESSWITHWARNING']))
            {
                $transaction = new SubscriptionTransaction();
                $transaction->teacher_id = Auth::User()->id;
                $transaction->subscription_plan_id = $plan_id;
                $transaction->transaction_id = $response['PAYMENTINFO_0_TRANSACTIONID'];
                $transaction->transaction_type = $response['PAYMENTINFO_0_TRANSACTIONTYPE'];
                $transaction->transaction_payment_type = $response['PAYMENTINFO_0_PAYMENTTYPE'];
                $transaction->transaction_time = date('Y-m-d H:i:s');
                $transaction->transaction_subscription_amount = $response['PAYMENTINFO_0_AMT'];
                $transaction->transaction_fees_amount = $response['PAYMENTINFO_0_FEEAMT'];
                $transaction->transaction_tax_amount = $response['PAYMENTINFO_0_TAXAMT'];
                $transaction->transaction_currency_code  = $response['PAYMENTINFO_0_CURRENCYCODE'];
                $transaction->transaction_status = $response['PAYMENTINFO_0_PAYMENTSTATUS'];
                $transaction->transaction_pending_reason = $response['PAYMENTINFO_0_PENDINGREASON'];
                $transaction->seller_paypal_account_id = $response['PAYMENTINFO_0_SELLERPAYPALACCOUNTID'];
                $transaction->save();

                return redirect('teacher/'.'subscription-plans')->with('message', 'Transaction Complete, but payment is still pending,You need to manually authorize this payment in your Paypal Account.');
            }

        }
        else
        {
            return redirect('teacher/'.'subscription-plans')->with('message', 'Error processing PayPal payment');
        }
    }


    public function squarePayment(Request $request,$plan_id)
    {
        if($plan_id)
        {
            $plan_info = SubscriptionPlan::where('id',$plan_id)->where('status','active')->first();
            // $teacher_subscription_info = TeacherSubscription::where(['teacher_id'=>Auth::User()->id])->first();
            if($plan_info)
            {
                // if($plan_info['plan_type'] == 'yearly')
                // {
                //     if($teacher_subscription_info)
                //     {
                //         $teacher_plan_info = SubscriptionPlan::where(['id'=>$teacher_subscription_info['subscription_plan_id']])->first();
                //         if($teacher_plan_info && $teacher_plan_info['plan_type'] == 'monthly')
                //         {

                //         }
                //     }
                //     else
                //     {
                //         $plan_price = $plan_info['price'];
                //     }
                // }
                $amount_money = new Money();
                $amount_money->setAmount($plan_info->price*100);
                $amount_money->setCurrency('USD');
                $key=Str::uuid()->toString();;
                $body = new CreatePaymentRequest(
                    $request->token,
                    $key,
                    $amount_money
                ); 
                $client = new SquareClient([
                    'accessToken' => config('square.square.secret'),
                    //'environment' => Environment::SANDBOX,
                    'environment' => Environment::PRODUCTION,
                ]);

                $api_response = $client->getPaymentsApi()->createPayment($body);

                if ($api_response->isSuccess()) 
                {
                    $result = $api_response->getResult();
                    $response = json_decode(json_encode($result, true));
                    $transaction = new SubscriptionTransaction();
                    $transaction->teacher_id = Auth::User()->id;
                    $transaction->subscription_plan_id = $plan_id;
                    $transaction->transaction_id = $response->payment->id;
                    $transaction->transaction_type = $response->payment->source_type;
                    $transaction->transaction_payment_type = $response->payment->source_type;
                    $transaction->transaction_time = date('Y-m-d H:i:s');
                    $transaction->transaction_subscription_amount = $response->payment->total_money->amount/100;
                    $transaction->transaction_fees_amount = 0.00;
                    $transaction->transaction_tax_amount = 0.00;
                    $transaction->transaction_currency_code  = $response->payment->total_money->currency;
                    $transaction->transaction_status = $response->payment->status;
                    $transaction->save();

                    $plan_info = SubscriptionPlan::where('id',$plan_id)->first();
                    $current_date = date('Y-m-d');  
                    if($plan_info->plan_type == 'monthly')  
                    {   
                        $date = strtotime($current_date);   
                        $final_date = date("Y-m-d", strtotime("+1 month", $date));  
                        
                    }   
                    elseif($plan_info->plan_type == 'yearly')   
                    {   
                        $date = strtotime($current_date);   
                        $final_date = date("Y-m-d", strtotime("+1 year", $date));   
                    }   
                    TeacherSubscription::updateOrCreate(    
                    [   
                    'teacher_id' => Auth::User()->id    
                    ],  
                    [   
                    "teacher_id" => Auth::User()->id,   
                    "subscription_plan_id" => $plan_id, 
                    "transaction_id" => $transaction->id,   
                    "subscription_start_date" => date('Y-m-d'), 
                    "subscription_end_date" => $final_date, 
                    "status" => 'active',   
                    ]); 
                    return response()->json([
                        'message'=>'Payment has been done successfully!!.',
                        'status'=> true,
                        ]);
                } 
                else 
                {
                    // $errors = $api_response->getErrors();
                    return response()->json([
                        'message'=>'Error processing Square payment',
                        'status'=> false,
                        ]);
                }
            }
            else
            {
                return response()->json([
                    'message'=>'Plan does not exist.',
                    'status'=> false,
                    ]);
            }
        }
        else
        {
            return response()->json([
                'message'=>'Something went wrong.',
                'status'=> false,
                ]);
        }

    }
}