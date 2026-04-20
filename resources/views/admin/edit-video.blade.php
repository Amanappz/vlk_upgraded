@extends('layouts.admin.master')
@section('content')

@php
$video_duration = convertCurriculumYoutubeVideoDuration($video_detail->items[0]->contentDetails->duration, $video_detail->items[0]->id,$content_id,Auth::User()->id);
@endphp
<input type="hidden" name="" id="video-id" value="{{ $video_detail->items[0]->id }}">
<input type="hidden" name="" id="video_start_time" value="{{ isset($my_content->video_start_time) ? $my_content->video_start_time : ''  }}">
<input type="hidden" name="" id="video_end_time" value="{{ isset($my_content->video_end_time) ? $my_content->video_end_time : ''  }}">
<input type="hidden" name="" id="my-content-id" value="{{ $content_id }}">
<input type="hidden" name="" id="folder-id" value="{{ app('request')->input('folder_id') }}">
	<section class="pb-5 pt-3 py-sm-5 mt-md-3 mt-lg-4">
        <div class="container">
            
            <div class="row mt-3 pb-5">
                <div class="col-md-7 col-12 mb-3 mb-md-0">
                    <span class="dark_text_1 pr-4 border_right_1">Edit Video</span>
                    <span class="green_text_1 ml-3">Add Cut</span>
                </div>
                <div class="col-12 col-md-5 d-flex justify-content-md-end mt-2 mt-md-0">

                    <a href="{{asset('admin/curriculum')}}/{{app('request')->input('folder_id')}}">
                        <button type="button" class="btn btn_save text-white px-2 green_btn" id="" style="font-size:16px"><i  class="fa">&#xf100;</i> Previous</button>
                    </a>

                    <button type="button" class="btn btn_save text-white px-5 green_btn ml-3" id="add-cut-btn">Save</button>
                </div>
                <!-- <div class="col-md-2 col-sm-4 text-right mt-2 mt-sm-0">
                </div> -->
            </div>

            <div class="video_container_wrapper">
                <div class="row">
                    <div class="col-md-12 col-lg-12 py-3">
                        <div class="video_wrapper mt-2">
                            <div class="player">
                        
                               <div id="video-placeholder" class="player__video viewer" id="vid1">
                                
                                </div>
                                
                                <div class="player__controls row align-items-center py-3 mx-0">

                                    <div class="col-lg-10 col-md-10 col-sm-9 col-8">
                                       <input type="range" id="progress-bar" value="0" min="0" max="" class="progress ">
                                      <div class="pseudoTimeUpdates position-relative w-100" id="markers">

                                      </div>
                                    </div>



                                    <div class="col-lg-2 col-md-2 col-sm-3 col-4">
                                        <!-- <span id="timeLapse"></span> -->
                                        <span id="current-time"></span>
                                        <span id="duration"></span>
                                    </div><br><br><br>

                                    <!-- The IONrangeSlider container -->
                                    <div id="range" class=" col-lg-10 col-md-10 col-sm-9 col-8 mt-2"></div>

                                    <div class="col-12 py-4">
                                        <h3>{{\Illuminate\Support\Str::limit($video_detail->items[0]->snippet->title,$limit = 30, $end = ' ...')}}</h3>
                                    </div>

                                    <div class="col-lg-3 col-md-3 col-sm-4 col-7  mb-3 align-items-center d-flex">
                                        <button class="player__button toggle btn" id="play">
                                            <img loading="lazy" src="{{ asset('assets/dist/img/Buttons-vid-Play.svg') }}">
                                        </button>
                                        <button class="player__button toggle btn" id="pause" style="display:none">
                                            <img loading="lazy" src="{{ asset('assets/dist/img/Buttons-Pause.svg') }}" >
                                        </button>
                                        <span id="" class="vd_duration">{{$video_duration}}</span>

                                    </div>

                                    <!-- <div class="col-lg-3 col-md-3 col-sm-4 col-6">
                                        <button type="button" class="btn btn_add_undo_reset px-3 px-sm-5 py-2" id="cut-button">
                                            Add Cut
                                        </button>
                                    </div>

                                    <div class="col-lg-3 col-md-3 col-sm-4 col-6">
                                        <button type="button" class="btn btn_add_undo_reset px-3 px-sm-5 py-2">
                                            Undo
                                        </button>
                                    </div>
 -->
                                    <div class="col-xl-2 col-md-3 col-sm-4 col-5 ml-sm-auto ml-md-0 mb-3">
                                        <button type="button" class="btn btn_add_undo_reset px-3 px-sm-5 py-2 btn-block mt-0" id="reset-btn">
                                            Reset
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script src="{{ asset('assets/dist/js/admin/video-edit.js') }}"></script> 
<script src="https://cdnjs.cloudflare.com/ajax/libs/noUiSlider/14.6.3/nouislider.js" integrity="sha512-yXELjsAYxGohZYJmy7nd/cYafOZDUR61poJmF1BNpl6B2em0rVCLDMd/2hwtYAEeXE13MaiNc598Zl8kEj3lPQ==" crossorigin="anonymous"></script>
<script type="text/javascript">

  $.ajax({
  headers: {
  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  },
  url: base_path+'admin/get-added-questions/'+video_id,
  type: "GET",
  data:
  {
    content_id : $('#my-content-id').val()
  },
  success:function(data)
  {
      $("#markers").empty();
      if(data.status == true)
      {
        $.each(data.questions,function(key,value)
        {
            var question_number = key+1;
            // $('.timedQuestion').popover('hide');
            var after_spilit = value['question_timing'].split(':');
            var show_question_time =  after_spilit[1]+':'+after_spilit[2]// split it at the colons
            var after_divide_duration = value['video_duration']/45;
            var seconds = (+after_spilit[0]) * 60 * 60 + (+after_spilit[1]) * 60 + (+after_spilit[2]);


            $('#markers').append('<a class="timedQuestion_admin_markers question_marker" data-id='+value['id']+' data-question-number='+question_number+' data-container="body" data-toggle="popover" data-placement="bottom" style="left: '+(seconds/after_divide_duration)+'%"><div class="popup_markers arrow-top"><div class="popup_markers-wrapper"> '+show_question_time+'</div></div></a>');
            // $('.timedQuestion').popover('show');
        });
      }  
  },
  });
$('#add-cut-btn').on('click',function()
{
  var start_time_after_spilit = $('#current-time').text().split(':'); 
  var end_time_after_spilit = $('#duration').text().split(':'); 
  if(start_time_after_spilit.length > 2)
  {
    var start_time_seconds = (+start_time_after_spilit[0]) * 60 * 60 + (+start_time_after_spilit[1]) * 60 + (+start_time_after_spilit[2]);
  }
  else
  {
    var start_time_seconds = (+start_time_after_spilit[0]) * 60 + (+start_time_after_spilit[1]);
  }
  if(end_time_after_spilit.length > 2)
  {
    var end_time_seconds = (+end_time_after_spilit[0]) * 60 * 60 + (+end_time_after_spilit[1]) * 60 + (+end_time_after_spilit[2]);
  }
  else
  {
    var end_time_seconds = (+end_time_after_spilit[0]) * 60 + (+end_time_after_spilit[1]);
  }
  
  Swal.fire({
  title: 'Are you sure?',
  text: "If you add a cut in this video, then questions will be deleted related to this video and you will have to add questions again.",
  icon: 'warning',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Yes, add cut!',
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
  url:"{{ url('admin/add-cut') }}",
  data:
  {
    video_start_time :    start_time_seconds,
    video_end_time   :    end_time_seconds,
    video_id         :    $('#video-id').val(),
    content_id         :  $('#my-content-id').val(),
  },
  success:function(data)
  {
    if(data.status == true)
    {
      Swal.fire(
      'Cut added successfully!',
      data.message,
      'success'
      )
      window.location.replace(base_path+"admin/video/"+data.my_content.video_id+'/edit/'+data.my_content.content_id+"?folder_id="+$('#folder-id').val());
    }  
  },
  });
  }
  })
});


$('#reset-btn').on('click',function()
{
  Swal.fire({
  title: 'Are you sure?',
  text: "if you reset the video, then questions will be delete related this video and you will add questions again. ",
  icon: 'warning',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Yes, reset!',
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
      url:"{{ url('admin/reset-cut') }}",
      data:
      {
        video_start_time :    0,
        video_end_time   :    video_duration,
        video_id         :    $('#video-id').val(),
        content_id         :  $('#my-content-id').val(),
      },
      success:function(data)
      {
        if(data.status == true)
        {

            no_slider.set([0,video_duration]);
    
          Swal.fire(
          'Cut reset successfully!',
          data.message,
          'success'
          )
          window.location.replace(base_path+"admin/video/"+data.my_content.video_id+'/edit/'+data.my_content.content_id+"?folder_id="+$('#folder-id').val());
        }  
      },
      });
  }
  })
});

</script>
@endpush