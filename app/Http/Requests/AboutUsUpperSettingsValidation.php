<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AboutUsUpperSettingsValidation extends FormRequest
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

    if($this->action == 'add-heading' )
    {
      return [
        'value' => 'required|min:25',
      ];
    }
    else if($this->action == 'edit-heading')
    {
      return [
        'key_id' => 'required',
        'value' => 'required|min:25',
      ];
    }
    else if($this->action == 'add-card')
    {
      return [
        'heading' => 'required',
        'content' => 'required|min:150',
      ];
    }
    else if($this->action == 'edit-card')
    {
      return [
        'key_id' => 'required',
        'heading' => 'required',
        'content' => 'required|min:150',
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
