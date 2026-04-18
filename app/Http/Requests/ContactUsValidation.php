<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactUsValidation extends FormRequest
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
      'address_1' => 'required',
      'city' => 'required',
      'state' => 'required',
      'pin_code' => 'required',
      'message' =>'required',
    ];
  }

  public function messages()
  {
    return [
      'first_name.required' => 'This field is required',
      'last_name.required' => 'This field is required',
      'address_1.required' => 'This field is required',
      'city.required' => 'This field is required',
      'state.required' => 'This field is required',
      'pin_code.required' => 'This field is required',
      'message.required' => 'This field is required',
    ];
  }

  public function withValidator($validator)
  {
    
  }
}
