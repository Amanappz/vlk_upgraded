<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class ForgotPasswordOtpRequest extends FormRequest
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
            'mobile_no' => 'required|regex:/^([0-9]{1}[0-9]{3,14})$/',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'mobile_no.regex' => 'Please enter a valid phone number',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator(\Illuminate\Validation\Validator $validator): void
    {
        $is_user_exist = User::where('mobile_no', $this->country_code . $this->mobile_no)->where('deleted_at', null)->first();
        $validator->after(function (\Illuminate\Validation\Validator $validator) use ($is_user_exist): void {
            if (empty($is_user_exist)) {
                $validator->errors()->add('mobile_no', 'This mobile no. does not match our records, please enter correct number');
            } elseif ($is_user_exist->email_verified == "no") {
                $validator->errors()->add('email', 'Till now your mobile on. is not verified');
            } elseif ($is_user_exist->status == "inactive") {
                $validator->errors()->add('email', 'Till now Your account is not active.');
            }
        });
    }
}
