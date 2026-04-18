@extends('layouts.admin.master')
@section('content')
  <input type="hidden" name="" id="edit-folder-id" value="">
<!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-4">
          <div class="col-sm-3">
            <h1 class="m-0">Curriculums</h1>
          </div>
          <div class="col-sm-4 col-md-2 mb-2">
            <button type="button" class="btn btn-primary btn-block" data-toggle="modal" data-target="#create-folder-modal"><i class="fa fa-plus"></i>&nbsp;&nbsp;Create Folder
           
          </div>
          <div class="col-sm-6">
            <div class="form-group col- mr-2">
            <select id='states' class="form-control" style="width: 200px">
              <!-- <option value="0" data-school-id="" selected disabled>None</option> -->
              @foreach($states as $state)
               <option value="{{$state['id']}}" data-all="1" data-school-id="">{{$state['name']}} + All</option>
               <option value="{{$state['id']}}" data-all="0" data-school-id="">{{$state['name']}}</option>
              @endforeach
          </select>
        </div>
          </div>
        </div>
      </div>
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Info boxes -->
        <div class="row">
        @foreach($curriculums as $curriculum)
        <div class="col-12 col-sm-6 col-md-3 href_class">
	         <div class="info-box">
	           <span class="info-box-icon bg-danger elevation-1"><i class="far fa-folder"></i></span>
             <div class="d-flex justify-content-between pl-2 align-items-center" style="flex: 1" >
            	 <a href="{{url('admin/curriculum')}}/{{$curriculum['id']}}" class="curriculums_folder" data-toggle="tooltip" data-placement="top" title="{{$curriculum['folder_name']}}">

                  <span class="">{{\Illuminate\Support\Str::limit($curriculum['folder_name'],50,$end='....')}}</span>
                     
  	                <!-- <span class="info-box-number">
  	                  10
  	                  <small>%</small>
  	                </span> -->
  	            
  	              <!-- /.info-box-content -->
                </a>

                <span class="info-box-number">
                  <i class="fa fa-edit edit_folder_name" data-id="{{$curriculum['id']}}" data-folder-name="{{$curriculum['folder_name']}}" style="cursor: pointer;" data-toggle="modal" data-target="#edit-folder-name-modal"></i>
                  <i class="fa fa-trash delete_curriculum_folder" data-id="{{$curriculum['id']}}" style="cursor: pointer;"></i>
                </span>
             </div>
          </div>
            <!-- /.info-box -->
        </div>
        @endforeach	
        </div>
        <!-- /.row -->
      </div>
    </section>
    <!-- /.content -->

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

  <div class="modal fade" id="verification-modal">
    <div class="modal-dialog modal-dialog-scrollable">
      <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Verification</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        
        <!-- Modal body -->
          <div class="modal-body">
            <div class="form-group">
            <label for="exampleInputEmail1">Verificaton Code</label>
            <input type="hidden" name="folder_id" id="folder-id" value="">
            <input type="password" class="form-control" name="verification_code" id="verification-code" placeholder="Enter code"  value="" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required">
            </div>
          </div> 
          <!-- Modal footer -->
          <div class="modal-footer">
            <button type="button" class="btn btn-primary" id="verification-btn">Submit</button>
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

  var selected_state_option = '';
  $(function () 
  {
    var session_state = sessionStorage.getItem("state");
    var session_state_all = sessionStorage.getItem("state_all");
    console.log(session_state);
    if(session_state != null)
    {
      $("#states").children("option[value='"+session_state+"'][data-all='"+session_state_all+"']").attr("selected","selected");
    }
    selected_state_option = $('#states').children("option:selected").val();
    selected_state_all = $('#states').children("option:selected").attr("data-all");
    sessionStorage.setItem("state_all", selected_state_all);
    setSateId(selected_state_option,selected_state_all);
  });

  $("#states").change(function()
  {
    sessionStorage.setItem("state", $(this).children("option:selected").val());
    selected_state_option = $(this).children("option:selected").val(); 
    selected_state_all = $('#states').children("option:selected").attr("data-all");
    sessionStorage.setItem("state_all", selected_state_all);
    setSateId(selected_state_option,selected_state_all);
  });

  function setSateId (state_id, selected_state_all)
  {
    if(!state_id) { return; }
    $('#overlay').show();
    return $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type: "POST",
    url:"{{ url('admin/set-state-id') }}",
    data:
    {
      state_id : state_id,
      selected_state_all: selected_state_all
    },
    success:function(data)
    {
        $('#overlay').hide();
        if(data.status == true)
        {
          console.log('state id updated');
        }
    },
    error: function ()
    {
      $('#overlay').hide();
    }
    });
  }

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
          parent_folder_id :  'curriculum',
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

$('.edit_folder_name').on('click',function()
{
  $('#edit-folder-text').val('');
  var folder_name = $(this).attr('data-folder-name');
  $('#edit-folder-text').val(folder_name);
  $('#edit-folder-id').val($(this).attr('data-id'));
});

$('.delete_curriculum_folder').click(function()
    {   
        $('#folder-id').val('');
        Swal.fire({
          title: 'Are you sure?',
          text: "You want to delete this folder, if yes then all the content related to this folder will be permanently deleted.",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Yes, delete it!'
          }).then((result) => {
          if (result.isConfirmed) 
          {
            $('#folder-id').val($(this).attr('data-id'));
            $('#verification-modal').modal( {backdrop: 'static',
              keyboard: false},'toggle');
            }
          })
    });

  $('#verification-btn').on('click',function()
  {
    $('#verification-code').parsley().validate();
    if ($('#verification-code').parsley().isValid()) 
    {
      var code = $('#verification-code').val();
          return $.ajax({
          headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          type: "POST",
          url:"{{ url('admin/admin-curriculum-folder-delete') }}",
          data:
          {
            folder_id :  $('#folder-id').val(),
            verification_code: code
          },
          success:function(data)
          {
            if(data.status == true)
            {
              $('#verification-modal').modal('toggle');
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
          error: function (response) 
          {
            $.each(response.responseJSON.errors, function(i, v) {
            console.log(i + " => " + v);
            $('.curriculum_error').remove();
            msg = '<label class="error curriculum_error" for="'+i+'">'+v+'</label>';
            $('input[name="' + i + '"], select[name="' + i + '"]').addClass('inputTxtError').after(msg);
                    });
            var keys = Object.keys(response);
            $('input[name="'+keys[0]+'"]').focus();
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

  $("#edit-folder-name-modal").on("hidden.bs.modal", function()
  {
    $(this).find("input[type=text]")
    .val('')
    .removeClass('parsley-error')
    .end()
    .find('.parsley-required').text('')
    .end();
  });

  $("#verification-modal").on("hidden.bs.modal", function()
  {
    $('#folder-id').val('');
    $('.curriculum_error').remove();
    $(this).find("input[type=password]")
    .val('')
    .removeClass('parsley-error')
    .end()
    .find('.parsley-required').text('')
    .end();
  });
</script>
@endpush