<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EditLogoValidation extends FormRequest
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
      'image.*' => 'required|mimes:jpeg,jpg,png,svg|dimensions:width=170,height=68',
    ];
  }

  public function messages()
  {
    return [
      'image.*.required' => 'This field is required.',
      'image.*.mimes' => 'Image should be jpeg,jpg,png,svg type.',
      'image.*.dimensions' => 'Image has invalid dimension',
    ];
  }

  public function withValidator($validator)
  {
    //
  }
}
