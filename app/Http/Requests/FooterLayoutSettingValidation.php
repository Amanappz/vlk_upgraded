<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FooterLayoutSettingValidation extends FormRequest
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
      'action' => 'required'
    ];

    if($this->action == 'footer-add-address' )
    {
      return [
        'value' => 'required|min:25|max:60',
      ];
    }
    else if($this->action == 'footer-edit-address')
    {
      return [
        'key_id' => 'required',
        'value' => 'required|min:25|max:60',
      ];
    }
    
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
