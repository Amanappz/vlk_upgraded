@extends('layouts.admin.master')
@section('content')
<!-- Content Header (Page header) -->

    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-2 col-md-2 mb-2">
            <button type="button" class="btn btn-primary btn-block add_card" data-toggle="modal" data-target="#add-card-modal" data-backdrop="static" data-keyboard="false"><i class="fa fa-plus"></i> Add Card
          </div>
        </div>
      </div>
    </div>

    <!-- /.content-header -->
    <section class="content">
      <div class="container-fluid">
        @if (session()->has('message'))
        <div class="alert alert-info note-text" id="message">
        {{ session('message') }}
        </div>
        @endif
        <!-- Info boxes -->
        <livewire:admin.about-us-cards-table />
      </div>
    </section>

   <div class="modal fade" id="add-card-modal">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Add Card</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        
        <!-- Modal body -->
          <div class="modal-body">

          <form id="add-card" method="POST" action="{{ url('admin/manage-about-us-upper-settings') }}" enctype="multipart/form-data">
               @csrf
            <input type="hidden" name="action" value="add-card">

           <div class="form-group">
            <label for="exampleInputEmail1">Heading </label>
            <textarea class="form-control"   id="heading" placeholder="Enter Heading"  value="" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required" name="heading"  data-parsley-validation-threshold="10" rows="4"></textarea>
            </div>
            <div class="form-group">
            <label for="exampleInputEmail1">Sub Heading(Optional) </label>
            <textarea class="form-control"   id="sub-heading" placeholder="Enter sub heading"  value=""  data-parsley-trigger="focusout" name="sub_heading" rows="4"></textarea>
            </div>
            <div class="form-group">
            <label for="exampleInputEmail1">Content (150 chars min)</label>
            <textarea lass="form-control"    id="content" placeholder="Enter Content"  value="" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required" name="content" data-parsley-minlength="150" data-parsley-minlength-message="Need to enter at least a 150 character content.." data-parsley-validation-threshold="10"></textarea>
            </div>
          </div> 
          <!-- Modal footer -->
          <div class="modal-footer">
            <button type="submit" class="btn btn-primary" >Add</button>
          </div>  
        </form>                       
      </div>
    </div>
  </div>

  <div class="modal fade" id="edit-card-modal">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Edit Card</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        
        <!-- Modal body -->
          <div class="modal-body">

            <form id="edit-card" method="POST" action="{{ url('admin/manage-about-us-upper-settings') }}" enctype="multipart/form-data">
               @csrf
            <input type="hidden" name="action" value="edit-card">
            <input type="hidden" name="key_id" id="key_id">

            <div class="form-group">
            <label for="exampleInputEmail1">Heading</label>
            <textarea class="form-control"  id="edit-heading" placeholder="Enter Heading"  value="" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required" name="heading"  data-parsley-validation-threshold="10" rows="4"></textarea>
            </div>
            <div class="form-group">
            <label for="exampleInputEmail1">Sub Heading(Optional) </label>
            <textarea class="form-control"   id="edit-sub-heading" placeholder="Enter sub heading"  value=""   data-parsley-trigger="focusout"  name="sub_heading"  rows="4"></textarea>
            </div>
            <div class="form-group">
              <label for="exampleInputEmail1">Content (150 chars min)</label>
              <div id="textarea-div"></div>
            </div>
          </div> 
          <!-- Modal footer -->
          <div class="modal-footer">
            <button type="submit" class="btn btn-primary" >Edit</button>
          </div>  
        </form>                       
      </div>
    </div>
  </div>

@endsection

@push('scripts')
<!-- <script src="https://cdn.ckeditor.com/4.20.1/standard-all/ckeditor.js"></script> -->
<script type="text/javascript">
// CKEDITOR.replace( 'content' ,{
//   removeButtons: 'Image',
//   extraPlugins: 'colorbutton,colordialog,font,justify'
//   });
ClassicEditor.create( document.querySelector( '#content' ), editorConfig)
  .then( editor=> {
      blogEditor =  editor
  } )
  .catch( error => {
      console.error(Object.values(error ));
  } );
var Toast = Swal.mixin({
  toast: true,
  position: 'top-end',
  showConfirmButton: false,
  timer: 3000
});
$('#message').slideDown(function() {
  setTimeout(function() {
  $('#message').slideUp();
  }, 3000);
});

$('#add-card').parsley();
$('#edit-card').parsley();
// $('input').parsley();
// $('textarea').parsley();

 var table = '';



  $("#edit-card-modal").on("hidden.bs.modal", function()
  {
    // CKupdate();
    //  CKEDITOR.instances.edit_content.destroy();
    $(this).find("input[type=text]")
    .removeClass('parsley-error')
    .removeClass('parsley-success')
    .end()
    .find("textarea")
    .removeClass('parsley-error')
    .removeClass('parsley-success')
    .end()
    .find('.parsley-required').text('')
    .end();
  });

 $("#add-card-modal").on("hidden.bs.modal", function()
  {
    // CKupdate();
    $(this)
    .find("textarea")
    .removeClass('parsley-error')
    .removeClass('parsley-success')
    .val('')
    .end()
    .find('.parsley-required').text('')
    .end();
  });

$(document).on('click','.add_card',function()
{
  $('#content').attr('required', '');
});

// function CKupdate(){
//     for ( instance in CKEDITOR.instances ){
//         CKEDITOR.instances[instance].updateElement();
//         CKEDITOR.instances[instance].setData('');

//     }
// }

//   CKEDITOR.on('instanceReady', function () 
//   {
//       $.each(CKEDITOR.instances, function (instance) {
//           CKEDITOR.instances[instance].on("change", function (e) {
//               console.log(CKEDITOR.instances[instance]['name']);
//               for (instance in CKEDITOR.instances) {
//                   CKEDITOR.instances[instance].updateElement();
                  
//                   if($('#'+CKEDITOR.instances[instance]['name']).length )
//                   {               
//                       $('#'+CKEDITOR.instances[instance]['name']).parsley().validate();
//                   }
                  
//               }
//           });
//       });
//   });

  // DataTable replaced by Livewire component

  var image_array = [];
  $(document).on('click','.edit-key',function()
  {
    count = 0;
    var key_id = $(this).attr('data-id');
    return $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type: "GET",
      url:"{{ url('admin/get-about-us-upper-settings-key') }}"+'/'+key_id,
  
      success:function(data)
      {
        if(data.status == true)
        {
        
          $('#key_id').val(data.data.id);
          $('#edit-heading').val(data.data.heading);
          $('#edit-sub-heading').val(data.data.sub_heading);
         
          $('#textarea-div').html('<textarea class="form-control  placeholder="Enter Content here......" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required" id="edit_content" name="content" data-parsley-minlength="150" data-parsley-minlength-message="Need to enter at least a 150 character content.." data-parsley-validation-threshold="10">'+data.data.content+'</textarea>');
          // CKEDITOR.replace('edit_content',{
          //   removeButtons: 'Image',
          //   extraPlugins: 'colorbutton,colordialog,font,justify'
          //   });
            ClassicEditor.create( document.querySelector( '#edit_content' ), editorConfig)
            .then( editor=> {
                blogEditor =  editor
            } )
            .catch( error => {
                console.error(Object.values(error ));
            } );
  
          $('#edit_content').attr('required', '');
      
          $('#edit-card-modal').modal( {backdrop: 'static',
          keyboard: false},'toggle');
        }  
      },
    });
  });

  $(document).on('click','.update-card-status', function ()
  {
    var card_id = $(this).attr('data-id');  
    if($(this).prop("checked") == true)
    {
      updateStatusCard(card_id,'active');
    }
    else if($(this).prop("checked") == false)
    {
      updateStatusCard(card_id,'inactive');
    }
  });

  function updateStatusCard(card_id,status)
  {
      $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      method:"POST",
      url:"{{url('admin/about-us-update-card-status')}}",
      data : 
      {
          card_id : card_id,
          status : status
      },
      success: function(data) {
          // table.draw();
          if(data.status == true)
          {
            Toast.fire({
            icon: 'success',
            title: data.message
            });
            Livewire.dispatch('refreshTable');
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

  $(document).on('click','.delete_card', function()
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
            url:"{{ url('admin/about-us-delete-card') }}",
            data:
            {
              card_id :  $(this).attr('data-id'),
            },
            success:function(data)
            {
              if(data.status == true)
              {
                Toast.fire({
                  icon: 'success',
                  title: data.message
                })
                Livewire.dispatch('refreshTable');
              }
              else
              {
                Toast.fire({
                  icon: 'error',
                  title: data.message
                })
              }  
            },
           });
          }
        })
  }); 
</script>
@endpush