<?php

namespace App\Http\Requests\Auth;

use App\Models\School;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;

class LoginRequest extends FormRequest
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
            'email' => 'required|regex:/^(\s?[^\s,]+@[^\s,]+\.[^\s,]+\s?)*(\s?[^\s,]+@[^\s,]+\.[^\s,]+)$/',
            'password' => 'required|min:8|regex:/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[a-zA-Z]).{8,}$/',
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
            'email.required' => 'This field is required',
            'password.required' => 'This field is required',
            'password.min' => 'The password must be at least 8 characters',
            'password.regex' => 'The password field Should have at least 1 lowercase and 1 uppercase and 1 number',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator(\Illuminate\Validation\Validator $validator): void
    {
        $is_user_exist = User::where('email', $this->email)->where('deleted_at', null)->first();
        $validator->after(function (\Illuminate\Validation\Validator $validator) use ($is_user_exist): void {
            if (empty($is_user_exist)) {
                $validator->errors()->add('email', 'Email does not exist!');
            } elseif (!Hash::check($this->password, $is_user_exist->password)) {
                $validator->errors()->add('password', 'Wrong Password');
            } elseif ($is_user_exist->email_verified == "no" && $this->role_id == 2) {
                $resend_verification_link = '<a href="#" id="resend-verification-link" data-id="' . $is_user_exist->id . '">Resend verification email</a>';
                $validator->errors()->add('email', 'Please verify your account. We have send you an email.' . $resend_verification_link);
            } elseif ($is_user_exist->email_verified == "no" && $this->role_id == 1) {
                $resend_verification_link = '<a href="' . url('/verify-otp') . '/' . $is_user_exist->id . '" id="resend-verification-link" data-id="' . $is_user_exist->id . '">Verify Account</a>';
                $validator->errors()->add('email', 'Please verify your account.' . $resend_verification_link);
            } elseif ($is_user_exist->status == "inactive") {
                $validator->errors()->add('email', 'Please verify your account. We have send you an email.');
            } elseif (!empty($is_user_exist) && $is_user_exist->role_id == 1 && $this->role_id == 2) {
                $validator->errors()->add('email', 'Please enter valid Student Email id.');
            } elseif (!empty($is_user_exist) && $is_user_exist->role_id == 2 && $this->role_id == 1) {
                $validator->errors()->add('email', 'Please enter valid Teacher Email id.');
            } elseif ($this->role_id == 1 && $this->role_id) {
                if ($is_user_exist->referal_code != null && empty($this->referral_code)) {
                    $validator->errors()->add('referral_code', 'Please enter referral code.');
                } elseif ($is_user_exist->referal_code != null && !empty($this->referral_code)) {
                    $school = School::where(['referral_code' => $this->referral_code])->first();
                    if (empty($school)) {
                        $validator->errors()->add('referral_code', 'Referral code does not exist.');
                    } elseif (!empty($school) && $school->status == 'inactive') {
                        $validator->errors()->add('referral_code', 'Please contact the administrator at visuallearningkids@gmail.com');
                    }
                }
            } elseif (isset($this->user_type) && ($this->user_type == 'admin')) {
                if ($is_user_exist->role_id != 3) {
                    $validator->errors()->add('email', 'Please enter valid admin email.');
                }
            } elseif (isset($this->user_type) && ($this->user_type == 'district-management')) {
                if ($is_user_exist->role_id != 4) {
                    $validator->errors()->add('email', 'Please enter valid district management email.');
                }
            }
        });
    }
}
