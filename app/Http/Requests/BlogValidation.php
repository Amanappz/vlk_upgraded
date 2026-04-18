<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BlogValidation extends FormRequest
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
      'heading' => 'required',
      'sub_heading' => 'required',
      'content' => 'required',
      'images.*' => 'mimes:jpeg,jpg,png'
    ];
  }

  public function messages()
  {
    return [];
  }

  public function withValidator($validator)
  {
    //
  }
}
