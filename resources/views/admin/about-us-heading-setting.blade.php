@extends('layouts.admin.master')
@section('content')
<!-- Content Header (Page header) -->

    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <!-- <div class="col-sm-2 col-md-2 mb-2">
            <button type="button" class="btn btn-primary btn-block add_address" data-toggle="modal" data-target="#add-heading-modal" data-backdrop="static" data-keyboard="false"><i class="fa fa-plus"></i>&nbsp;&nbsp;Add Heading
          </div> -->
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
        <livewire:admin.about-us-heading-table />
      </div>
    </section>

   <div class="modal fade" id="add-heading-modal">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Add Heading</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        
        <!-- Modal body -->
          <div class="modal-body">

            <form id="add-address" method="POST" action="{{ url('admin/manage-about-us-upper-settings') }}" enctype="multipart/form-data">
               @csrf
            <input type="hidden" name="action" value="add-heading">

           <div class="form-group">
            <label for="exampleInputEmail1">Heading (25 chars min)</label>
            <textarea   id="address" placeholder="Enter Heading"  value="" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required" name="value" data-parsley-minlength="25" data-parsley-minlength-message="Need to enter at least a 25 character content.." data-parsley-validation-threshold="10"></textarea>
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

  <div class="modal fade" id="edit-heading-modal">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Edit Heading</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        
        <!-- Modal body -->
          <div class="modal-body">

            <form id="edit-address" method="POST" action="{{ url('admin/manage-about-us-upper-settings') }}" enctype="multipart/form-data">
               @csrf
            <input type="hidden" name="action" value="edit-heading">
            <input type="hidden" name="key_id" id="key_id">

            <div class="form-group">
              <label for="exampleInputEmail1">Heading (25 chars min)</label>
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
CKEDITOR.replace( 'address' ,{
  removeButtons: 'Image',
  extraPlugins: 'colorbutton,colordialog,font,justify'
  });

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

$('#add-address').parsley();
$('#edit-address').parsley();
// $('input').parsley();
// $('textarea').parsley();

 var table = '';



  $("#edit-heading-modal").on("hidden.bs.modal", function()
  {
    CKupdate();
     CKEDITOR.instances.edit_content.destroy();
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

$(document).on('click','.add_address',function()
{
  $('#address').attr('required', '');
});

function CKupdate(){
    for ( instance in CKEDITOR.instances ){
        CKEDITOR.instances[instance].updateElement();
        CKEDITOR.instances[instance].setData('');

    }
}

  CKEDITOR.on('instanceReady', function () 
  {
      $.each(CKEDITOR.instances, function (instance) {
          CKEDITOR.instances[instance].on("change", function (e) {
              console.log(CKEDITOR.instances[instance]['name']);
              for (instance in CKEDITOR.instances) {
                  CKEDITOR.instances[instance].updateElement();
                  
                  if($('#'+CKEDITOR.instances[instance]['name']).length )
                  {               
                      $('#'+CKEDITOR.instances[instance]['name']).parsley().validate();
                  }
                  
              }
          });
      });
  });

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
         
          $('#textarea-div').html('<textarea class="form-control  placeholder="Enter Heading here......" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required" id="edit_heading" name="value" data-parsley-minlength="25" data-parsley-minlength-message="Need to enter at least a 25 character content.." data-parsley-validation-threshold="10">'+data.data.heading+'</textarea>');
          CKEDITOR.replace('edit_heading',{
            removeButtons: 'Image',
            extraPlugins: 'colorbutton,colordialog,font,justify'
            });
  
          $('#edit_heading').attr('required', '');
      
          $('#edit-heading-modal').modal( {backdrop: 'static',
          keyboard: false},'toggle');
        }  
      },
    });

  });
</script>
@endpush