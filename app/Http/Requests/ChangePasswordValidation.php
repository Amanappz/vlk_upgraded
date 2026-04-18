<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ChangePasswordValidation extends FormRequest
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
      'old_password' => 'required',
      'new_password' => 'required|min:8|regex:/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[a-zA-Z]).{8,}$/',
      'confirm_new_password' => 'required|min:8|same:new_password|regex:/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[a-zA-Z]).{8,}$/',
    ];
  }

  public function messages()
  {
    return [
      'old_password.required' => 'This field is required',
      'new_password.required' => 'This field is required',
      'confirm_new_password.required' => 'This field is required',
      'new_password.min' => 'The password must be at least 8 characters',
      'new_password.regex' => 'The password field Should have at least 1 lowercase and 1 uppercase and 1 number',
    ];
  }
}
