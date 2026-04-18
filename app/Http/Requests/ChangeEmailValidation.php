<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\User;

class ChangeEmailValidation extends FormRequest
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
      'member_id' => 'required',
      'email' => 'required|regex:/^(\s?[^\s,]+@[^\s,]+\.[^\s,]+\s?)*(\s?[^\s,]+@[^\s,]+\.[^\s,]+)$/|unique:users,email',
    ];
  }

  public function messages()
  {
    return [
      'email.required' => 'This field is required',
      'email.unique' => 'This email is already associated with a Visual Learning Kids account',
    ];
  }

  public function withValidator($validator)
  {
    //
  }
}
