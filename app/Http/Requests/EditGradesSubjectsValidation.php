<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\User;
use Auth;

class EditGradesSubjectsValidation extends FormRequest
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
    return 
    [
      'grades.*' => 'required',
      'subjects.*' => 'required',
    ];
  }

  public function messages()
  {
    return [
      'grades.*.required' => 'This field is required.',
      'subjects.*.required' => 'This field is required.',
    ];
  }

  public function withValidator($validator)
  {
    
  }
}
