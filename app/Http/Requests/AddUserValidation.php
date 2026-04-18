<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\User;

class AddUserValidation extends FormRequest
{
  // use \App\Http\Requests\Response;

  /**
   * Determine if the user is authorized to make this request.
   *
   * @return bool
   */
  public function authorize()
  {
    return true;
  }

  /**
   * Get the validation rules that apply to the request.
   *
   * @return array
   */
  public function rules()
  {
    return [
      'first_name' => 'required',
      'last_name' => 'required',
      'email' => 'required|regex:/^(\s?[^\s,]+@[^\s,]+\.[^\s,]+\s?)*(\s?[^\s,]+@[^\s,]+\.[^\s,]+)$/|unique:users,email',
      'mobile_no' => 'required|regex:/^([0-9]{1}[0-9]{3,14})$/',
      'password' => 'required|min:8|regex:/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[a-zA-Z]).{8,}$/',
      'school' => 'required',
    ];
  }

  public function messages()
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
      'email.unique' => 'This email is already associated with a Visual Learning Kids account',
    ];
  }

  public function withValidator($validator)
  {
    $user = User::where('mobile_no',$this->country_code.$this->mobile_no)->first();
    if(!empty($user) && isset($user->mobile_no))
    {
      $validator->after(function ($validator) 
      {
        $validator->errors()->add('mobile_no', 'This mobile number is already associated with a Visual Learning Kids account');
      });
    }
    return;
  }
}
