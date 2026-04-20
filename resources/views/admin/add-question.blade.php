@extends('layouts.admin.master')
@section('content')

<input type="hidden" name="" id="current-page" value="add-question">
<input type="hidden" name="" id="video-id" value="{{ $video_detail->items[0]->id }}">
<input type="hidden" name="" id="video_start_time" value="{{ isset($my_content->video_start_time) ? $my_content->video_start_time : ''  }}">
<input type="hidden" name="" id="video_end_time" value="{{ isset($my_content->video_end_time) ? $my_content->video_end_time : ''  }}">
<input type="hidden" name="" id="question-id" value="">
<input type="hidden" name="" id="question-current-time" value="">
<input type="hidden" name="" id="current-question-id" value="">
<input type="hidden" name="" id="video-end-time" value="">
<input type="hidden" name="" id="video-start-time" value="">
<input type="hidden" name="" id="my-content-id" value="{{$content_id}}">
<input type="hidden" name="" id="folder-id" value="{{ app('request')->input('folder_id') }}">
@php
if(isset($my_content->id))
{
    $content_id =  $my_content->id;
}
else
{
    $content_id =  0;
}
@endphp
    <section class="pb-5 pt-3 py-sm-5 mt-md-3 mt-lg-4">
        <div class="container">
            
            <div class="row mt-3 pb-5">
                <div class="col-md-7 col-12 mb-3 mb-md-0">
                    <span class="dark_text_1 pr-4 border_right_1">Edit Video</span>
                    <span class="green_text_1 ml-3">Add Questions</span>
                </div>
                <div class="col-12 col-md-5 d-flex justify-content-md-end mt-2 mt-md-0">
                  <div class="video_details">
                    <a href="{{asset('admin/curriculum')}}/{{ app('request')->input('folder_id') }}"><button type="button" class="btn btn_save text-white px-3 green_btn " id="" style="font-size:16px"><i  class="fa">&#xf100;</i> Previous</button></a>
                  </div>
                  <div>
                  <button type="button" class="btn btn_save text-white px-5 green_btn ml-3" id="save-final-video">Finish</button>
              </div>
                </div>
            </div>

            <div class="video_container_wrapper">
                <div class="row">
                    <div class="col-12">
                      <div class="row  mt-0 mt-md-4">
                          <div class="col-12 col-sm-8">
                              <div class="video_details">
                                  <h3>{{\Illuminate\Support\Str::limit($video_detail->items[0]->snippet->title,$limit = 30, $end = ' ...')}}</h3>
                                  <span>{{$video_detail->items[0]->snippet->channelTitle}}</span>
                              </div>
                          </div>
                          <div class="col-12 col-sm-4 d-sm-flex justify-content-sm-end">
                              <div class="video_details">
                                  <h4 class="pt-1">Duration</h4>
                                  <span id="video-duration"></span>
                              </div>
                          </div>
                      </div>
                    </div>
                    <div class="col-md-8 py-2">
                        <div class="video_wrapper mt-2">
                            <div class="player">
                                <div id="video-placeholder" class="player__video viewer" > 
                                </div>
                                <div class="player__controls row align-items-center py-3 mx-0 no-gutters">
                                    <div class="col-lg-1 col-md-2 col-sm-1 col-2 order-1 pr-1">
                                        <button class="player__button toggle btn" id="play">
                                            <img loading="lazy" src="{{ asset('assets/dist/img/Buttons-vid-Play.svg') }}">
                                        </button>
                                        <button class="player__button toggle btn" id="pause" style="display:none">
                                            <img loading="lazy" src="{{ asset('assets/dist/img/Buttons-Pause.svg') }}" >
                                        </button>
                                    </div>
                                    <div class="col-lg-9 col-md-8 col-sm-8 col-7 order-2 order-sm-2 pr-2 pl-sm-4 pl-md-0">
                                        <!-- <div class="progress">
                                            <div class="progress__filled"></div>
                                        </div> -->
                                        <input type="range" id="progress-bar" value="0" min="0" max="" class="progress ">
                                        <div class="pseudoTimeUpdates position-relative w-100" id="markers">
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-3 col-3 order-3 order-sm-3 pl-2 d-flex justify-content-end">
                                        <!-- <span id="timelapse"></span> -->
                                        <span id="current-time" class="mr-2"></span>
                                        <span id="duration"></span>
                                    </div>
                                    <!-- <div class="col-lg-3 col-md-3 col-sm-3 col-6 order-2 order-sm-3">
                                        <div class="volume_control d-flex align-items-center">
                                            <i class="fa fa-volume-up" aria-hidden="true"></i> <input type="range"
                                                name="volume" class="player__slider" min="0" max="1" step="0.05"
                                                value="1">
                                        </div>
                                    </div> -->
                                </div>
                                <div class="mt-3 row">
                                  <div class="col-lg-9 col-md-8 col-sm-6 col-7 pr-2 pl-sm-4 pl-md-0 offset-lg-1 offset-md-2 offset-2 mt-2">
                                     <!-- The IONrangeSlider container -->
                                        <div id="range" class="range ml-lg-4"></div>
                                    </div>
                                    </div>
                            </div>
                        </div>
                        <div class="row py-4 py-md-3">
                            <div class="col-lg-3 col-6">
                                <button type="button" class="btn btn_add_undo_reset py-2 btn-block" id="add-question-btn">
                                    Add Question
                                </button>
                            </div>

                            <div class="col-lg-3 col-6">
                                <button type="button" class="btn btn_add_undo_reset py-2 btn-block" value="" id="undo">
                                    Undo
                                </button>
                            </div>

                            <div class="col-lg-3 col-6">
                                <button type="button" class="btn btn_add_undo_reset py-2 btn-block" id="reset">
                                    Reset
                                </button>
                            </div>

                            <div class="col-lg-3 col-6">
                                <button type="button" class="btn btn_add_undo_reset py-2 btn-block" id="add-cut" disabled>
                                    Add Cut
                                </button>
                            </div>
                        </div>

                        <div class="questions_list mt-2 mt-md-5 pb-2 pl-2 pl-sm-3" id="added-question">
                        </div>

                    </div>
                    <div class="col-md-4 pt-0 pb-3 py-md-2"> 
                      <div class="questions_block mt-2 form-group py-3">
                        <div id="add-question-div" style="display: none;">
                          <label>Question</label>
                          <textarea class="form-control mb-2" rows="3" placeholder="Enter your question here......" required  data-parsley-trigger="focusout" data-parsley-required-message="Question field is required" id="question"></textarea>
                        </div>
                          <div class="answer_block pl-4" id="add-answer-div" style="display: none;">
                            <div class="answer-check answer-check-radio pl-0 custom-control custom-radio">
                                <fieldset class="custom_fielset">
                                    <legend class="custom_legend">
                                        <input class="custom-control-input" type="checkbox" name="answerRadios"
                                            id="answerRadios1" value="1" required="" data-parsley-errors-container="#radio-button-error" data-parsley-required-message="Please select at least one right answer.">
                                        <label class="custom-control-label" for="answerRadios1">
                                            Answer 1
                                        </label>
                                    </legend>
                                    <legend class="custom_legend custom_legend_right">
                                        <img loading="lazy" src="{{ asset('assets/dist/img/Union-3.svg') }}" class="incorrect d-none incorrect-icon" id="incorrect-answer-answerRadios1">
                                        <img loading="lazy" src="{{ asset('assets/dist/img/Checkbox.svg') }}" class="correct d-none correct-icon" id="correct-answer-answerRadios1">
                                    </legend>

                                    <textarea class="custom_textarea" rows="1"
                                        placeholder="Type your text here..." name="answers[]" id="ckeditor-answer1" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required"></textarea>
                                </fieldset>
                            </div>
                            <div class="answer-check answer-check-radio pl-0 custom-control custom-radio">
                                <fieldset class="custom_fielset">
                                    <legend class="custom_legend">
                                        <input class="custom-control-input" type="checkbox" name="answerRadios"
                                            id="answerRadios2" value="2">
                                        <label class="custom-control-label" for="answerRadios2">
                                            Answer 2
                                        </label>
                                    </legend>
                                    <legend class="custom_legend custom_legend_right">
                                        <img loading="lazy" src="{{ asset('assets/dist/img/Union-3.svg') }}" class="incorrect d-none incorrect-icon" id="incorrect-answer-answerRadios2">
                                        <img loading="lazy" src="{{ asset('assets/dist/img/Checkbox.svg') }}" class="correct d-none correct-icon" id="correct-answer-answerRadios2">
                                    </legend>

                                    <textarea class="custom_textarea" rows="1"
                                        placeholder="Type your text here..." name="answers[]" id="ckeditor-answer2" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required"></textarea>
                                </fieldset>
                            </div>
                            <div class="answer-check answer-check-radio pl-0 custom-control custom-radio">
                                <fieldset class="custom_fielset">
                                    <legend class="custom_legend">
                                        <input class="custom-control-input" type="checkbox" name="answerRadios"
                                            id="answerRadios3" value="3">
                                        <label class="custom-control-label" for="answerRadios3">
                                            Answer 3
                                        </label>
                                    </legend>
                                    <legend class="custom_legend custom_legend_right">
                                        <img loading="lazy" src="{{ asset('assets/dist/img/Union-3.svg') }}" class="incorrect d-none incorrect-icon" id="incorrect-answer-answerRadios3">
                                        <img loading="lazy" src="{{ asset('assets/dist/img/Checkbox.svg') }}" class="correct d-none correct-icon" id="correct-answer-answerRadios3">
                                    </legend>

                                    <textarea class="custom_textarea" rows="1"
                                        placeholder="Type your text here..." name="answers[]" id="ckeditor-answer3" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required"></textarea>
                                </fieldset>
                            </div>
                            <div class="answer-check answer-check-radio pl-0 custom-control custom-radio">
                                <fieldset class="custom_fielset">
                                    <legend class="custom_legend">
                                        <input class="custom-control-input" type="checkbox" name="answerRadios"
                                            id="answerRadios4" value="4">
                                        <label class="custom-control-label" for="answerRadios4">
                                            Answer 4
                                        </label>
                                    </legend>
                                    <legend class="custom_legend custom_legend_right">
                                        <img loading="lazy" src="{{ asset('assets/dist/img/Union-3.svg') }}" class="incorrect d-none incorrect-icon" id="incorrect-answer-answerRadios4">
                                        <img loading="lazy" src="{{ asset('assets/dist/img/Checkbox.svg') }}" class="correct d-none correct-icon" id="correct-answer-answerRadios4">
                                    </legend>

                                    <textarea class="custom_textarea" rows="1"
                                        placeholder="Type your text here..." name="answers[]" id="ckeditor-answer4" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required"></textarea>
                                </fieldset>
                            </div>
                            <div id="add-more-answer-div">
                                
                            </div>
                            <span id="add-more-answer" class="add_another_text">+ Add more</span><span class="remove_another_text" >Remove</span>
                          </div>
                        <div id="save-question-btn-div" style="display: none;" class="text-center text-md-left">
                          <button class="btn-custom add_continue px-lg-5 px-md-3  py-2 mt-4" id="save-question-btn">Add & Continue</button>
                          <div id="radio-button-error"></div>
                        </div>
                      </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script src="{{ asset('assets/dist/js/admin/video-editing.js') }}?v=5.0"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/noUiSlider/14.6.3/nouislider.js" integrity="sha512-yXELjsAYxGohZYJmy7nd/cYafOZDUR61poJmF1BNpl6B2em0rVCLDMd/2hwtYAEeXE13MaiNc598Zl8kEj3lPQ==" crossorigin="anonymous"></script>
<script type="text/javascript">

var Toast = Swal.mixin({
    toast: true,
    position: 'top',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
});

var mathElements = [
'math',
'maction',
'maligngroup',
'malignmark',
'menclose',
'merror',
'mfenced',
'mfrac',
'mglyph',
'mi',
'mlabeledtr',
'mlongdiv',
'mmultiscripts',
'mn',
'mo',
'mover',
'mpadded',
'mphantom',
'mroot',
'mrow',
'ms',
'mscarries',
'mscarry',
'msgroup',
'msline',
'mspace',
'msqrt',
'msrow',
'mstack',
'mstyle',
'msub',
'msup',
'msubsup',
'mtable',
'mtd',
'mtext',
'mtr',
'munder',
'munderover',
'semantics',
'annotation',
'annotation-xml'
];
  var answer_count = 4;
  var progress_bar = $('#progress-bar').css('width');
  $('#range').css('width',progress_bar);
  renderAddedQuestions(video_id);
  var textarea_name_id= {};
  var question_module_counter = 0;

  var isValid = true,
  right_answer;

  function renderQuestionAnswer(question_id,question_number)
  {
    // DEPRECATED: This function is kept for backward compatibility only
    // New code should use renderQuestionsAtTimestamp() instead

    // Get the question timing and redirect to new function
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type: "GET",
      url:"{{ url('admin/get-added-question') }}"+'/'+question_id,
      success: function(data) {
        if(data.status == true && data.question) {
          // Call the new function with the timestamp
          renderQuestionsAtTimestamp(data.question.question_timing);
        }
      }
    });
    return;

    // OLD CODE BELOW - NOT EXECUTED
    if(count == 0)
    {
      return $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: "GET",
        url:"{{ url('admin/get-added-question') }}"+'/'+question_id,
        success: async function(data)
        {
            if(data.status == true)
            {
              count++;
              question_time = data.question.question_timing;
              $("#question-id").val(question_id);
              $("#add-question-div").empty();
              $("#add-answer-div").empty();
              // $("#continue-btn-div").empty();
              $("#save-question-btn-div").empty();

              $('#add-question-div').append('<label>Question # <span id="question-number-span">'+question_number+'</span"></label><textarea class="form-control mb-2" rows="3" placeholder="Enter your question here......" required  data-parsley-trigger="focusout" data-parsley-required-message="Question field is required" id="question" name="ckeditor">'+data.question.question+'</textarea>');
               await ClassicEditor.create( document.querySelector(  '[name="ckeditor"]'  ), {
                plugins: [ Link, Bold, Italic ,Subscript,Superscript,Underline,ImageBlock,ImageInsert,Paragraph,SimpleUploadAdapter],
                // plugins: [ Link, SimpleUploadAdapter, Bold, Italic ,Subscript,Superscript,Underline],
                removePlugins: ['scayt'],
                toolbar: {
                    items: [ 'link','imageUpload','-','bold', 'italic', 'underline','|','subscript', 'superscript'],
                    shouldNotGroupWhenFull: true
                },
                image: {
                    toolbar: ['imageTextAlternative']
                },
                simpleUpload: {
                    uploadUrl: `{{ route('ckeditor.admin.uploadfile').'?_token='.csrf_token() }}`
                }
              })
              .then( editor => {
                textarea_name_id[(document.querySelector( '[name="ckeditor"]' )).id] =  editor
              } )
              .catch( error => {
                  // console.error( Object.values(error ));
              } );
            // CKEDITOR.plugins.addExternal('ckeditor_wiris', 'https://ckeditor.com/docs/ckeditor4/4.16.0/examples/assets/plugins/ckeditor_wiris/', 'plugin.js');
            // CKEDITOR.replace( 'ckeditor',{
            // // extraPlugins: 'ckeditor_wiris',
            // filebrowserUploadUrl: "{{route('ckeditor.upload.admin', ['_token' => csrf_token() ])}}",
            // filebrowserUploadMethod: 'form',
            // // For now, MathType is incompatible with CKEditor file upload plugins.
            // // removePlugins: 'uploadimage,uploadwidget,uploadfile,filetools,filebrowser',
            // removeButtons: 'About,JustifyLeft,JustifyCenter,JustifyRight,JustifyBlock,Styles,Format,Font,FontSize,Cut,Copy,Paste,PasteText,PasteFromWord,-,Print,SpellChecker,Scayt,Undo,Redo,Find,Replace,SelectAll,RemoveFormat,Unlink,Anchor,NumberedList,BulletedList,Outdent,Indent,Blockquote,Maximize,HorizontalRule,SpecialChar,Table,Source,Strike',
            // height: 80,
            // contentsCss: "body {font-size: 18px;}",
            // scayt_autoStartup: true,
            // scayt_maxSuggestions: 3,
            // scayt_sLang: 'en_US',
            // // Update the ACF configuration with MathML syntax.
            // extraAllowedContent: mathElements.join(' ') + '(*)[*]{*};img[data-mathml,data-custom-editor,role](Wirisformula)'
            // }  );
                    $('#question').attr('required', '');

                if(data.question.question_type == 'multiple_choice')
                {
                    right_answer_array = [];
                    var count_answer_loop = 0;
                  $.each(data.question.answer, async function(key,value)
                  { 
                    count_answer_loop++;
                    answer_count = count_answer_loop;
                    var radio_button_status = '';
                    var correct_icon_class = 'd-none';
                    var incorrect_icon_class = 'd-none';
                    // if(value.id == data.question.correct_answer_id)
                    // {
                    //   right_answer = data.question.correct_answer_option;
                    //   radio_button_status = 'checked';
                    //   correct_icon_class = '';
                    //   incorrect_icon_class = 'd-none';
                    // }
                    // else
                    // {
                    //   correct_icon_class = 'd-none';
                    //   incorrect_icon_class = '';
                    // }

                    if($.isArray(JSON.parse(data.question.correct_answer_id)))
                    {
                        if($.inArray(value.id, JSON.parse(data.question.correct_answer_id)) >= 0)
                        {
                            var index = JSON.parse(data.question.correct_answer_id).indexOf(value.id);
                            // console.log(JSON.parse(data.question.correct_answer_option)[index]);
                            right_answer_array.push(JSON.parse(data.question.correct_answer_option)[index]);
                            // right_answer = data.question.correct_answer_option;
                            radio_button_status = 'checked';
                            correct_icon_class = '';
                            incorrect_icon_class = 'd-none';
                        }
                        else
                        {
                            correct_icon_class = 'd-none';
                            incorrect_icon_class = '';
                        }
                    }
                    else
                    {
                        if(value.id == data.question.correct_answer_id)
                        {
                            right_answer_array.push( data.question.correct_answer_option);
                          // right_answer = data.question.correct_answer_option;
                          radio_button_status = 'checked';
                          correct_icon_class = '';
                          incorrect_icon_class = 'd-none';
                        }
                        else
                        {
                            correct_icon_class = 'd-none';
                            incorrect_icon_class = '';
                        }
                    }
                    var answer_number = key+1;
                  
                    $("#add-answer-div").append('<input type="hidden" name="answers_id_array[]" value='+value.id+'><div class="answer-check answer-check-radio pl-0 custom-control custom-radio" id="dymanic_answer'+answer_number+'"><fieldset class="custom_fielset"><legend class="custom_legend"><input class="custom-control-input" type="checkbox" name="answerRadios"  '+radio_button_status+' id="answerRadios'+answer_number+'" value="'+answer_number+'" required="" data-parsley-errors-container="#radio-button-error" data-parsley-required-message="Please select at least one right answer."><label class="custom-control-label" for="answerRadios'+answer_number+'">Answer '+answer_number+'</label></legend><legend class="custom_legend custom_legend_right"><img loading="lazy" src="{{ asset('assets/dist/img/Union-3.svg') }}" class="incorrect '+incorrect_icon_class+' incorrect-icon" id="incorrect-answer-answerRadios'+answer_number+'"><img loading="lazy" src="{{ asset('assets/dist/img/Checkbox.svg') }}" class="correct '+correct_icon_class+' correct-icon" id="correct-answer-answerRadios'+answer_number+'"></legend><textarea class="custom_textarea" rows="1" placeholder="Type your text here..." name="answers[]" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required" id="ckeditor-answer'+answer_number+'" value="'+value.answer+'">'+value.answer+'</textarea></fieldset></div>');
                    if(count_answer_loop == data.question.answer.length)
                    {
                        $('#add-answer-div').append('<div id="add-more-answer-div"></div><span id="add-more-answer" class="add_another_text">+ Add more</span><span class="remove_another_text" >Remove</span>');
                        if(data.question.answer.length > 1)
                        {
                            $('.remove_another_text').show();
                        }
                        else
                        {
                            $('.remove_another_text').hide();
                        }
                        $('.remove_another_text').attr('id',count_answer_loop);
                    }
                    await ClassicEditor.create( document.querySelector(  '#ckeditor-answer' + answer_number  ), {
                      plugins: [ Link, Bold, Italic ,Subscript,Superscript,Underline,ImageBlock,ImageInsert,Paragraph,SimpleUploadAdapter],
                      // plugins: [ Link, SimpleUploadAdapter, Bold, Italic ,Subscript,Superscript,Underline],
                      removePlugins: ['scayt'],
                      toolbar: {
                          items: [ 'link','imageUpload','-','bold', 'italic', 'underline','|','subscript', 'superscript'],
                          shouldNotGroupWhenFull: true
                      },
                      image: {
                          toolbar: ['imageTextAlternative']
                      },
                      simpleUpload: {
                          uploadUrl: `{{ route('ckeditor.admin.uploadfile').'?_token='.csrf_token() }}`
                      }
                    })
                    .then( editor => {
                      // answerEditor = editor
                      textarea_name_id[(document.querySelector( '#ckeditor-answer'+answer_number+'' )).id] =  editor
                    } )
                    .catch( error => {
                        // console.error( Object.values(error ));
                    } );
                    // CKEDITOR.plugins.addExternal('ckeditor_wiris', 'https://ckeditor.com/docs/ckeditor4/4.16.0/examples/assets/plugins/ckeditor_wiris/', 'plugin.js');
                    // CKEDITOR.replace( 'ckeditor-answer'+answer_number+'',{
                    // // extraPlugins: 'ckeditor_wiris',
                    // filebrowserUploadUrl: "{{route('ckeditor.upload.admin', ['_token' => csrf_token() ])}}",
                    // filebrowserUploadMethod: 'form',
                    // // For now, MathType is incompatible with CKEditor file upload plugins.
                    // // removePlugins: 'uploadimage,uploadwidget,uploadfile,filetools,filebrowser',
                    // removeButtons: 'About,JustifyLeft,JustifyCenter,JustifyRight,JustifyBlock,Styles,Format,Font,FontSize,Cut,Copy,Paste,PasteText,PasteFromWord,-,Print,SpellChecker,Scayt,Undo,Redo,Find,Replace,SelectAll,RemoveFormat,Unlink,Anchor,NumberedList,BulletedList,Outdent,Indent,Blockquote,Maximize,HorizontalRule,SpecialChar,Table,Source,Strike',
                    // height: 80,
                    // contentsCss: "body {font-size: 18px;}",
                    // scayt_autoStartup: true,
                    // scayt_maxSuggestions: 3,

                    // scayt_sLang: 'en_US',
                    // // Update the ACF configuration with MathML syntax.
                    // extraAllowedContent: mathElements.join(' ') + '(*)[*]{*};img[data-mathml,data-custom-editor,role](Wirisformula)'
                    // }  );
                    $('#ckeditor-answer'+answer_number+'').attr('required', '');
                    // var editor = CKEDITOR.instances['ckeditor-answer'+answer_number+''];
                    // answerEditor.setData($.parseHTML(value.answer));

                  });
                }
                else
                {
                    right_answer_array = [];
                }

                 // $('#continue-btn-div').append('<button type="button" class="btn btn_save text-white px-5 green_btn mr-sm-4" id="continue-video-btn">Continue</button>');

                 $('#save-question-btn-div').append('<button type="button" class="btn btn-sm btn-secondary mt-2" id="add-new-question-module-btn">Add New Question Module</button><button class="btn-custom add_continue px-lg-5 px-md-3  py-2 mt-4" id="save-question-btn">Add & Continue</button><div id="radio-button-error"></div>');

                 $("#add-question-div").show();
                 $("#add-answer-div").show();
                 // $("#continue-btn-div").show();
                 $("#save-question-btn-div").show();
            }  
        },
        });
    }
    
  }

  /**
   * New function to render ALL questions at a specific timestamp
   */
  async function renderQuestionsAtTimestamp(questionTime) {
    try {
      // Clear existing modules (only dynamically created ones, not the static container)
      $('.questions_block[id^="module-"]').remove();

      // Destroy all existing CKEditor instances
      for (const [key, editor] of Object.entries(textarea_name_id)) {
        try {
          await editor.destroy();
        } catch(e) { console.warn('Error destroying editor', e); }
      }
      textarea_name_id = {};

      // Fetch all questions for the video
      const response = await $.ajax({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: "GET",
        url:"{{ url('admin/get-added-questions') }}/" + $('#video-id').val(),
        data: {
          content_id: $("#my-content-id").val()
        }
      });

      if(!response.status || !response.questions) {
        Toast.fire({
          icon: 'error',
          title: 'Failed to load questions'
        });
        return;
      }

      // Filter questions for this specific timestamp
      const questionsAtTime = response.questions.filter(q => q.question_timing === questionTime);

      if(questionsAtTime.length === 0) {
        Toast.fire({
          icon: 'info',
          title: 'No questions found at this timestamp'
        });
        return;
      }

      // Pause video
      if(video_current_status == 1) {
        player.pauseVideo();
      }

      // Render each question as a module
      for(const questionData of questionsAtTime) {
        question_module_counter++;
        const moduleId = 'module-' + question_module_counter;

        // Build module HTML
        let moduleHtml = `
          <div class="questions_block mt-3 form-group py-3 border-top" id="${moduleId}" data-timestamp="${questionTime}">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <h6 class="mb-0">Question at ${questionTime}</h6>
              <button type="button" class="btn btn-sm btn-danger remove-question-module" data-module-id="${moduleId}">
                <i class="fa fa-trash"></i> Remove
              </button>
            </div>
            <div class="question-module-content">
              <input type="hidden" name="question_ids[]" value="${questionData.id}" class="question-id-input">
              <input type="hidden" name="question_timings[]" value="${questionTime}">

              <div class="mb-2">
                <label>Question</label>
                <textarea class="form-control mb-2" rows="3" placeholder="Enter your question here......"
                  required data-parsley-trigger="focusout" data-parsley-required-message="Question field is required"
                  id="question-${moduleId}" name="questions[]">${questionData.question}</textarea>
              </div>

              <div class="answer_block pl-4">`;

        // Parse correct answers
        let correctAnswerIds = [];
        try {
          correctAnswerIds = JSON.parse(questionData.correct_answer_id);
        } catch(e) {
          correctAnswerIds = [questionData.correct_answer_id];
        }

        // Add answer fields
        questionData.answer.forEach((ans, idx) => {
          const answerNum = idx + 1;
          const isCorrect = correctAnswerIds.includes(ans.id);
          const checkedAttr = isCorrect ? 'checked' : '';
          const correctClass = isCorrect ? '' : 'd-none';
          const incorrectClass = isCorrect ? 'd-none' : '';

          moduleHtml += `
                <div class="answer-check answer-check-radio pl-0 custom-control custom-radio">
                  <fieldset class="custom_fielset">
                    <legend class="custom_legend">
                      <input class="custom-control-input" type="checkbox" name="answerRadios-${moduleId}[]"
                        id="answerRadios-${moduleId}-${answerNum}" value="${answerNum}" ${checkedAttr}
                        data-parsley-errors-container="#radio-button-error-${moduleId}"
                        data-parsley-required-message="Please select at least one right answer.">
                      <label class="custom-control-label" for="answerRadios-${moduleId}-${answerNum}">Answer ${answerNum}</label>
                    </legend>
                    <legend class="custom_legend custom_legend_right">
                      <img loading="lazy" src="{{ asset('assets/dist/img/Union-3.svg') }}" class="incorrect ${incorrectClass} incorrect-icon" id="incorrect-answer-answerRadios-${moduleId}-${answerNum}">
                      <img loading="lazy" src="{{ asset('assets/dist/img/Checkbox.svg') }}" class="correct ${correctClass} correct-icon" id="correct-answer-answerRadios-${moduleId}-${answerNum}">
                    </legend>
                    <textarea class="custom_textarea" rows="1" placeholder="Type your text here..."
                      name="answers-${moduleId}[]" id="ckeditor-answer-${moduleId}-${answerNum}" required
                      data-parsley-trigger="focusout" data-parsley-required-message="This field is required">${ans.answer}</textarea>
                  </fieldset>
                </div>`;
        });

        const answerCount = questionData.answer.length;
        const removeButtonClass = answerCount > 1 ? '' : 'd-none';

        moduleHtml += `
                <div id="add-more-answer-div-${moduleId}"></div>
                <span class="add_another_text add-more-answer-module" data-module-id="${moduleId}" data-answer-count="${answerCount}">+ Add more</span>
                <span class="remove_another_text remove-answer-module ${removeButtonClass}" data-module-id="${moduleId}" data-answer-id="${answerCount}">Remove</span>
                <div id="radio-button-error-${moduleId}"></div>
              </div>
            </div>
          </div>`;

        // Append module before save button
        $('#save-question-btn-div').before(moduleHtml);

        // Small delay to ensure DOM is ready
        await new Promise(resolve => setTimeout(resolve, 50));

        // Initialize CKEditor for question
        try {
          const questionEditor = await ClassicEditor.create(document.querySelector('#question-' + moduleId), {
            plugins: [ Link, Bold, Italic ,Subscript,Superscript,Underline,ImageBlock,ImageInsert,Paragraph,SimpleUploadAdapter],
            removePlugins: ['scayt'],
            toolbar: {
              items: [ 'link','imageUpload','-','bold', 'italic', 'underline','|','subscript', 'superscript'],
              shouldNotGroupWhenFull: true
            },
            image: { toolbar: ['imageTextAlternative'] },
            simpleUpload: { uploadUrl: `{{ route('ckeditor.admin.uploadfile').'?_token='.csrf_token() }}` }
          });
          textarea_name_id['question-' + moduleId] = questionEditor;
        } catch(e) {
          console.error('CKEditor question init error', e);
        }

        // Initialize CKEditor for all answers
        for (let i = 1; i <= questionData.answer.length; i++) {
          try {
            const answerEditor = await ClassicEditor.create(document.querySelector('#ckeditor-answer-' + moduleId + '-' + i), {
              plugins: [ Link, Bold, Italic ,Subscript,Superscript,Underline,ImageBlock,ImageInsert,Paragraph,SimpleUploadAdapter],
              removePlugins: ['scayt'],
              toolbar: {
                items: [ 'link','imageUpload','-','bold', 'italic', 'underline','|','subscript', 'superscript'],
                shouldNotGroupWhenFull: true
              },
              image: { toolbar: ['imageTextAlternative'] },
              simpleUpload: { uploadUrl: `{{ route('ckeditor.admin.uploadfile').'?_token='.csrf_token() }}` }
            });
            textarea_name_id['ckeditor-answer-' + moduleId + '-' + i] = answerEditor;
          } catch(e) {
            console.error('CKEditor answer init error', e);
          }
        }
      }

      // Update save button div to include "Add New Question Module" button if not already there
      if ($('#add-new-question-module-btn').length === 0) {
        $('#save-question-btn-div').html(
          '<button type="button" class="btn btn-sm btn-secondary mt-2 mr-2" id="add-new-question-module-btn">Add New Question Module</button>' +
          '<button class="btn-custom add_continue px-lg-5 px-md-3 py-2 mt-4" id="save-question-btn">Add & Continue</button>' +
          '<div id="radio-button-error"></div>'
        );
      }

      // Show save button
      $('#save-question-btn-div').show();

      // Scroll to first module
      if($('.questions_block').length > 0) {
        $('html, body').animate({
          scrollTop: $('.questions_block').first().offset().top - 100
        }, 500);
      }

      Toast.fire({
        icon: 'success',
        title: 'Loaded ' + questionsAtTime.length + ' question(s) for editing'
      });

    } catch(error) {
      console.error('Error rendering questions:', error);
      Toast.fire({
        icon: 'error',
        title: 'Error loading questions'
      });
    }
  }

  /**
   * Global function to clear all question modules when video resumes
   * This is called from video-editing.js when play button is clicked
   */
  window.clearQuestionModules = async function() {
    try {
      // Destroy all CKEditor instances to prevent memory leaks
      for (const [key, editor] of Object.entries(textarea_name_id)) {
        try {
          await editor.destroy();
        } catch(e) {
          console.warn('Error destroying editor during clear:', e);
        }
      }

      // Clear the tracking object
      textarea_name_id = {};

      // Remove all dynamic question modules (not the static container)
      $('.questions_block[id^="module-"]').remove();

      // Hide the save button div
      $('#save-question-btn-div').hide();

      // Clear the old form fields as well (for backward compatibility)
      $('#add-question-div').hide();
      $('#add-answer-div').hide();

    } catch(error) {
      console.warn('Error clearing question modules:', error);
    }
  }


  // Add question

  $('#add-question-btn').on('click', async function()
  {
    // Increment counter for unique IDs
    question_module_counter++;
    var moduleId = 'module-' + question_module_counter;

    // Get current video timestamp
    seconds = Number(video_current_time);
    var hour = Math.floor(seconds % (3600*24) / 3600);
    var minute = Math.floor(seconds % 3600 / 60);
    var second = Math.floor(seconds % 60);
    hours_display =   hour   > 0 ? (hour < 10 ? "0" + hour : hour) : "00";
    minutes_display = minute > 0 ? (minute < 10 ? "0" + minute : minute) : "00";
    seconds_display = second > 0 ? (second < 10 ? "0" + second : second) : "00";
    question_time = hours_display+":"+minutes_display+":"+seconds_display;

    if(video_current_status == 1)
    {
      player.pauseVideo();
    }

    // Create new question module HTML
    var newModuleHtml = `
      <div class="questions_block mt-3 form-group py-3 border-top" id="${moduleId}" data-timestamp="${question_time}">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h6 class="mb-0">Question at ${question_time}</h6>
          <button type="button" class="btn btn-sm btn-danger remove-question-module" data-module-id="${moduleId}">
            <i class="fa fa-trash"></i> Remove
          </button>
        </div>
        <div class="question-module-content">
          <input type="hidden" name="question_ids[]" value="" class="question-id-input">
          <input type="hidden" name="question_timings[]" value="${question_time}">

          <div class="mb-2">
            <label>Question</label>
            <textarea class="form-control mb-2" rows="3" placeholder="Enter your question here......"
              required data-parsley-trigger="focusout" data-parsley-required-message="Question field is required"
              id="question-${moduleId}" name="questions[]"></textarea>
          </div>

          <div class="answer_block pl-4">
            <div class="answer-check answer-check-radio pl-0 custom-control custom-radio">
              <fieldset class="custom_fielset">
                <legend class="custom_legend">
                  <input class="custom-control-input" type="checkbox" name="answerRadios-${moduleId}[]"
                    id="answerRadios-${moduleId}-1" value="1" required=""
                    data-parsley-errors-container="#radio-button-error-${moduleId}"
                    data-parsley-required-message="Please select at least one right answer.">
                  <label class="custom-control-label" for="answerRadios-${moduleId}-1">Answer 1</label>
                </legend>
                <legend class="custom_legend custom_legend_right">
                  <img loading="lazy" src="{{ asset('assets/dist/img/Union-3.svg') }}" class="incorrect d-none incorrect-icon" id="incorrect-answer-answerRadios-${moduleId}-1">
                  <img loading="lazy" src="{{ asset('assets/dist/img/Checkbox.svg') }}" class="correct d-none correct-icon" id="correct-answer-answerRadios-${moduleId}-1">
                </legend>
                <textarea class="custom_textarea" rows="1" placeholder="Type your text here..."
                  name="answers-${moduleId}[]" id="ckeditor-answer-${moduleId}-1" required
                  data-parsley-trigger="focusout" data-parsley-required-message="This field is required"></textarea>
              </fieldset>
            </div>

            <div class="answer-check answer-check-radio pl-0 custom-control custom-radio">
              <fieldset class="custom_fielset">
                <legend class="custom_legend">
                  <input class="custom-control-input" type="checkbox" name="answerRadios-${moduleId}[]"
                    id="answerRadios-${moduleId}-2" value="2">
                  <label class="custom-control-label" for="answerRadios-${moduleId}-2">Answer 2</label>
                </legend>
                <legend class="custom_legend custom_legend_right">
                  <img loading="lazy" src="{{ asset('assets/dist/img/Union-3.svg') }}" class="incorrect d-none incorrect-icon" id="incorrect-answer-answerRadios-${moduleId}-2">
                  <img loading="lazy" src="{{ asset('assets/dist/img/Checkbox.svg') }}" class="correct d-none correct-icon" id="correct-answer-answerRadios-${moduleId}-2">
                </legend>
                <textarea class="custom_textarea" rows="1" placeholder="Type your text here..."
                  name="answers-${moduleId}[]" id="ckeditor-answer-${moduleId}-2" required
                  data-parsley-trigger="focusout" data-parsley-required-message="This field is required"></textarea>
              </fieldset>
            </div>

            <div class="answer-check answer-check-radio pl-0 custom-control custom-radio">
              <fieldset class="custom_fielset">
                <legend class="custom_legend">
                  <input class="custom-control-input" type="checkbox" name="answerRadios-${moduleId}[]"
                    id="answerRadios-${moduleId}-3" value="3">
                  <label class="custom-control-label" for="answerRadios-${moduleId}-3">Answer 3</label>
                </legend>
                <legend class="custom_legend custom_legend_right">
                  <img loading="lazy" src="{{ asset('assets/dist/img/Union-3.svg') }}" class="incorrect d-none incorrect-icon" id="incorrect-answer-answerRadios-${moduleId}-3">
                  <img loading="lazy" src="{{ asset('assets/dist/img/Checkbox.svg') }}" class="correct d-none correct-icon" id="correct-answer-answerRadios-${moduleId}-3">
                </legend>
                <textarea class="custom_textarea" rows="1" placeholder="Type your text here..."
                  name="answers-${moduleId}[]" id="ckeditor-answer-${moduleId}-3" required
                  data-parsley-trigger="focusout" data-parsley-required-message="This field is required"></textarea>
              </fieldset>
            </div>

            <div class="answer-check answer-check-radio pl-0 custom-control custom-radio">
              <fieldset class="custom_fielset">
                <legend class="custom_legend">
                  <input class="custom-control-input" type="checkbox" name="answerRadios-${moduleId}[]"
                    id="answerRadios-${moduleId}-4" value="4">
                  <label class="custom-control-label" for="answerRadios-${moduleId}-4">Answer 4</label>
                </legend>
                <legend class="custom_legend custom_legend_right">
                  <img loading="lazy" src="{{ asset('assets/dist/img/Union-3.svg') }}" class="incorrect d-none incorrect-icon" id="incorrect-answer-answerRadios-${moduleId}-4">
                  <img loading="lazy" src="{{ asset('assets/dist/img/Checkbox.svg') }}" class="correct d-none correct-icon" id="correct-answer-answerRadios-${moduleId}-4">
                </legend>
                <textarea class="custom_textarea" rows="1" placeholder="Type your text here..."
                  name="answers-${moduleId}[]" id="ckeditor-answer-${moduleId}-4" required
                  data-parsley-trigger="focusout" data-parsley-required-message="This field is required"></textarea>
              </fieldset>
            </div>

            <div id="add-more-answer-div-${moduleId}"></div>
            <span class="add_another_text add-more-answer-module" data-module-id="${moduleId}" data-answer-count="4">+ Add more</span>
            <span class="remove_another_text remove-answer-module" data-module-id="${moduleId}" data-answer-id="4">Remove</span>

            <div id="radio-button-error-${moduleId}"></div>
          </div>
        </div>
      </div>
    `;

    // Append the new module BEFORE the save button div (so button stays at the end)
    $('#save-question-btn-div').before(newModuleHtml);

    // Small delay to ensure elements are in DOM
    await new Promise(resolve => setTimeout(resolve, 100));

    // Initialize CKEditor for the new question
    try {
      const questionEditor = await ClassicEditor.create(document.querySelector('#question-' + moduleId), {
        plugins: [ Link, Bold, Italic ,Subscript,Superscript,Underline,ImageBlock,ImageInsert,Paragraph,SimpleUploadAdapter],
        removePlugins: ['scayt'],
        toolbar: {
          items: [ 'link','imageUpload','-','bold', 'italic', 'underline','|','subscript', 'superscript'],
          shouldNotGroupWhenFull: true
        },
        image: { toolbar: ['imageTextAlternative'] },
        simpleUpload: { uploadUrl: `{{ route('ckeditor.admin.uploadfile').'?_token='.csrf_token() }}` }
      });
      textarea_name_id['question-' + moduleId] = questionEditor;
    } catch(e) {
      console.error('CKEditor question init error for ' + moduleId, e);
    }

    // Initialize CKEditor for the new answers
    for (var i = 1; i <= 4; i++) {
      try {
        const answerEditor = await ClassicEditor.create(document.querySelector('#ckeditor-answer-' + moduleId + '-' + i), {
          plugins: [ Link, Bold, Italic ,Subscript,Superscript,Underline,ImageBlock,ImageInsert,Paragraph,SimpleUploadAdapter],
          removePlugins: ['scayt'],
          toolbar: {
            items: [ 'link','imageUpload','-','bold', 'italic', 'underline','|','subscript', 'superscript'],
            shouldNotGroupWhenFull: true
          },
          image: { toolbar: ['imageTextAlternative'] },
          simpleUpload: { uploadUrl: `{{ route('ckeditor.admin.uploadfile').'?_token='.csrf_token() }}` }
        });
        textarea_name_id['ckeditor-answer-' + moduleId + '-' + i] = answerEditor;
      } catch(e) {
        console.error('CKEditor answer init error for ' + moduleId + '-' + i, e);
      }
    }

    // Update save button div to include "Add New Question Module" button if not already there
    if ($('#add-new-question-module-btn').length === 0) {
      $('#save-question-btn-div').html(
        '<button type="button" class="btn btn-sm btn-secondary mt-2 mr-2" id="add-new-question-module-btn">Add New Question Module</button>' +
        '<button class="btn-custom add_continue px-lg-5 px-md-3 py-2 mt-4" id="save-question-btn">Add & Continue</button>' +
        '<div id="radio-button-error"></div>'
      );
    }

    // Show the save button
    $('#save-question-btn-div').show();

    // Scroll to the new module
    $('html, body').animate({
      scrollTop: $('#' + moduleId).offset().top - 100
    }, 500);
  });

  $(document).on('click', '#add-new-question-module-btn', async function() {
    // Increment counter for unique IDs
    question_module_counter++;
    var moduleId = 'module-' + question_module_counter;

    // Get current video timestamp
    seconds = Number(video_current_time);
    var hour = Math.floor(seconds % (3600*24) / 3600);
    var minute = Math.floor(seconds % 3600 / 60);
    var second = Math.floor(seconds % 60);
    hours_display =   hour   > 0 ? (hour < 10 ? "0" + hour : hour) : "00";
    minutes_display = minute > 0 ? (minute < 10 ? "0" + minute : minute) : "00";
    seconds_display = second > 0 ? (second < 10 ? "0" + second : second) : "00";
    question_time = hours_display+":"+minutes_display+":"+seconds_display;

    if(video_current_status == 1) {
      player.pauseVideo();
    }

    // Create new question module HTML
    var newModuleHtml = `
      <div class="questions_block mt-3 form-group py-3 border-top" id="${moduleId}" data-timestamp="${question_time}">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h6 class="mb-0">Question at ${question_time}</h6>
          <button type="button" class="btn btn-sm btn-danger remove-question-module" data-module-id="${moduleId}">
            <i class="fa fa-trash"></i> Remove
          </button>
        </div>
        <div class="question-module-content">
          <input type="hidden" name="question_ids[]" value="" class="question-id-input">
          <input type="hidden" name="question_timings[]" value="${question_time}">

          <div class="mb-2">
            <label>Question</label>
            <textarea class="form-control mb-2" rows="3" placeholder="Enter your question here......"
              required data-parsley-trigger="focusout" data-parsley-required-message="Question field is required"
              id="question-${moduleId}" name="questions[]"></textarea>
          </div>

          <div class="answer_block pl-4">
            <div class="answer-check answer-check-radio pl-0 custom-control custom-radio">
              <fieldset class="custom_fielset">
                <legend class="custom_legend">
                  <input class="custom-control-input" type="checkbox" name="answerRadios-${moduleId}[]"
                    id="answerRadios-${moduleId}-1" value="1" required=""
                    data-parsley-errors-container="#radio-button-error-${moduleId}"
                    data-parsley-required-message="Please select at least one right answer.">
                  <label class="custom-control-label" for="answerRadios-${moduleId}-1">Answer 1</label>
                </legend>
                <legend class="custom_legend custom_legend_right">
                  <img loading="lazy" src="{{ asset('assets/dist/img/Union-3.svg') }}" class="incorrect d-none incorrect-icon" id="incorrect-answer-answerRadios-${moduleId}-1">
                  <img loading="lazy" src="{{ asset('assets/dist/img/Checkbox.svg') }}" class="correct d-none correct-icon" id="correct-answer-answerRadios-${moduleId}-1">
                </legend>
                <textarea class="custom_textarea" rows="1" placeholder="Type your text here..."
                  name="answers-${moduleId}[]" id="ckeditor-answer-${moduleId}-1" required
                  data-parsley-trigger="focusout" data-parsley-required-message="This field is required"></textarea>
              </fieldset>
            </div>

            <div class="answer-check answer-check-radio pl-0 custom-control custom-radio">
              <fieldset class="custom_fielset">
                <legend class="custom_legend">
                  <input class="custom-control-input" type="checkbox" name="answerRadios-${moduleId}[]"
                    id="answerRadios-${moduleId}-2" value="2">
                  <label class="custom-control-label" for="answerRadios-${moduleId}-2">Answer 2</label>
                </legend>
                <legend class="custom_legend custom_legend_right">
                  <img loading="lazy" src="{{ asset('assets/dist/img/Union-3.svg') }}" class="incorrect d-none incorrect-icon" id="incorrect-answer-answerRadios-${moduleId}-2">
                  <img loading="lazy" src="{{ asset('assets/dist/img/Checkbox.svg') }}" class="correct d-none correct-icon" id="correct-answer-answerRadios-${moduleId}-2">
                </legend>
                <textarea class="custom_textarea" rows="1" placeholder="Type your text here..."
                  name="answers-${moduleId}[]" id="ckeditor-answer-${moduleId}-2" required
                  data-parsley-trigger="focusout" data-parsley-required-message="This field is required"></textarea>
              </fieldset>
            </div>

            <div class="answer-check answer-check-radio pl-0 custom-control custom-radio">
              <fieldset class="custom_fielset">
                <legend class="custom_legend">
                  <input class="custom-control-input" type="checkbox" name="answerRadios-${moduleId}[]"
                    id="answerRadios-${moduleId}-3" value="3">
                  <label class="custom-control-label" for="answerRadios-${moduleId}-3">Answer 3</label>
                </legend>
                <legend class="custom_legend custom_legend_right">
                  <img loading="lazy" src="{{ asset('assets/dist/img/Union-3.svg') }}" class="incorrect d-none incorrect-icon" id="incorrect-answer-answerRadios-${moduleId}-3">
                  <img loading="lazy" src="{{ asset('assets/dist/img/Checkbox.svg') }}" class="correct d-none correct-icon" id="correct-answer-answerRadios-${moduleId}-3">
                </legend>
                <textarea class="custom_textarea" rows="1" placeholder="Type your text here..."
                  name="answers-${moduleId}[]" id="ckeditor-answer-${moduleId}-3" required
                  data-parsley-trigger="focusout" data-parsley-required-message="This field is required"></textarea>
              </fieldset>
            </div>

            <div class="answer-check answer-check-radio pl-0 custom-control custom-radio">
              <fieldset class="custom_fielset">
                <legend class="custom_legend">
                  <input class="custom-control-input" type="checkbox" name="answerRadios-${moduleId}[]"
                    id="answerRadios-${moduleId}-4" value="4">
                  <label class="custom-control-label" for="answerRadios-${moduleId}-4">Answer 4</label>
                </legend>
                <legend class="custom_legend custom_legend_right">
                  <img loading="lazy" src="{{ asset('assets/dist/img/Union-3.svg') }}" class="incorrect d-none incorrect-icon" id="incorrect-answer-answerRadios-${moduleId}-4">
                  <img loading="lazy" src="{{ asset('assets/dist/img/Checkbox.svg') }}" class="correct d-none correct-icon" id="correct-answer-answerRadios-${moduleId}-4">
                </legend>
                <textarea class="custom_textarea" rows="1" placeholder="Type your text here..."
                  name="answers-${moduleId}[]" id="ckeditor-answer-${moduleId}-4" required
                  data-parsley-trigger="focusout" data-parsley-required-message="This field is required"></textarea>
              </fieldset>
            </div>

            <div id="add-more-answer-div-${moduleId}"></div>
            <span class="add_another_text add-more-answer-module" data-module-id="${moduleId}" data-answer-count="4">+ Add more</span>
            <span class="remove_another_text remove-answer-module" data-module-id="${moduleId}" data-answer-id="4">Remove</span>

            <div id="radio-button-error-${moduleId}"></div>
          </div>
        </div>
      </div>
    `;

    // Append the new module BEFORE the save button div (so button stays at the end)
    $('#save-question-btn-div').before(newModuleHtml);

    // Small delay to ensure elements are in DOM
    await new Promise(resolve => setTimeout(resolve, 100));

    // Initialize CKEditor for the new question
    try {
      const questionEditor = await ClassicEditor.create(document.querySelector('#question-' + moduleId), {
        plugins: [ Link, Bold, Italic ,Subscript,Superscript,Underline,ImageBlock,ImageInsert,Paragraph,SimpleUploadAdapter],
        removePlugins: ['scayt'],
        toolbar: {
          items: [ 'link','imageUpload','-','bold', 'italic', 'underline','|','subscript', 'superscript'],
          shouldNotGroupWhenFull: true
        },
        image: { toolbar: ['imageTextAlternative'] },
        simpleUpload: { uploadUrl: `{{ route('ckeditor.admin.uploadfile').'?_token='.csrf_token() }}` }
      });
      textarea_name_id['question-' + moduleId] = questionEditor;
    } catch(e) {
      console.error('CKEditor question init error for ' + moduleId, e);
    }

    // Initialize CKEditor for the new answers
    for (var i = 1; i <= 4; i++) {
      try {
        const answerEditor = await ClassicEditor.create(document.querySelector('#ckeditor-answer-' + moduleId + '-' + i), {
          plugins: [ Link, Bold, Italic ,Subscript,Superscript,Underline,ImageBlock,ImageInsert,Paragraph,SimpleUploadAdapter],
          removePlugins: ['scayt'],
          toolbar: {
            items: [ 'link','imageUpload','-','bold', 'italic', 'underline','|','subscript', 'superscript'],
            shouldNotGroupWhenFull: true
          },
          image: { toolbar: ['imageTextAlternative'] },
          simpleUpload: { uploadUrl: `{{ route('ckeditor.admin.uploadfile').'?_token='.csrf_token() }}` }
        });
        textarea_name_id['ckeditor-answer-' + moduleId + '-' + i] = answerEditor;
      } catch(e) {
        console.error('CKEditor answer init error for ' + moduleId + '-' + i, e);
      }
    }

    // Show the save button
    $('#save-question-btn-div').show();

    // Scroll to the new module
    $('html, body').animate({
      scrollTop: $('#' + moduleId).offset().top - 100
    }, 500);
  });

  // Handle remove question module
  $(document).on('click', '.remove-question-module', async function() {
    var moduleId = $(this).data('module-id');

    // Destroy CKEditor instances for this module
    if (textarea_name_id['question-' + moduleId]) {
      try {
        await textarea_name_id['question-' + moduleId].destroy();
        delete textarea_name_id['question-' + moduleId];
      } catch(e) { console.warn('Error destroying question editor', e); }
    }

    for (var i = 1; i <= 4; i++) {
      if (textarea_name_id['ckeditor-answer-' + moduleId + '-' + i]) {
        try {
          await textarea_name_id['ckeditor-answer-' + moduleId + '-' + i].destroy();
          delete textarea_name_id['ckeditor-answer-' + moduleId + '-' + i];
        } catch(e) { console.warn('Error destroying answer editor', e); }
      }
    }

    // Remove the module from DOM
    $('#' + moduleId).remove();
  });

  // Handle "Add more" answer button within each module
  $(document).on('click', '.add-more-answer-module', async function() {
    var moduleId = $(this).data('module-id');
    var currentAnswerCount = parseInt($(this).data('answer-count'));
    var newAnswerCount = currentAnswerCount + 1;

    // Update answer count
    $(this).data('answer-count', newAnswerCount);

    // Check if any answers are checked
    var numberOfChecked = $('#' + moduleId + ' input:checkbox:checked').length;
    var correct_show_class = numberOfChecked >= 1 ? 'd-none' : 'd-none';
    var incorrect_show_class = numberOfChecked >= 1 ? '' : 'd-none';

    // Append new answer field
    $('#add-more-answer-div-' + moduleId).append(
      '<div class="answer-check answer-check-radio pl-0 custom-control custom-radio" id="dynamic-answer-' + moduleId + '-' + newAnswerCount + '">' +
        '<fieldset class="custom_fielset">' +
          '<legend class="custom_legend">' +
            '<input class="custom-control-input" type="checkbox" name="answerRadios-' + moduleId + '[]" ' +
              'id="answerRadios-' + moduleId + '-' + newAnswerCount + '" value="' + newAnswerCount + '">' +
            '<label class="custom-control-label" for="answerRadios-' + moduleId + '-' + newAnswerCount + '">Answer ' + newAnswerCount + '</label>' +
          '</legend>' +
          '<legend class="custom_legend custom_legend_right">' +
            '<img loading="lazy" src="{{ asset('assets/dist/img/Union-3.svg') }}" class="incorrect ' + incorrect_show_class + ' incorrect-icon" id="incorrect-answer-answerRadios-' + moduleId + '-' + newAnswerCount + '">' +
            '<img loading="lazy" src="{{ asset('assets/dist/img/Checkbox.svg') }}" class="correct ' + correct_show_class + ' correct-icon" id="correct-answer-answerRadios-' + moduleId + '-' + newAnswerCount + '">' +
          '</legend>' +
          '<textarea class="custom_textarea" rows="1" placeholder="Type your text here..." ' +
            'name="answers-' + moduleId + '[]" required data-parsley-trigger="focusout" ' +
            'data-parsley-required-message="This field is required" ' +
            'id="ckeditor-answer-' + moduleId + '-' + newAnswerCount + '"></textarea>' +
        '</fieldset>' +
      '</div>'
    );

    // Initialize CKEditor for the new answer
    try {
      const answerEditor = await ClassicEditor.create(document.querySelector('#ckeditor-answer-' + moduleId + '-' + newAnswerCount), {
        plugins: [ Link, Bold, Italic ,Subscript,Superscript,Underline,ImageBlock,ImageInsert,Paragraph,SimpleUploadAdapter],
        removePlugins: ['scayt'],
        toolbar: {
          items: [ 'link','imageUpload','-','bold', 'italic', 'underline','|','subscript', 'superscript'],
          shouldNotGroupWhenFull: true
        },
        image: { toolbar: ['imageTextAlternative'] },
        simpleUpload: { uploadUrl: `{{ route('ckeditor.admin.uploadfile').'?_token='.csrf_token() }}` }
      });
      textarea_name_id['ckeditor-answer-' + moduleId + '-' + newAnswerCount] = answerEditor;
    } catch(e) {
      console.error('CKEditor init error for new answer', e);
    }

    // Update remove button
    $('.remove-answer-module[data-module-id="' + moduleId + '"]').data('answer-id', newAnswerCount);
    $('.remove-answer-module[data-module-id="' + moduleId + '"]').removeClass('d-none');
  });

  // Handle "Remove" answer button within each module
  $(document).on('click', '.remove-answer-module', async function() {
    var moduleId = $(this).data('module-id');

    // Get current answer count
    var addMoreBtn = $('.add-more-answer-module[data-module-id="' + moduleId + '"]');
    var currentCount = parseInt(addMoreBtn.data('answer-count'));

    // Can't remove if only 1 answer left
    if (currentCount <= 1) {
      Toast.fire({
        icon: 'warning',
        title: 'Cannot remove the last answer'
      });
      return;
    }

    var answerIdToRemove = currentCount; // Always remove the last answer

    // Destroy CKEditor for this answer
    if (textarea_name_id['ckeditor-answer-' + moduleId + '-' + answerIdToRemove]) {
      try {
        await textarea_name_id['ckeditor-answer-' + moduleId + '-' + answerIdToRemove].destroy();
        delete textarea_name_id['ckeditor-answer-' + moduleId + '-' + answerIdToRemove];
      } catch(e) { console.warn('Error destroying answer editor', e); }
    }

    // Try to remove both possible ID formats (for initial answers and dynamic answers)
    var removed = false;
    if ($('#dynamic-answer-' + moduleId + '-' + answerIdToRemove).length > 0) {
      $('#dynamic-answer-' + moduleId + '-' + answerIdToRemove).remove();
      removed = true;
    }

    // If not found with dynamic- prefix, try finding the parent answer div by textarea ID
    if (!removed) {
      var $textarea = $('#ckeditor-answer-' + moduleId + '-' + answerIdToRemove);
      if ($textarea.length > 0) {
        $textarea.closest('.answer-check').remove();
        removed = true;
      }
    }

    // Update answer count
    addMoreBtn.data('answer-count', currentCount - 1);

    // Update or hide remove button (show when 2+ answers, hide when only 1)
    if (currentCount - 1 > 1) {
      $(this).data('answer-id', currentCount - 1);
      $(this).removeClass('d-none');
    } else {
      $(this).addClass('d-none');
    }
  });


  // $(document).on('click','input[type="radio"]',function()
  // {
  //   var right_answer_id = $(this).attr('id');
  //   console.log(right_answer_id);
  //   right_answer =$(this).val();
  //   $('input[type="radio"]').each( function() 
  //   {
  //     var radio_button_id = $(this).attr("id");
  //     if(right_answer_id == radio_button_id)
  //     {
  //       $('#correct-answer-'+right_answer_id).removeClass('d-none');
  //       $('#incorrect-answer-'+right_answer_id).addClass('d-none');
  //     }
  //     else
  //     {
  //       $('#incorrect-answer-'+radio_button_id).removeClass('d-none');
  //       $('#correct-answer-'+radio_button_id).addClass('d-none');
  //     }
  //   });
  // });

    var right_answer_array = [];
  $(document).on('click','input[type="checkbox"]',function()
  {
    var right_answer_id = $(this).attr('id');
    right_answer =$(this).val();

    if($(this).prop("checked") == true)
    {
        right_answer_array.push($(this).val());
        $('#correct-answer-'+right_answer_id).removeClass('d-none');
        $('#incorrect-answer-'+right_answer_id).addClass('d-none');
    }
    else if($(this).prop("checked") == false)
    {
        right_answer_array.splice($.inArray($(this).val(), right_answer_array), 1); 
        $('#incorrect-answer-'+right_answer_id).removeClass('d-none');
        $('#correct-answer-'+right_answer_id).addClass('d-none');
    }

    $('input[type="checkbox"]').each( function() 
    {
      var radio_button_id = $(this).attr("id");
      if($(this).prop("checked") == false)
      {
        $('#incorrect-answer-'+radio_button_id).removeClass('d-none');
        $('#correct-answer-'+radio_button_id).addClass('d-none');
      }
    });
  });

  $(document).on('click','#save-question-btn', async function()
  {
    // Sync all CKEditor instances with their textareas
    for (const [key, value] of Object.entries(textarea_name_id)) {
      $("#"+key).val(value.getData())
    }

    // Check if there are any question modules
    var questionModules = $('.questions_block');

    if(questionModules.length === 0) {
      Toast.fire({
        icon: 'error',
        title: 'Please add at least one question before saving'
      });
      return;
    }

    // Build questions payload array
    var questions_payload = [];
    var hasValidationError = false;

    for(var i = 0; i < questionModules.length; i++) {
      var $module = $(questionModules[i]);
      var moduleId = $module.attr('id');
      var timestamp = $module.data('timestamp');

      // Get question text from this module
      var questionText = $module.find('textarea[name="questions[]"]').val();

      // Get all answers from this module
      var answers_array = [];
      $module.find('textarea[name^="answers-"]').each(function() {
        answers_array.push($(this).val());
      });

      // Get selected right answers for this module
      var right_answers_array = [];
      $module.find('input[type="checkbox"]:checked').each(function() {
        right_answers_array.push(parseInt($(this).val()));
      });

      // Validate
      if(!questionText || answers_array.length === 0 || right_answers_array.length === 0) {
        Toast.fire({
          icon: 'error',
          title: 'Please fill all fields for question at ' + timestamp
        });
        hasValidationError = true;
        break;
      }

      // Get question ID if updating existing question
      var questionId = $module.find('.question-id-input').val() || '';

      // Add to payload
      questions_payload.push({
        question_id: questionId,
        question: questionText,
        question_timing: timestamp,
        answers: answers_array,
        right_answers: right_answers_array,
        question_type: 'multiple_choice'
      });
    }

    // Stop if validation failed
    if(hasValidationError) {
      return;
    }

    // Save all questions in one request
    try {
      var response = await $.ajax({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: "POST",
        url:"{{ url('admin/add-question') }}",
        data: {
          questions_payload: questions_payload,
          video_id: $('#video-id').val(),
          content_id: $("#my-content-id").val(),
          progress_bar_filled: progress_bar_filled,
          video_duration: video_duration
        },
        dataType:"json"
      });

      if(response.status) {
        Toast.fire({
          icon: 'success',
          title: response.message
        });

        // Clear all modules (only dynamically created ones, not the static container)
        $('.questions_block[id^="module-"]').remove();

        // Refresh questions from server
        renderAddedQuestions($('#video-id').val());

        // Resume video playback after saving questions
        if(typeof player !== 'undefined' && player.playVideo) {
          player.playVideo();
        }
      } else {
        Toast.fire({
          icon: 'error',
          title: response.message || 'Error saving questions'
        });
      }
    } catch(error) {
      console.error('Error saving questions:', error);
      Toast.fire({
        icon: 'error',
        title: 'Error saving questions. Please try again.'
      });
    }
  });

    // Click on marker-questions header to edit all questions at that timestamp
    $(document).on('click','.marker-questions h4',function(){
      count = 0;
      var $markerGroup = $(this).parent();
      var questionTime = $markerGroup.data('marker-time');
      renderQuestionsAtTimestamp(questionTime);
      count++;
    });

    // Keep old behavior for individual question clicks (for backward compatibility)
    $(document).on('click','.question_heading',function(e){
      e.stopPropagation(); // Prevent parent handler from firing
      count = 0;
      var $markerGroup = $(this).closest('.marker-questions');
      var questionTime = $markerGroup.data('marker-time');
      renderQuestionsAtTimestamp(questionTime);
      count++;
    });

    function deleteQuestion(video_id,type)
    {
      if(type == 'reset')
      {
        var text = "Are you sure? If you reset the video, all questions done will be deleted and you will have to start from scratch again.";
        var confirm_button_text = 'Yes, reset it!'
      }
      else if(type == 'delete')
      {
        var text = "You won't be able to revert this!";
        var confirm_button_text = 'Yes, delete it!'
      }
      else if(type == 'undo')
      {
        var text = "You won't be able to revert this!";
        var confirm_button_text = 'Yes, undo it!'
      }
      Swal.fire({
      title: 'Are you sure?',
      text: text,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: confirm_button_text
      }).then((result) => {
      if (result.isConfirmed) 
      {
      return $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type: "POST",
      url:"{{ url('admin/delete-question') }}",
      data:
      {
        question_id :    type === 'undo' ? $("#undo").val() : $("#current-question-id").val(),
        video_id    :    $('#video-id').val(),
        content_id    :    $('#my-content-id').val(),
        type        :    type,
        current_question_id :  $("#current-question-id").val(),
      },
      success:function(data)
      {
        $("#current-question-id").val('');
        $("input[name='answers_id_array[]']").val('');
        $('#add-question-div').hide();
        $('#add-answer-div').hide();
        // $('#continue-btn-div').hide();
        $('#save-question-btn-div').hide();
        $('#question-number-span').text('');
        $('#question').val('');
        $('#add-answer-div textarea').val('');
        $('input[name="answerRadios"]').prop('checked', false);
        $('.answer-check img').addClass('d-none');
        if(data.status == true)
        {
          if(type == 'reset')
          {
            var success_message = 'Reset';
          }
          else if(type == 'delete')
          {
            var success_message = 'Deleted';
          }
          else if(type == 'undo')
          {
            var success_message = 'Undo';
          }

          Swal.fire(
          success_message,
          data.message,
          'success'
          ).then(() => {
            // Reload sidebar after user closes success message
            renderAddedQuestions(video_id);
          });
        } else {
          // Show error if delete failed
          Swal.fire(
            'Error',
            data.message || 'Failed to delete question',
            'error'
          );
        }
      },
      error: function(xhr, status, error) {
        Swal.fire(
          'Error',
          'An error occurred while deleting the question',
          'error'
        );
      }
      });
      }
      })
    }

    $(document).on('click','#undo',function(e)
    {
      e.preventDefault();
      $('#question-id').val('');
      deleteQuestion(video_id,'undo');
      return false;
    });

    $(document).on('click','#reset',function(e)
    {
      e.preventDefault();
      $('#question-id').val('');
      deleteQuestion(video_id,'reset');
      return false;
    });


    $(document).on('click','.delete-question',function(e)
    {
      e.preventDefault();
      e.stopPropagation();
      $('#question-id').val('');
      $('#current-question-id').val($(this).attr('data-id'));
      deleteQuestion(video_id,'delete');
      return false;
    });

    $(document).on('click','#add-cut',function()
    {
        var video_start_time = $('#video-start-time').val().split(':');
        var video_end_time = $('#video-end-time').val().split(':');

        if(video_start_time.length > 2)
        {
            var start_time_seconds = (+video_start_time[0]) * 60 * 60 + (+video_start_time[1]) * 60 + (+video_start_time[2]);
        }
        else
        {
            var start_time_seconds = (+video_start_time[0]) * 60 + (+video_start_time[1]);
        }

      if(video_end_time.length > 2)
      {
        var end_time_seconds = (+video_end_time[0]) * 60 * 60 + (+video_end_time[1]) * 60 + (+video_end_time[2]);
      }
      else
      {
        var end_time_seconds = (+video_end_time[0]) * 60 + (+video_end_time[1]);
      }

      Swal.fire({
      title: 'Are you sure?',
      text: "if you cut the video, then questions will be delete related this video and you will add questions again. ",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, cut!',
      customClass: 
      {
       confirmButton: 'confirm_button',
      }
    }).then((result) => {
    if (result.isConfirmed) 
    {
      return $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type: "POST",
      url:"{{ url('admin/add-question-cut') }}",
      data:
      {
        video_id : $('#video-id').val(),
        content_id : $('#my-content-id').val(),
        video_start_time : start_time_seconds,
        video_end_time : end_time_seconds,
        
      },
      dataType:"json",
      success:function(data)
      {
          if(data.status == true)
          {
            Swal.fire({
            title: 'Awsm!',
            text: data.message,
            icon: 'success',
            }).then((result) => 
            {
              // Reload the Page
              // location.reload();
              window.location.replace(base_path+"admin/video/"+data.my_content.video_id+'/add-question/'+data.my_content.content_id+"?folder_id="+$('#folder-id').val());
            });
          }  
      },
      });
    } 
    })
    });

    $('#save-final-video').on('click',function()
    {
        
        window.location.replace(base_path+"admin/curriculum/"+$('#folder-id').val());
    });

  // Improved add-more-answer handler: clone a hidden template, assign unique IDs and init editor
  // add a hidden template at the top of the answer container
  if ($('#answer-template').length === 0) {
    $('#add-more-answer-div').before('<div id="answer-template" class="d-none"><div class="answer-check answer-check-radio pl-0 custom-control custom-radio" id="dymanic_answer__INDEX__"><fieldset class="custom_fielset"><legend class="custom_legend"><input class="custom-control-input" type="checkbox" name="answerRadios" id="answerRadios__INDEX__" value="__INDEX__"><label class="custom-control-label" for="answerRadios__INDEX__">Answer __INDEX__</label></legend><legend class="custom_legend custom_legend_right"><img loading="lazy" src="{{ asset('assets/dist/img/Union-3.svg') }}" class="incorrect d-none incorrect-icon" id="incorrect-answer-answerRadios__INDEX__"><img loading="lazy" src="{{ asset('assets/dist/img/Checkbox.svg') }}" class="correct d-none correct-icon" id="correct-answer-answerRadios__INDEX__"></legend><textarea class="custom_textarea" rows="1" placeholder="Type your text here..." name="answers[]" required data-parsley-trigger="focusout" data-parsley-required-message="This field is required" id="ckeditor-answer__INDEX__"></textarea></fieldset></div></div>');
  }

  $(document).on('click',"#add-more-answer", async function() {
    answer_count = typeof answer_count === 'undefined' ? 4 : answer_count + 1;
    var tpl = $('#answer-template').html();
    tpl = tpl.replace(/__INDEX__/g, answer_count);
    $('#add-more-answer-div').append(tpl);

    // Initialize CKEditor for the new textarea
    try {
      var selector = '#ckeditor-answer' + answer_count;
      var el = document.querySelector(selector);
      if (el) {
        await ClassicEditor.create(el, {
          plugins: [ Link, Bold, Italic ,Subscript,Superscript,Underline,ImageBlock,ImageInsert,Paragraph,SimpleUploadAdapter],
          removePlugins: ['scayt'],
          toolbar: { items: [ 'link','imageUpload','-','bold', 'italic', 'underline','|','subscript', 'superscript'], shouldNotGroupWhenFull: true },
          image: { toolbar: ['imageTextAlternative'] },
          simpleUpload: { uploadUrl: `{{ route('ckeditor.admin.uploadfile').'?_token='.csrf_token() }}` }
        }).then(editor => {
          textarea_name_id[el.id] = editor;
        }).catch(err => {
          console.error('CKEditor init error', err);
        });
      }
    } catch (e) {
      console.error('error creating editor', e);
    }

    // update UI
    $('#ckeditor-answer'+answer_count).attr('required', '');
    $('.remove_another_text').attr('id',answer_count);
    $('.remove_another_text').show();
  });

    $(document).on('click','.remove_another_text',function()
    {
        var dymanic_answer_id = $(this).attr('id');
    // destroy CKEditor instance if exists
    var editorId = 'ckeditor-answer' + dymanic_answer_id;
    if (textarea_name_id && textarea_name_id[editorId]) {
      try {
        textarea_name_id[editorId].destroy().then(function() {
          // removed
        }).catch(function(e){ console.warn('editor destroy err', e); });
      } catch(e) {
        console.warn('destroy editor exception', e);
      }
      delete textarea_name_id[editorId];
    }
    $('#dymanic_answer'+dymanic_answer_id).remove();
        if($.inArray(dymanic_answer_id, right_answer_array) !== -1)
        {
          right_answer_array.splice($.inArray(dymanic_answer_id, right_answer_array), 1); 
        }
        
        answer_count--;
        if(answer_count > 1)
        {
            $('.remove_another_text').attr('id',answer_count);
        }
        else
        {
            answer_count = answer_count;
            $('.remove_another_text').hide();
        }
    });



    async function renderAnswerView()
    {
        right_answer_array = [];
        answer_count  = 4;
        for (var i = 1; i <= 4; i++) 
        {
            $("#add-answer-div").append('<div class="answer-check answer-check-radio pl-0 custom-control custom-radio" id="dymanic_answer'+i+'"><fieldset class="custom_fielset"><legend class="custom_legend"><input class="custom-control-input" type="checkbox" name="answerRadios" id="answerRadios'+i+'" value="'+i+'" required="" data-parsley-errors-container="#radio-button-error" data-parsley-required-message="Please select at least one right answer."><label class="custom-control-label" for="answerRadios'+i+'"> Answer '+i+'</label></legend><legend class="custom_legend custom_legend_right"><img loading="lazy" src="{{ asset('assets/dist/img/Union-3.svg') }}" class="incorrect d-none incorrect-icon" id="incorrect-answer-answerRadios'+i+'"><img loading="lazy" src="{{ asset('assets/dist/img/Checkbox.svg') }}" class="correct d-none correct-icon" id="correct-answer-answerRadios'+i+'"></legend><textarea class="custom_textarea" rows="1" placeholder="Type your text here..." name="answers[]" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required" id="ckeditor-answer'+i+'"></textarea></fieldset></div>');
            await ClassicEditor.create( document.querySelector( '#ckeditor-answer'+i ), {
              plugins: [ Link, Bold, Italic ,Subscript,Superscript,Underline,ImageBlock,ImageInsert,Paragraph,SimpleUploadAdapter],
              // plugins: [ Link, SimpleUploadAdapter, Bold, Italic ,Subscript,Superscript,Underline],
              removePlugins: ['scayt'],
              toolbar: {
                  items: [ 'link','imageUpload','-','bold', 'italic', 'underline','|','subscript', 'superscript'],
                  shouldNotGroupWhenFull: true
              },
              image: {
                  toolbar: ['imageTextAlternative']
              },
              simpleUpload: {
                  uploadUrl: `{{ route('ckeditor.admin.uploadfile').'?_token='.csrf_token() }}`
              }
            })
            .then( editor => {
              // answerEditor = editor
              textarea_name_id[(document.querySelector( '#ckeditor-answer'+i )).id] =  editor
            } )
            .catch( error => {
                // console.error( Object.values(error ));
            } );
            // CKEDITOR.plugins.addExternal('ckeditor_wiris', 'https://ckeditor.com/docs/ckeditor4/4.16.0/examples/assets/plugins/ckeditor_wiris/', 'plugin.js');
            // CKEDITOR.replace( 'ckeditor-answer'+i+'',{
            // // extraPlugins: 'ckeditor_wiris',
            // filebrowserUploadUrl: "{{route('ckeditor.upload.admin', ['_token' => csrf_token() ])}}",
            // filebrowserUploadMethod: 'form',
            // // For now, MathType is incompatible with CKEditor file upload plugins.
            // // removePlugins: 'uploadimage,uploadwidget,uploadfile,filetools,filebrowser',
            // removeButtons: 'About,JustifyLeft,JustifyCenter,JustifyRight,JustifyBlock,Styles,Format,Font,FontSize,Cut,Copy,Paste,PasteText,PasteFromWord,-,Print,SpellChecker,Scayt,Undo,Redo,Find,Replace,SelectAll,RemoveFormat,Unlink,Anchor,NumberedList,BulletedList,Outdent,Indent,Blockquote,Maximize,HorizontalRule,SpecialChar,Table,Source,Strike',
            // height: 80,
            // contentsCss: "body {font-size: 18px;}",
            // scayt_autoStartup: true,
            // scayt_maxSuggestions: 3,
            // scayt_sLang: 'en_US',
            // // Update the ACF configuration with MathML syntax.
            // extraAllowedContent: mathElements.join(' ') + '(*)[*]{*};img[data-mathml,data-custom-editor,role](Wirisformula)'
            // }  );
            $('#ckeditor-answer'+i+'').attr('required', '');

            if(i == 4)
            {
                $('#add-answer-div').append('<div id="add-more-answer-div"></div><span id="add-more-answer" class="add_another_text">+ Add more</span><span class="remove_another_text" >Remove</span>');
                $('.remove_another_text').attr('id',i);
            }
        }
        $('#add-answer-div').show();
    }

    $(document).on('click','#question-type',function()
    {
        if($(this).prop("checked") == true)
        {
            $("#add-answer-div").empty();
            right_answer_array = [];
            right_answer = '';
        }
        else if($(this).prop("checked") == false)
        {
            renderAnswerView();
        }
    });



    // CKEDITOR.on('instanceReady', function () 
    // {
    //     $.each(CKEDITOR.instances, function (instance) {
    //         CKEDITOR.instances[instance].on("change", function (e) {
    //             // console.log(CKEDITOR.instances[instance]['name']);
    //             for (instance in CKEDITOR.instances) {
    //                 CKEDITOR.instances[instance].updateElement();
                    
    //                 if($('#'+CKEDITOR.instances[instance]['name']).length )
    //                 {               
    //                     $('#'+CKEDITOR.instances[instance]['name']).parsley().validate();
    //                 }
                    
    //             }
    //         });
    //     });
    // });

    $(window).on("load", function() 
      {
        if(player == undefined)
        {
          console.log('player undefined 1');
          onYouTubeIframeAPIReady();
        }
    });

</script>
@endpush