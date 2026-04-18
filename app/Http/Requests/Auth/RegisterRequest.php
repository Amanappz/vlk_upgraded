<?php

namespace App\Http\Requests\Auth;

use App\Models\School;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
        $is_required = "required";
        if ($this->role_id == 2) {
            $is_required = "nullable";
        }

        return [
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|regex:/^(\s?[^\s,]+@[^\s,]+\.[^\s,]+\s?)*(\s?[^\s,]+@[^\s,]+\.[^\s,]+)$/|unique:users,email',
            'mobile_no' => '' . $is_required . '|regex:/^([0-9]{1}[0-9]{3,14})$/',
            'state' => '' . $is_required . '',
            'password' => 'required|min:8|regex:/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[a-zA-Z]).{8,}$/',
            'role_id' => 'required|in:1,2',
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
            'first_name.required' => 'This field is required',
            'last_name.required' => 'This field is required',
            'email.required' => 'This field is required',
            'password.required' => 'This field is required',
            'password.min' => 'The password must be at least 8 characters',
            'password.regex' => 'The password field Should have at least 1 lowercase and 1 uppercase and 1 number',
            'mobile_no.regex' => 'Please enter a valid phone number',
            'mobile_no.unique' => 'This mobile number is already associated with a Visual Learning Kids account',
            'role_id.required' => 'Role required, please input valid role',
            'role_id.in' => 'Invalid role,please try with valid role',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator(\Illuminate\Validation\Validator $validator): void
    {
        $role_id = $this->role_id;
        $user = User::where('mobile_no', $this->country_code . $this->mobile_no)->first();
        if (!empty($user) && isset($user->mobile_no)) {
            $validator->after(function (\Illuminate\Validation\Validator $validator): void {
                $validator->errors()->add('mobile_no', 'This mobile number is already associated with a Visual Learning Kids account');
            });
        }

        if (is_numeric($role_id) && $role_id == 1 && $this->referal_code) {
            $school = School::where(['referral_code' => $this->referal_code])->first();

            $validator->after(function (\Illuminate\Validation\Validator $validator) use ($school): void {
                if (empty($school)) {
                    $validator->errors()->add('referal_code', 'Referral code does not exist.');
                } elseif ($school && $school->status == 'active') {
                    $code_users = User::where('referal_code', $this->referal_code)->count();
                    if ($school->no_of_users == $code_users) {
                        $validator->errors()->add('referal_code', 'Referral code reached the max limit,Please contact to administrator.');
                    } elseif ($this->district_school == null) {
                        $validator->errors()->add('district_school', 'School field is required.');
                    }
                } elseif ($school && $school->status == 'inactive') {
                    $validator->errors()->add('referal_code', 'Please contact to administrator.');
                }
            });
        }
    }
}
