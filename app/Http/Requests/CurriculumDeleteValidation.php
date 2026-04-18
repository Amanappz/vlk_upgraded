<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\CurriculumFolder;

class CurriculumDeleteValidation extends FormRequest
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
      'folder_id' => 'required',
      'verification_code' => 'required',
    ];
  }

  public function messages()
  {
    return [
    ];
  }

  public function withValidator($validator)
  {
    $code = '1158';
    $is_folder_exist = CurriculumFolder::where('id',$this->folder_id)->first();
  
    $validator->after(function ($validator) use($is_folder_exist,$code)
    {
      if(empty($is_folder_exist)) 
      {
        $validator->errors()->add('folder_id', 'Folder does not exist!');
      }
      else if($code != $this->verification_code)
      {
          $validator->errors()->add('verification_code', 'Verificaion failed,you are not authorized for this action.');
      }
    });
    return;
  }
}
