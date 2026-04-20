@extends('layouts.admin.master')
@section('content')
<!-- Content Header (Page header) -->
  <input type="hidden" name="" id="current-folder-id" value="{{$folder_id}}">
  <input type="hidden" name="" id="current-content-id" value="">
  <input type="hidden" name="" id="edit-folder-id" value="">
  <input type="hidden" name="" id="edit-file-id" value="">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-4 col-md-3 mb-2">
            <button type="button" class="btn btn-primary btn-block" data-toggle="modal" data-target="#create-folder-modal"><i class="fa fa-plus"></i>&nbsp;&nbsp;Create Folder
           
          </div>
          <div class="col-sm-4 col-md-3 pl-md-0 mb-2">
             <button type="button" class="btn btn-info btn-block" data-toggle="modal" data-target="#add-video-modal"><i class="fa fa-plus"></i>&nbsp;&nbsp;Add Video
          </div>
          <div class="col-sm-3 col-md-2 pl-md-0 pr-md-3 mb-2">
            <div class="custom-file-input-one">
              <input type="file"  value="" id="file">
          </div>
          </div>
          <div class="col-md-4 px-md-0 mb-2 px-xl-2">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{url('admin/curriculums')}}">Curriculums</a>
                @foreach(array_reverse($parent_folders) as $key => $parent_folder)
                 @if($parent_folder->folder_type == 'new' && $parent_folder->state_id != null && Auth::User()->district == $parent_folder->state_id)
                  <li class="breadcrumb-item"><a href="{{ url('admin/curriculum')}}/{{$parent_folder->id}}" data-toggle="tooltip" data-placement="top" title="{{$parent_folder->folder_name}}">{{\Illuminate\Support\Str::limit($parent_folder->folder_name,20,$end='....')}}</a></li>
                  @elseif(($parent_folder->folder_type == 'new' || $parent_folder->folder_type == 'old') && $parent_folder->state_id == null)

                    @if($parent_folder->stateFolder != null)

                      <li class="breadcrumb-item"><a href="{{ url('admin/curriculum')}}/{{$parent_folder->id}}" data-toggle="tooltip" data-placement="top" title="{{$parent_folder->stateFolder['folder_name']}}">{{\Illuminate\Support\Str::limit($parent_folder->stateFolder['folder_name'],20,$end='....')}}</a></li>
                    @else
                      <li class="breadcrumb-item"><a href="{{ url('admin/curriculum')}}/{{$parent_folder->id}}" data-toggle="tooltip" data-placement="top" title="{{$parent_folder->folder_name}}">{{\Illuminate\Support\Str::limit($parent_folder->folder_name,20,$end='....')}}</a></li>
                    @endif

                  @endif
                @endforeach
            </ol>
          </div>
        </div>
      </div>
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid pb-5">
        <!-- Info boxes -->
        <div class="row" id="sortable-1">
          @foreach($folders as $folder)
          @if($folder['folder_type'] == 'new' && $folder['state_id'] != null && Auth::User()->district == $folder['state_id'])
          <div class="col-12 col-sm-6 col-md-3" id="{{$folder['id']}}">
              <div class="info-box">
                  <span class="info-box-icon bg-danger elevation-1"><i class="far fa-folder"></i></span>

                  <div class="d-flex justify-content-between pl-2 align-items-center" style="flex: 1" >

                    <a href="{{url('admin/curriculum')}}/{{$folder['id']}}" class="curriculums_folder" data-toggle="tooltip" data-placement="top" title="{{$folder['folder_name']}}">
                            <span class="">{{\Illuminate\Support\Str::limit($folder['folder_name'],50,$end='....')}}</span>
                    </a>
                    
                    <span class="">
                      <i class="fa fa-edit edit_folder_name" data-id="{{$folder['id']}}" data-folder-name="{{$folder['folder_name']}}" style="cursor: pointer;" data-toggle="modal" data-target="#edit-folder-name-modal"></i>
                      <i class="fa fa-trash delete_content_folder" data-id="{{$folder['id']}}" style="cursor: pointer;"></i>
                    </span>
                  </div>
                </div>
          </div>
          @elseif(($folder['folder_type'] == 'new' || $folder['folder_type'] == 'old') && $folder['state_id'] == null)
          <div class="col-12 col-sm-6 col-md-3" id="{{$folder['id']}}">
              <div class="info-box">
                  <span class="info-box-icon bg-danger elevation-1"><i class="far fa-folder"></i></span>

                  <div class="d-flex justify-content-between pl-2 align-items-center" style="flex: 1" >
                   @if($folder['state_folder'] != null)
                    <a href="{{url('admin/curriculum')}}/{{$folder['id']}}" class="curriculums_folder" data-toggle="tooltip" data-placement="top" title="{{$folder['state_folder']['folder_name']}}">
                            <span class="">{{\Illuminate\Support\Str::limit($folder['state_folder']['folder_name'],50,$end='....')}}</span>
                    </a>
                    <span class="">
                      <i class="fa fa-edit edit_folder_name" data-id="{{$folder['id']}}" data-folder-name="{{$folder['state_folder']['folder_name']}}" style="cursor: pointer;" data-toggle="modal" data-target="#edit-folder-name-modal"></i>
                      <i class="fa fa-trash delete_content_folder" data-id="{{$folder['id']}}" style="cursor: pointer;"></i>
                    </span>
                    @else
                    <a href="{{url('admin/curriculum')}}/{{$folder['id']}}" class="curriculums_folder" data-toggle="tooltip" data-placement="top" title="{{$folder['folder_name']}}">
                            <span class="">{{\Illuminate\Support\Str::limit($folder['folder_name'],50,$end='....')}}</span>
                    </a>
                     <span class="">
                      <i class="fa fa-edit edit_folder_name" data-id="{{$folder['id']}}" data-folder-name="{{$folder['folder_name']}}" style="cursor: pointer;" data-toggle="modal" data-target="#edit-folder-name-modal"></i>
                      <i class="fa fa-trash delete_content_folder" data-id="{{$folder['id']}}" style="cursor: pointer;"></i>
                    </span>
                    @endif
                  </div>
                </div>
          </div>
          @endif
          @endforeach 
        </div>
        <br>
        @if($content_files)
        <h2 class="trend_heading video_heading" >Files</h2>
        <div class="row mx-xl-5" id="files_list">
          @foreach($content_files as $key => $content_file)
          @php 
          $file_extension = substr($content_file['file'], strpos($content_file['file'], "."));
          if($file_extension == '.pdf')
          {
            $url = asset('assets/dist/img/admin').'/pdf-file-icon.svg'; 
          }
          elseif($file_extension == '.png' || $file_extension == '.PNG')
          {
            $url = asset('admin/files').'/'.$content_file['file'];
          }
          elseif($file_extension == '.txt')
          {
            $url = asset('assets/dist/img/admin').'/txt-file-icon.png';
          }
          elseif($file_extension == '.jpeg' || $file_extension == '.jpg')
          {
            $url = asset('admin/files').'/'.$content_file['file'];
          }
          elseif($file_extension == '.docx' || $file_extension == '.doc')
          {
            $url = asset('assets/dist/img/admin').'/docx-file-icon.png';
          }
          elseif($file_extension == '.ppt' || $file_extension == '.pptx')
          {
            $url = asset('assets/dist/img/admin').'/ppt-file-icon.png';
          }
          elseif($file_extension == '.xls' || $file_extension == '.xlsx' || $file_extension == '.XLSX' || $file_extension == '.XLS')
          {
            $url = asset('assets/dist/img/admin').'/xls-file-icon.png';
          }

          $file_name = $content_file['file'];

          if($content_file['file_name'])
          {
            $file_name = $content_file['file_name'];
          }
          
          @endphp
          @if($content_file['file_type'] == 'new' && $content_file['state_id'] != null && Auth::User()->district == $content_file['state_id'])
          <div class="col-md-4 col-sm-6 mt-5" id="{{$content_file['id']}}">
              <div class="info-box">
                <span class="info-box-icon  elevation-1"><img loading="lazy" src="{{$url}}"></span>
                  <div class="d-flex justify-content-between pl-2 align-items-center" style="flex: 1">
                    @if($content_file['link'])
                    <a href="{{$content_file['link']}}" target="_blank"><span class="doc-file-name">{{$file_name}}</span></a>
                    @else
                    <span class="doc-file-name">{{$file_name}}</span>
                    @endif
                    
                    <span class="">
                      <input type="checkbox" name="" class="move-to-folder-checkbox" data-file-id="{{$content_file['id']}}">
                      <a href="{{asset('admin/files')}}/{{$content_file['file']}}" target="_blank">
                           <i class="fa fa-eye"  style="cursor: pointer; color: black;" ></i>
                        </a>
    
                      <i class="fa fa-edit edit-file-name-modal" data-id="{{$content_file['id']}}" data-file-name="{{$file_name}}" data-file-download="{{$content_file['is_downloadable']}}" data-file-view="{{$content_file['is_viewable']}}" style="cursor: pointer;" data-toggle="modal" data-target="#edit-file-name-modal"></i>
                      <i class="fa fa-trash delete_file" data-id="{{$content_file['id']}}" style="cursor: pointer;"></i>
                    </span>
                  </div>
              </div>
          </div>
          @elseif(($content_file['file_type'] == 'new' || $content_file['file_type'] == 'old') && $content_file['state_id'] == null)
          <div class="col-md-4 col-sm-6 mt-5" id="{{$content_file['id']}}">
              <div class="info-box">
                <span class="info-box-icon  elevation-1"><img loading="lazy" src="{{$url}}"></span>
                  <div class="d-flex justify-content-between pl-2 align-items-center" style="flex: 1">
                    @if($content_file['state_file'] != null)
                      @if($content_file['link'])
                      <a href="{{$content_file['link']}}" target="_blank"><span class="doc-file-name">{{$content_file['state_file']['file_name']}}</span></a>
                      @else
                      <span class="doc-file-name">{{$content_file['state_file']['file_name']}}</span>
                      @endif
                    @else
                      @if($content_file['link'])
                      <a href="{{$content_file['link']}}" target="_blank"><span class="doc-file-name">{{$file_name}}</span></a>
                      @else
                      <span class="doc-file-name">{{$file_name}}</span>
                      @endif
                    @endif
                  
                    <span class="">
                      <input type="checkbox" name="" class="move-to-folder-checkbox" data-file-id="{{$content_file['id']}}">
                      <a href="{{asset('admin/files')}}/{{$content_file['file']}}" target="_blank">
                           <i class="fa fa-eye"  style="cursor: pointer; color: black;" ></i>
                        </a>
                      @if($content_file['state_file'] != null)
                       <i class="fa fa-edit edit-file-name-modal" data-id="{{$content_file['id']}}" data-file-name="{{$content_file['state_file']['file_name']}}" data-file-download="{{$content_file['is_downloadable']}}" data-file-view="{{$content_file['is_viewable']}}" style="cursor: pointer;" data-toggle="modal" data-target="#edit-file-name-modal"></i>
                      @else
                      <i class="fa fa-edit edit-file-name-modal" data-id="{{$content_file['id']}}" data-file-name="{{$file_name}}" data-file-download="{{$content_file['is_downloadable']}}" data-file-view="{{$content_file['is_viewable']}}" style="cursor: pointer;" data-toggle="modal" data-target="#edit-file-name-modal"></i>
                      @endif
                      
                      <i class="fa fa-trash delete_file" data-id="{{$content_file['id']}}" style="cursor: pointer;"></i>
                    </span>
                  </div>
              </div>
          </div>
          @endif
          @endforeach   
        </div>

        @endif
        @if($video_details)
        <h2 class="trend_heading video_heading" >Videos</h2>
        <div class="row mx-xl-5" id="video-lists">
          @php
              $video_exist = 'no';
          @endphp
          @foreach($video_details as $key => $video_detail)
          @if(isset($video_detail->items[0]))
          @php
          $curriculum_folder_video = getCurriculumFolderVideoInfo($content_id[$key]);
          @endphp
          
          @php
              $video_exist = 'yes';
          @endphp
          <div class="col-md-4 col-sm-6 mt-5">
            <div class="trending_video_col">
                <div class="trending_video_wrapper" style="background-image: url({{$video_detail->items[0]->snippet->thumbnails->medium->url}}); background-size: contain; background-repeat: no-repeat;background-position: center center;">
                    <a href="#" class="play_icon">
                        <!-- <img loading="lazy" src="{{ asset('assets/dist/img/Buttons-Play.svg') }}"> -->
                    </a>
                </div>
                <h4>{{\Illuminate\Support\Str::limit($video_detail->items[0]->snippet->title,$limit = 30, $end = ' ...')}}</h4>
                <span>{{$video_detail->items[0]->snippet->channelTitle}}</span>
                <p>
                    @php
                    $video_duration = convertCurriculumYoutubeVideoDuration($video_detail->items[0]->contentDetails->duration,$video_detail->items[0]->id,$content_id[$key],Auth::User()->id)
                    @endphp
                    {{$video_duration}}
                    <span class="question ml-3">
                        @php
                        $total_questions = countVideoQuestionsAdmin($video_detail->items[0]->id,$content_id[$key],Auth::User()->id)
                        @endphp
                        @if($total_questions != false)
                        <img loading="lazy" src="{{ asset('assets/dist/img/question.svg') }}" class="mr-1">{{$total_questions}}
                        @endif
                    </span>
                    <span class="checkbox ml-3">
                        <input type="checkbox" name="" class="mr-1 action" data-id="{{$video_detail->items[0]->id}}" data-checkbox-type="video" data-content-id="{{$content_id[$key]}}" > Action
                    </span>
                </p>
            </div>
          </div>
          @endif
          <div class="fixed" id="fixed{{$content_id[$key]}}" >
              
          </div>
          @endforeach   
        </div>
        @if($video_exist == 'no')
          <div class="col-md-4 col-sm-6 mt-5">
            <h5 class="">Videos not found.</h5>
          </div> 
        @endif  
        @endif
        <div class="fixed_move_to_folder" >
              <div class="breadcumbs_container">
                  <nav aria-label="breadcrumb">
                      <ol class="breadcrumb" id="bottom-div-move-to-folder">
                          <li class=""><a href="#" data-toggle="modal" data-target="#folder-modal" id="move-to-folder-btn">Move to Folder</a></li>
                           <li class=""><a href="#" data-toggle="modal" data-target="#link-modal" id="add-link-btn-modal">Add Link</a></li>                          
                      </ol>
                  </nav>
              </div>
          </div>
      </div>
    </section>
  
  <!-- Create Folder Modal -->
  <div class="modal fade" id="create-folder-modal">
    <div class="modal-dialog">
      <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Create Folder</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        
        <!-- Modal body -->
        <div class="modal-body">

          <div class="form-group">
          <label for="exampleInputEmail1">Folder name</label>
          <input type="text" class="form-control" name="folder_name" id="folder-name" placeholder="Enter Folder Name"  value="" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required">
          </div>
        </div>                        
        <!-- Modal footer -->
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" id="create-folder-btn">Create</button>
        </div>  
      </div>
    </div>
  </div> 

  <!-- Add Video Modal -->
  <div class="modal fade" id="add-video-modal">
    <div class="modal-dialog">
      <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Add Video</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        
        <!-- Modal body -->
        <div class="modal-body">

          <div class="form-group">
          <label for="exampleInputEmail1">Video Id</label>
          <input type="text" class="form-control" name="folder_name" id="video-url" placeholder="Enter Video Id"  value="" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required">
          <input type="hidden" name=""  id="video-id">
          </div>
        </div>                        
        <!-- Modal footer -->
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" id="add-video-btn">Add</button>
        </div>  
      </div>
    </div>
  </div>

  <!-- Edit folder Name Modal -->
  <div class="modal fade" id="edit-folder-name-modal">
    <div class="modal-dialog">
      <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Edit Folder</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        
        <!-- Modal body -->
        <div class="modal-body">

          <div class="form-group">
          <label for="exampleInputEmail1">Folder Name</label>
          <input type="text" class="form-control" name="folder_name" id="edit-folder-text" placeholder="Enter Folder name"  value="" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required">
          </div>
        </div>                        
        <!-- Modal footer -->
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" id="edit-folder-name-btn">Update</button>
        </div>  
      </div>
    </div>
  </div>


    <!-- Edit file Name Modal -->
  <div class="modal fade" id="edit-file-name-modal">
    <div class="modal-dialog">
      <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Edit File Name</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        
        <!-- Modal body -->
        <div class="modal-body">

          <div class="form-group">
          <label for="exampleInputEmail1">File Name</label>
          <input type="text" class="form-control" name="file_name" id="edit-file-text" placeholder="Enter File name"  value="" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required">
          </div>
          <div class="form-group">
            <input type="checkbox" name="file-downloadable-checkbox" class="file-downloadable-checkbox" value="1">
          <label for="exampleInputEmail1">File downloadable</label>
          </div>
          <div class="form-group">
            <input type="checkbox" name="file-viewable-checkbox" class="file-viewable-checkbox" value="1">
          <label for="exampleInputEmail1">File viewable</label>
          </div>
        </div>                        
        <!-- Modal footer -->
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" id="edit-file-name-btn">Update</button>
        </div>  
      </div>
    </div>
  </div>


  <!-- Move to folder modal -->
    <div class="modal fade bd-example-modal-lg" id="folder-modal" tabindex="-1" role="dialog"
        aria-labelledby="NewFolder" aria-hidden="true" style="z-index: 1052;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content py-5 px-2 px-md-5">
                <h3 class="NewFolderHeading">Move to Folder</h3>

                <div class="row">
                    <div class="col-sm-4 col-7">
                        <button type="button" class="bd-rd-12 btn btn_save text-white green_btn h_50 px-4 back" id="">Back</button>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-4">

                        <div class="my_content_div mt-3 bd-rd-12 bck_grey temp_height">
                            <div class="py-4 px-3" id="modal-left-side"> </div>
                        </div>
                    </div>

                    <div class="col-sm-8 mt-3 mt-sm-0">
                        <div class="my_content_div mt-3 bd-rd-12 bck_grey temp_width temp_height">
                            <div class="py-4 px-3" id="modal-right-side">
                                
                            </div>
                            
                        </div>
                        <div class="modal-footer pb-0 border-0">
                            <button type="button" class="btn cancelPassword h_50 px-4 mt-2 ml-2" data-dismiss="modal">Close</button>
                            <button type="button" class="btn cancelPassword h_50 px-4 mt-2 ml-2" id="cancel-btn" style="display: none;">Cancel</button>
                            <button type="button" class="changePassSubmit btn btn_save text-white green_btn h_50 mt-2 ml-2 px-4" id="move-btn">Move</button>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
    <!-- End Move to folder modal -->

  <!-- Add Link Modal -->
  <div class="modal fade" id="link-modal">
    <div class="modal-dialog">
      <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Add Link</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        
        <!-- Modal body -->
        <div class="modal-body">

          <div class="form-group">
          <label for="exampleInputEmail1">Link</label>
          <input type="text" class="form-control" name="link" id="file-link" placeholder="Enter Link"  value="" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required">
          </div>
        </div>                        
        <!-- Modal footer -->
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" id="add-link-btn">ADD</button>
        </div>  
      </div>
    </div>
  </div>
  

@endsection

@push('scripts')

<script type="text/javascript">

  var base_path = $('meta[name="base-url"]').attr('content');
  var Toast = Swal.mixin({
      toast: true,
      position: 'top-end',
      showConfirmButton: false,
      timer: 4000
    });
  var isValid;
  $('input').parsley();
  $('[data-toggle="tooltip"]').tooltip();

  $(window).on('load', function()
  {
    $('.fixed_move_to_folder').hide();
    $('.move-to-folder-checkbox').prop('checked',false);
    $('.action').prop('checked',false);
  });

  $('#create-folder-btn').click(function () 
  {
    var isValid = true;
    $('#create-folder-modal input').each( function() 
    {
     if ($(this).parsley().validate() !== true)
     {
        isValid = false;
     }
    });

    if(isValid)
    {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        method:"POST",
        url:"{{url('admin/create-folder')}}",
        data : 
        { 
          parent_folder_id :  $('#current-folder-id').val(),
          folder_name      :  $('#folder-name').val(),
        },
        success: function(data) 
        {
          if(data.status == true)
          {
            $('#create-folder-modal').modal('toggle');
            Toast.fire({
            icon: 'success',
            title: data.message
            })
            location.reload();
          }
          else
          {
            Toast.fire({
            icon: 'error',
            title: data.message
            })
          }
        }
      });    
    }
  });

  $('#add-video-btn').click(function () 
  {
    var isValid = true;
    $('#add-video-modal input').each( function() 
    {
     if ($(this).parsley().validate() !== true)
     {
        isValid = false;
     }
    });

    if(isValid)
    {
      var newval = '';
      var videoId = '';

      if(newval = $('#video-url').val().match(/(\?|&)v=([^&#]+)/))
      {
        videoId = newval.pop();
      }
      else if (newval = $('#video-url').val().match(/(\.be\/)+([^\/]+)/))
      {
       videoId = newval.pop();
      }
      else if (newval =$('#video-url').val().match(/(\embed\/)+([^\/]+)/))
      {
        videoId = newval.pop().replace('?rel=0','');
      }

      // Clean up any remaining query parameters (like ?si=xxx)
      videoId = videoId.split('?')[0].split('&')[0];
      $('#video-id').val(videoId);
      // console.log($('#video-id').val());
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        method:"POST",
        url:"{{url('admin/add-video')}}",
        data : 
        { 
          folder_id   :  $('#current-folder-id').val(),
          video_id    :  $('#video-id').val(),
        },
        success: function(data)
        {
          if(data.status == true)
          {
            $('#add-video-modal').modal('toggle');
            Toast.fire({
            icon: 'success',
            title: data.message
            })
            // Add delay before reload to ensure database commit
            setTimeout(function() {
              location.reload();
            }, 500);
          }
          else
          {
            Toast.fire({
            icon: 'error',
            title: data.message
            })
          }
        }
      });    
    }
  });
  $("#create-folder-modal").on("hidden.bs.modal", function()
  {
    $(this).find("input[type=text]")
    .val('')
    .removeClass('parsley-error')
    .end()
    .find('.parsley-required').text('')
    .end();
  });
  $("#add-video-modal").on("hidden.bs.modal", function()
  {
    $(this).find("input[type=text]")
    .val('')
    .removeClass('parsley-error')
    .end()
    .find('.parsley-required').text('')
    .end();
  });
  $("#edit-folder-name-modal").on("hidden.bs.modal", function()
  {
    $(this).find("input[type=text]")
    .val('')
    .removeClass('parsley-error')
    .end()
    .find('.parsley-required').text('')
    .end();
  });

  $("#link-modal").on("hidden.bs.modal", function()
  {
    $(this).find("input[type=text]")
    .val('')
    .removeClass('parsley-error')
    .end()
    .find('.parsley-required').text('')
    .end();
  });

  // $(document).on('click','.action',function()
  // {
  //   $('.action').prop('checked',false);
  //   $(this).prop('checked',true);
  //   $('.fixed').hide();
  //   $('.fixed_move_to_folder').hide();
  //   $('.move-to-folder-checkbox').prop('checked',false);
  //   file_id_array = [];
  //   var video_id = $(this).attr('data-content-id');
  //   $('#current-content-id').val($(this).attr('data-content-id'));
  //   $('#fixed'+video_id).show();
  // });


$(document).on('click','.delete_content', function()
{
    Swal.fire({
      title: 'Are you sure?',
      text: "You won't be able to revert this",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, delete it!'
      }).then((result) => {
      if (result.isConfirmed) 
      {
          return $.ajax({
          headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          type: "POST",
          url:"{{ url('admin/delete-content') }}",
          data:
          {
            content_id :  content_id_array,
            // content_id :  $(this).attr('data-content-id'),
          },
          success:function(data)
          {
            if(data.status == true)
            {
            Swal.fire({
            title: 'Awsm!',
            text: data.message,
            icon: 'success',
            }).then((result) => {
            // Reload the Page
            location.reload();
            });
            }  
          },
         });
        }
      })
});   


$('.edit_folder_name').on('click',function()
{
  $('#edit-folder-text').val('');
  var folder_name = $(this).attr('data-folder-name');
  $('#edit-folder-text').val(folder_name);
  $('#edit-folder-id').val($(this).attr('data-id'));
});

$('#edit-folder-name-btn').on('click',function()
{
    var isValid = true;
    $('#edit-folder-name-modal input').each( function() 
    {
     if ($(this).parsley().validate() !== true)
     {
        isValid = false;
     }
    });

    if(isValid)
    {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        method:"POST",
        url:"{{url('admin/edit-folder')}}",
        data : 
        { 
          folder_id :  $('#edit-folder-id').val(),
          folder_name : $('#edit-folder-text').val()
        },
        success: function(data) 
        {
          if(data.status == true)
          {
            $('#edit-folder-name-modal').modal('toggle');
            Toast.fire({
            icon: 'success',
            title: data.message
            })
            location.reload();
          }
          else
          {
            Toast.fire({
            icon: 'error',
            title: data.message
            })
          }
        }
      });    
    }
});

$('#add-link-btn').on('click',function()
{
    var isValid = true;
    $('#link-modal input').each( function() 
    {
     if ($(this).parsley().validate() !== true)
     {
        isValid = false;
     }
    });

    if(isValid)
    {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        method:"POST",
        url:"{{url('admin/add-link')}}",
        data : 
        { 
          file_id_array : file_id_array,
          link : $('#file-link').val(),
        },
        success: function(data) 
        {
          if(data.status == true)
          {
            $('#link-modal').modal('toggle');
            Toast.fire({
            icon: 'success',
            title: data.message
            })
            location.reload();
          }
          else
          {
            Toast.fire({
            icon: 'error',
            title: data.message
            })
          }
        }
      });    
    }
});

$("#file").change(function () 
{
  // var validImageTypes = ["application/pdf", "image/jpeg", "image/png"];
  var validImageTypes = ["pdf", "jpeg","jpg", "png",'txt','docx','doc','PNG','ppt','pptx','xls','xlsx','XLS','XLSX'];
  var file = this.files[0], img;
  // var fileType = file['type'];
  var fileType = file['name'].substr(file['name'].lastIndexOf('.') + 1);

  if($.inArray(fileType, validImageTypes) < 0)
  {
      $("#file").val('');
       Toast.fire({
            icon: 'error',
            title: 'You can upload only pdf,png,jpg,jpeg,txt,docx,ppt and doc file'
            })
  }
  else if(Math.round(file.size / (1024 * 1024)) > 40)
  {
    $("#file").val('');
    Toast.fire({
      icon: 'error',
      title: 'File size must be equal or less than 40 MB.'
      })
  }
  else
  {  
    $('#overlay').show();
    var form_data = new FormData();
    var folder_id = $("#current-folder-id").val();
    form_data.append("file",file);
    form_data.append("folder_id",folder_id);

    $.ajax({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    method: 'POST', 
    url: "{{url('admin/upload-file')}}",
    data: form_data,
    contentType: false, // The content type used when sending data to the server.
    cache: false, // To unable request pages to be cached
    processData: false,
    success: function(data) 
    {
       
      if(data.status == true)
      {
          Toast.fire({
          icon: 'success',
          title: data.message
          })
          location.reload();
      }
      else
      {
          Toast.fire({
          icon: 'error',
          title: 'Something went wrong.'
          })
      }
    }
    });

  }
});

$(document).on('click','.delete_file', function()
  {
      Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
        if (result.isConfirmed) 
        {
            return $.ajax({
            headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "POST",
            url:"{{ url('admin/delete-file') }}",
            data:
            {
              file_id :  $(this).attr('data-id'),
            },
            success:function(data)
            {
              if(data.status == true)
              {
              Swal.fire({
              title: 'Awsm!',
              text: data.message,
              icon: 'success',
              }).then((result) => {
              // Reload the Page
              location.reload();
              });
              }  
            },
           });
          }
        })
  }); 


$('.edit-file-name-modal').on('click',function()
{
  $('#edit-file-text').val('');
  var file_name = $(this).attr('data-file-name'); 
  var file_dwnld = $(this).attr('data-file-download'); 
  var file_view = $(this).attr('data-file-view'); 
  $('#edit-file-text').val(file_name);
  $('#edit-file-id').val($(this).attr('data-id'));
  if(file_dwnld == 'yes')
  {
    $('.file-downloadable-checkbox').attr('checked',true);
  }
  else
  {
    $('.file-downloadable-checkbox').attr('checked',false);
  }

  if(file_view == 'yes')
  {
    $('.file-viewable-checkbox').attr('checked',true);
  }
  else
  {
    $('.file-viewable-checkbox').attr('checked',false);
  }
});

$('#edit-file-name-btn').on('click',function()
{
    var isValid = true;
    $('#edit-file-name-modal input').each( function() 
    {
      console.log($(this).parsley());
     if ($(this).parsley().validate() !== true)
     {
        isValid = false;
     }
    });

    if(isValid)
    {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        method:"POST",
        url:"{{url('admin/edit-file')}}",
        data : 
        { 
          file_id :  $('#edit-file-id').val(),
          file_name : $('#edit-file-text').val(),
          file_download : $(".file-downloadable-checkbox:checked").val(),
          file_view : $(".file-viewable-checkbox:checked").val(),
        },
        success: function(data) 
        {
          if(data.status == true)
          {
            $('#edit-file-name-modal').modal('toggle');
            Toast.fire({
            icon: 'success',
            title: data.message
            })
            location.reload();
          }
          else
          {
            Toast.fire({
            icon: 'error',
            title: data.message
            })
          }
        }
      });    
    }
});

$(function() 
{
  $( "#sortable-1" ).sortable({
    update: function(event, ui) 
    {
      var folder_ids_array = $(this).sortable('toArray').toString();
      if(folder_ids_array)
      {
        $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        method:"POST",
        url:"{{url('admin/update-folder-index')}}",
        data : 
        { 
          folder_ids_array :  folder_ids_array,
        },
        });
      }
    }    
  });

  $( "#files_list" ).sortable({
    update: function(event, ui) 
    {
      var file_ids_array = $(this).sortable('toArray').toString();
      console.log(file_ids_array);
      if(file_ids_array)
      {
        $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        method:"POST",
        url:"{{url('admin/update-file-index')}}",
        data : 
        { 
          file_ids_array :  file_ids_array,
        },
        });
      }
    }    
  });
});


var file_id_array = [];
$(".move-to-folder-checkbox").click(function()
{
  $('.action').prop('checked',false);
  $('.fixed').hide();
  $('.fixed').empty();
  content_id_array = [];
  var checkboxes_checked = $('.move-to-folder-checkbox:checked').length;
  // console.log(checkboxes_checked);
  if(checkboxes_checked >=1)
  {
    // $('.action').prop('checked',false);
    $('.fixed_move_to_folder').show();
  }
  else
  {
    $('.fixed_move_to_folder').hide();
  }

  if($(this).prop("checked") == true)
  {
    file_id_array.push($(this).attr('data-file-id'));
  }
  else if($(this).prop("checked") == false)
  {
    if($.inArray($(this).attr('data-file-id'), file_id_array) !== -1)
    {
     file_id_array.splice($.inArray($(this).attr('data-file-id'), file_id_array), 1);
    }
  }
  // console.log(file_id_array);
});

function renderFolders(folder_id)
{
    $('#modal-left-side').empty();
    $('#modal-right-side').empty();
  
    return $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type: "GET",
    url: "{{ url('admin/get-folders') }}",
    data:
    {
        folder_id :  folder_id,
        file_id_array :  file_id_array,
        content_id : content_id_array
        // content_id : $('#current-content-id').val()
    },
    success:function(data)
    {
        if(data.status == true)
        {
            $(data.folder).each( function(key,value) 
            {  
              // console.log(data.folder_files);
                sub_folder_exist = 0;
                if(value.parent_folder_id)
                {
                    $('.back').attr('id',value.parent_folder_id);
                    $('.back').css('pointer-events','auto');
                }
                else
                {
                    $('.back').css('pointer-events','none');
                }
                
                if(data.folder_files)
                {
                  if(data.folder_files.length > 0)
                  {  
                    $('#move-btn').prop('disabled',true);  
                  }
                  else
                  {   
                    $('#move-btn').prop('disabled', false);
                  }
                }

                else
                {
                  if(data.folder_videos.length > 0)
                  {  
                    $('#move-btn').prop('disabled',true);  
                  }
                  else
                  {   
                    $('#move-btn').prop('disabled', false);
                  }
                }
                
                // $('#modal-left-side').append('<a class="nav-item nav-link active demo" href="javascript:void(0)" id='+value.id+'>'+value.folder_name+'</a>');

                $('#modal-left-side').append('<div class="mt-2"><button type="button" class="btn darker_grey_btn px-4 text-justify" id='+value.id+'>'+value.folder_name+'</button></div>');

            });

            if(data.sub_folders.length > 0)
            {
              $(data.sub_folders).each( function(key,value) 
              {
            
                  $('#modal-right-side').append('<div class="mt-2"><button type="button" class="btn darker_grey_btn px-4 text-justify sub_folder" id='+value['id']+'>'+value['folder_name']+'</button></div>');
              });
            }
        }    
    },
    });
}

$(document).on('click','#move-to-folder-btn',function()
{
  renderFolders($('#current-folder-id').val());
});

$(document).on('click','.move_to_folder_content',function()
{
  renderFolders($('#current-folder-id').val());
});

$(document).on('click','.sub_folder',function()
{
  var sub_folder_id = $(this).attr('id');
  $('#current-folder-id').val(sub_folder_id);
  renderFolders(sub_folder_id);
});

$(document).on('click','.back',function()
{
  var previous_folder_id = $(this).attr('id');
  $('#current-folder-id').val(previous_folder_id);
  renderFolders(previous_folder_id);
});

$(document).on('click','#move-btn',function()
{
    $(this).prop('disabled',false);
    
    return $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type: "POST",
    url: "{{url('admin/move-to-folder')}}",
    data:
    {
        folder_id :  $('#current-folder-id').val(),
        file_id_array : file_id_array,
        content_id : content_id_array
        // content_id : $('#current-content-id').val()
    },
    success:function(data)
    {
        if(data.status == true)
        {
            $('#folder-modal').modal('toggle');
            Swal.fire({
            title: 'Awsm!',
            text: data.message,
            icon: 'success',
            }).then((result) => {
            // Reload the Page
            location.reload();
            });
           // location.reload();
        }    
    },
    });  
});

$(document).on('click','.duplicate_content', function()
{
    Swal.fire({
      title: 'Are you sure?',
      text: "You won't be able to revert this",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, duplicate it!'
      }).then((result) => {
      if (result.isConfirmed) 
      {
          return $.ajax({
          headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          type: "POST",
          url:"{{ url('admin/duplicate-content') }}",
          data:
          {
            content_id :  $('.action:checked').attr('data-content-id'),
            folder_id :  $('#current-folder-id').val(),
            video_id :  $('.action:checked').attr('data-id')

            // content_id :  $(this).attr('data-content-id'),
            // folder_id :  $('#current-folder-id').val(),
            // video_id :  $(this).attr('data-video-id')
          },
          success:function(data)
          {
            if(data.status == true)
            {
            Swal.fire({
            title: 'Awsm!',
            text: data.message,
            icon: 'success',
            }).then((result) => {
            // Reload the Page
            location.reload();
            });
            }  
          },
         });
        }
      })
}); 


function renderActionDiv(add_question_url,edit_url)
{
  $('.fixed').append('<div class="breadcumbs_container"><nav aria-label="breadcrumb"><ol class="breadcrumb" id="bottom-div"><li class="add_question"><a href="'+add_question_url+'">Add Question/Edit</a></li><li class="edit_video"><a href="'+edit_url+'">Cut Video</a></li><li class="move_to_folder"><a href="javascript:void(0)" class="move_to_folder_content" data-content-id="'+$(this).attr('data-content-id')+'" data-toggle="modal" data-target="#folder-modal">Move to folder</a></li><li class="duplicate_content_li"><a href="javascript:void(0)" class="duplicate_content" data-content-id="'+$(this).attr('data-content-id')+'" data-video-id="'+$(this).attr('data-id')+'">Duplicate</a></li><li class=""><a href="javascript:void(0)" class="delete_content" data-content-id="'+$(this).attr('data-content-id')+'" >Delete</a></li></ol></nav></div>');
}

var content_id_array = [];
$('.action').click(function()
{
  $('.fixed_move_to_folder').hide();
  $('.move-to-folder-checkbox').prop('checked',false);
  file_id_array = [];
  var checkboxes_checked = $('.action:checked').length;
  
  if($(this).prop("checked") == true )
  {
    $('.fixed').empty();
    if(checkboxes_checked == 1 )
    {
      var add_question_url = base_path+'admin/video/'+$('.action:checked').attr('data-id')+'/'+'add-question/'+$('.action:checked').attr('data-content-id')+'?folder_id='+$('#current-folder-id').val();
      var edit_url = base_path+'admin/video/'+$('.action:checked').attr('data-id')+'/'+'edit/'+$('.action:checked').attr('data-content-id')+'?folder_id='+$('#current-folder-id').val();
      renderActionDiv(add_question_url,edit_url);
      $('.fixed').show();
    }
    else if(checkboxes_checked > 1)
    {
      renderActionDiv("","");
      $('.add_question').hide();
      $('.edit_video').hide();
      $('.duplicate_content_li').hide();
    }

    content_id_array.push($(this).attr('data-content-id'));
  }

  else if($(this).prop("checked") == false)
  {
    if(checkboxes_checked == 1 )
    {
      $('.fixed').empty();
      var add_question_url = base_path+'admin/video/'+$('.action:checked').attr('data-id')+'/'+'add-question/'+$('.action:checked').attr('data-content-id')+'?folder_id='+$('#current-folder-id').val();
      var edit_url = base_path+'admin/video/'+$('.action:checked').attr('data-id')+'/'+'edit/'+$('.action:checked').attr('data-content-id')+'?folder_id='+$('#current-folder-id').val();
      renderActionDiv(add_question_url,edit_url);
      
      $('.fixed').show();
      $('.add_question').show();
      $('.edit_video').show();
      $('.duplicate_content_li').show();

    }
    else if(checkboxes_checked == 0)
    {
      $('.fixed').empty();
      $('.fixed').hide();
    }

    if($.inArray($(this).attr('data-content-id'), content_id_array) !== -1)
    {
     content_id_array.splice($.inArray($(this).attr('data-content-id'), content_id_array), 1); 
    }
  }
});

</script>
@endpush
