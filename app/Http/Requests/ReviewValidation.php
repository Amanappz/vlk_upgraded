<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReviewValidation extends FormRequest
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
      'images.*' => 'required|mimes:jpeg,jpg,png',
      'content' => 'required|min:100|max:300',
      'ratings' => 'required|integer|min:1|max:5',
      'reviewer' => 'required|min:10|max:17',
      'profession' => 'required|min:10|max:44',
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
