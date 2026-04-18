<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AboutUsOurTeamSettingsValidation extends FormRequest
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

    if($this->action == 'add-member')
    {
      return [
        'image.*' => 'required|mimes:jpeg,jpg,png|size:2048',
        'content' => 'required|min:150',
        'member_name' => 'required',
        'member_designation' => 'required',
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
    return [
      'image.*.required' => 'This field is required.',
      'image.*.mimes' => 'Image should be jpeg,jpg,png type.',
      'image.*.dimensions' => 'Image has invalid dimension',
    ];
  }

  public function withValidator($validator)
  {
    //
  }
}
