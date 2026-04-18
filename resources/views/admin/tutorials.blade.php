@extends('layouts.admin.master')
@section('content')
<!-- Content Header (Page header) -->

    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-4 col-md-3 mb-2">
            <button type="button" class="btn btn-primary btn-block" data-toggle="modal" data-target="#add-tutorial-modal"><i class="fa fa-plus"></i>&nbsp;&nbsp;Add Tutorial Video
          </div>
          
        </div>
      </div>
    </div>
    <!-- /.content-header -->
    <section class="content">
      <div class="container-fluid pb-5">
    @if(!empty($videos))
      <h2 class="trend_heading video_heading" >Tutorial Videos</h2>
        <div class="row" id="video-lists">
          @foreach($videos as $key => $video)
          <div class="col-md-4 col-sm-6 mt-5">
            <div class="trending_video_col">
                <div class="">
                  <iframe width="100%" height="250" frameborder="0" src="{{$video['video_url']}}" allowfullscreen></iframe>
                    </a>
                </div>
                <div class="row">
                <div class="col-md-6">
                  <h4>{{\Illuminate\Support\Str::limit($video['video_title'],$limit = 30, $end = ' ...')}}</h4>
                </div>
                <div class="col-md-6 text-right mt-2">
                  <i class="fas fa-trash-alt delete_tutorial" data-id="{{$video['id']}}" style="cursor: pointer;color: #FF0000;font-size:20px;"></i>
                </div>
                </div>
                <span>{{$video['video_description']}}</span>
            </div>
          </div>            
          @endforeach   
          </div>
        </div>
    @else
    <h2 class="trend_heading video_heading" >Videos not available now.</h2>
    @endif
    </div>
    </section>

<!-- Create Folder Modal -->
  <div class="modal fade" id="add-tutorial-modal">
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
          <label for="exampleInputEmail1">Video Url</label>
          <input type="text" class="form-control" name="video_url" id="video-url" placeholder="Enter youtube video url"  value="" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required">
          </div>
          <div class="form-group">
          <label for="exampleInputEmail1">Video Title</label>
          <textarea  class="form-control" id="video-title" placeholder="Enter Video Title"  value="" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required"></textarea>
          </div>
          <div class="form-group">
          <label for="exampleInputEmail1">Video Description</label>
          <textarea  class="form-control" id="video-desc" placeholder="Enter Video description"  value="" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required"></textarea>
          </div>
        </div>                        
        <!-- Modal footer -->
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" id="add-tutorial-btn">Add</button>
        </div>  
      </div>
    </div>
  </div>

@endsection

@push('scripts')
<script type="text/javascript">


var Toast = Swal.mixin({
  toast: true,
  position: 'top-end',
  showConfirmButton: false,
  timer: 3000
});

$('input').parsley();
$('textarea').parsley();

$('#add-tutorial-btn').on('click',function()
{
    var isValid = true;
    $('#add-tutorial-modal input').each( function() 
    {
     if ($(this).parsley().validate() !== true)
     {
        isValid = false;
     }
    });

    $('#add-tutorial-modal textarea').each( function() 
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
        url:"{{url('admin/add-tutorial-video')}}",
        data : 
        { 
          video_url : $('#video-url').val(),
          video_title : $('#video-title').val(),
          video_desc : $('#video-desc').val(),
        },
        success: function(data) 
        {
          if(data.status == true)
          {
            $('#add-tutorial-modal').modal('toggle');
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

  $(document).on('click','.delete_tutorial', function()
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
            url:"{{ url('admin/delete-tutorial') }}",
            data:
            {
              tutorial_id :  $(this).attr('data-id'),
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

  $("#add-tutorial-modal").on("hidden.bs.modal", function()
  {
    $(this).find("input[type=text]")
    .val('')
    .removeClass('parsley-error')
    .removeClass('parsley-success')
    .end()
    .find("textarea")
    .val('')
    .removeClass('parsley-error')
    .removeClass('parsley-success')
    .end()
    .find('.parsley-required').text('')
    .end();
  });

</script>
@endpush