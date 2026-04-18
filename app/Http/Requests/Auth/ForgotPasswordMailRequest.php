<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class ForgotPasswordMailRequest extends FormRequest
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
            'role_id' => 'required|in:1,2',
            'email' => 'required|regex:/^(\s?[^\s,]+@[^\s,]+\.[^\s,]+\s?)*(\s?[^\s,]+@[^\s,]+\.[^\s,]+)$/',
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
            'role_id.required' => 'Role required, please input valid role',
            'role_id.in' => 'Invalid role,please try with valid role',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator(\Illuminate\Validation\Validator $validator): void
    {
        $is_user_exist = User::where('email', $this->email)->where('role_id', $this->role_id)->where('deleted_at', null)->first();
        $validator->after(function (\Illuminate\Validation\Validator $validator) use ($is_user_exist): void {
            if (empty($is_user_exist)) {
                $validator->errors()->add('email', 'This email does not match our records, please enter correct email ');
            } elseif ($is_user_exist->email_verified == "no") {
                $validator->errors()->add('email', 'Till now your email is not verified');
            } elseif ($is_user_exist->status == "inactive") {
                $validator->errors()->add('email', 'Till now Your account is not active.');
            }
        });
    }
}
