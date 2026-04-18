<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HomeLayoutSettingValidation extends FormRequest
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

    if($this->action == 'home-section-one-add-slide' )
    {
      return [
        'heading' => 'required',
        'content' => 'required|min:150|max:500',
      ];
    }
    else if($this->action == 'home-section-one-edit-slide' || $this->action == 'home-section-two-edit-content')
    {
      return [
        'slide_id' => 'required',
        'heading' => 'required',
        'edit_content' => 'required|min:150|max:500',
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
