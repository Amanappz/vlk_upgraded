<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\User;
use Auth;

class EditProfileValidation extends FormRequest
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
    if(Auth::User()->id == '1')
    {
      return [

      'profile_image' => 'mimes:jpeg,png,jpg',
      'first_name' => 'required',
      'last_name' => 'required',
      'email' => 'required|regex:/^(\s?[^\s,]+@[^\s,]+\.[^\s,]+\s?)*(\s?[^\s,]+@[^\s,]+\.[^\s,]+)$/|unique:users,email,'.Auth::User()->id,
      // 'mobile_no' =>'required|regex:/^(\d{10,10})$/|unique:users,mobile_no,'.Auth::User()->id,
      'district' =>'required',
      ];
    }
    else
    {
      if(Auth::User()->user_type == 'sso')
      {
        return [
        'profile_image' => 'mimes:jpeg,png,jpg',
        'first_name' => 'required',
        'last_name' => 'required',
        ];
      }
      else
      {
        return [
        'profile_image' => 'mimes:jpeg,png,jpg',
        'first_name' => 'required',
        'last_name' => 'required',
        'email' => 'required|regex:/^(\s?[^\s,]+@[^\s,]+\.[^\s,]+\s?)*(\s?[^\s,]+@[^\s,]+\.[^\s,]+)$/|unique:users,email,'.Auth::User()->id,
        ];
      }
    }
  }

  public function messages()
  {
    return [
      'mobile_no.regex' => 'Mobile no. value should be digit and It should have 10 digit. ',
    ];
  }

  public function withValidator($validator)
  {
    if(Auth::User()->user_type == 'normal')
    {
      $is_user_exist = User::where('email',$this->email)->first();
      $validator->after(function ($validator) use ($is_user_exist) {
          if(empty($is_user_exist)) {
            $validator->errors()->add('email', 'Email does not exist!');
          }
      });
      return;
    }
  }
}
