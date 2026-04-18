<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Http;

class VerifyOtpRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'otp' => 'required',
            'user_id' => 'required',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator(\Illuminate\Validation\Validator $validator): void
    {
        $is_user_exist = User::where('id', $this->user_id)->where('deleted_at', null)->first();
        $validator->after(function (\Illuminate\Validation\Validator $validator) use ($is_user_exist): void {
            if (empty($is_user_exist)) {
                $validator->errors()->add('otp', 'User does not exist.');
            } elseif ($is_user_exist->email_verified == "yes" && $is_user_exist->status == "active" && $this->type == "verify-otp") {
                $validator->errors()->add('otp', 'Your account already verified and active.');
            } elseif ($is_user_exist->status == "inactive" && $is_user_exist->email_verified == "no") {
                $vonage_response = $this->verifyOtp($is_user_exist->mobile_code, $this->otp);
                if (isset($vonage_response->status) && $vonage_response->status != 0) {
                    if ($vonage_response->status == 16) {
                        $resend_verification_link = '<a href="#" id="resend-verification-link" data-id="' . $is_user_exist->id . '">Resend otp</a>';
                        $validator->errors()->add('otp', 'Please enter valid otp. ' . $resend_verification_link);
                    } elseif ($vonage_response->status == 17) {
                        $resend_verification_link = '<a href="#" id="resend-verification-link" data-id="' . $is_user_exist->id . '">Resend otp</a>';
                        $validator->errors()->add('otp', 'The wrong otp was provided too many times ' . $resend_verification_link);
                    } else {
                        $resend_verification_link = '<a href="#" id="resend-verification-link" data-id="' . $is_user_exist->id . '">Resend otp</a>';
                        $validator->errors()->add('otp', 'Something went wrong,please try again ' . $resend_verification_link);
                    }
                }
            } elseif ($is_user_exist->status == "active" && $is_user_exist->email_verified == "yes") {
                $vonage_response = $this->verifyOtp($is_user_exist->mobile_code, $this->otp);
                if (isset($vonage_response->status) && $vonage_response->status != 0) {
                    if ($vonage_response->status == 16) {
                        $resend_verification_link = '<a href="#" id="resend-verification-link" data-id="' . $is_user_exist->id . '">Resend otp</a>';
                        $validator->errors()->add('otp', 'Please enter valid otp. ' . $resend_verification_link);
                    } elseif ($vonage_response->status == 17) {
                        $resend_verification_link = '<a href="#" id="resend-verification-link" data-id="' . $is_user_exist->id . '">Resend otp</a>';
                        $validator->errors()->add('otp', 'The wrong otp was provided too many times ' . $resend_verification_link);
                    } else {
                        $resend_verification_link = '<a href="#" id="resend-verification-link" data-id="' . $is_user_exist->id . '">Resend otp</a>';
                        $validator->errors()->add('otp', 'Something went wrong,please try again ' . $resend_verification_link);
                    }
                }
            }
        });
    }

    /**
     * Verify OTP via Vonage API.
     */
    public function verifyOtp(string $request_id, string $otp): mixed
    {
        try {
            $url = 'https://api.nexmo.com/verify/check/json?&api_key=' . env('VONAGE_API_KEY') . '&api_secret=' . env('VONAGE_API_SECRET') . '&request_id=' . $request_id . '&code=' . $otp;
            $response = Http::get($url);
            $decode_response = json_decode($response);
            return $decode_response;
        } catch (\Exception $e) {
            return false;
        }
    }
}
