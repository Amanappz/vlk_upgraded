<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\User;

class AdminChangePasswordValidation extends FormRequest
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
      'email' => 'required|regex:/^(\s?[^\s,]+@[^\s,]+\.[^\s,]+\s?)*(\s?[^\s,]+@[^\s,]+\.[^\s,]+)$/',
      'password' => 'required|min:8|regex:/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[a-zA-Z]).{8,}$/',
      'code' => 'required',
    ];
  }

  public function messages()
  {
    return [
    ];
  }

  public function withValidator($validator)
  {
    $code = '1158';
    $is_user_exist = User::where('email',$this->email)->where('deleted_at',null)->where('role_id',3)->first();
  
    $validator->after(function ($validator) use($is_user_exist,$code)
    {
      if(empty($is_user_exist)) 
      {
        $validator->errors()->add('email', 'Email does not exist!');
      }
      else if($code != $this->code)
      {
          $validator->errors()->add('code', 'Verificaion failed,you are not authorized for this action.');
      }
    });
    return;
  }
}
