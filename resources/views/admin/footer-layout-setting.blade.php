@extends('layouts.admin.master')
@section('content')
<style type="text/css">
 
.image-uploader {
    min-height: 10rem;
    border: 1px solid #d9d9d9;
    position: relative;
}

/* Style on hover */
.image-uploader.drag-over {
    background-color: #f3f3f3;
}

/* Hide the file input */
.image-uploader input[type="file"] {
    width: 0;
    height: 0;
    position: absolute;
    z-index: -1;
    opacity: 0;
}

/* Text container */
.image-uploader .upload-text {
    position: absolute;
    top: 0;
    right: 0;
    left: 0;
    bottom: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
}

.image-uploader .upload-text i {
    display: block;
    font-size: 3rem;
    margin-bottom: .5rem;
}

.image-uploader .upload-text span {
    display: block;
}

/* Hide the text if there is at least one uploaded image */
.image-uploader.has-files .upload-text {
    display: none;
}

/* Uploaded images container */
.image-uploader .uploaded {
    padding: .5rem;
    line-height: 0;
}

.image-uploader .uploaded .uploaded-image {
    display: inline-block;
    width: calc(16.6666667% - 1rem);
    padding-bottom: calc(16.6666667% - 1rem);
    height: 0;
    position: relative;
    margin: .5rem;
    background: #f3f3f3;
    cursor: default;
}

.image-uploader .uploaded .uploaded-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    position: absolute;
}

/* Delete image button */
.image-uploader .uploaded .uploaded-image .delete-image {
    display: none;
    cursor: pointer;
    position: absolute;
    top: .2rem;
    right: .2rem;
    border-radius: 50%;
    padding: .3rem;
    background-color: rgba(0, 0, 0, .5);
    -webkit-appearance: none;
    border: none;
}

.image-uploader .uploaded .uploaded-image:hover .delete-image {
    display: block;
}

.image-uploader .uploaded .uploaded-image .delete-image i {
    color: #fff;
    font-size: 1.4rem;
}

table.dataTable tbody td {
    word-break: break-word;
    vertical-align: top;
}

.cross-icon {
  cursor: pointer;
  position: absolute;
  top: -11px;
  right: 5px;
  background: #fff;
  box-shadow: 0px 0px 16px -4px #000;
  border-radius: 50%;
  height: 21px;
  width: 21px;
  display: flex;
  justify-content: center;
  align-items: center;
  font-size: 15px;
}

.edit-review-img{
  height: 100px;
  width: 100px;
  object-fit: cover;
  object-position: center;
}


 

</style>
<!-- Content Header (Page header) -->

    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-2 col-md-2 mb-2">
           <!--  <button type="button" class="btn btn-primary btn-block add_address" data-toggle="modal" data-target="#add-address-modal" data-backdrop="static" data-keyboard="false"><i class="fa fa-plus"></i>&nbsp;&nbsp;Add Address -->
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
        <livewire:admin.footer-settings-table />
      </div>
    </section>

   <div class="modal fade" id="add-address-modal">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Add Address</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        
        <!-- Modal body -->
          <div class="modal-body">

            <form id="add-address" method="POST" action="{{ url('admin/manage-footer-layout') }}" enctype="multipart/form-data">
               @csrf
            <input type="hidden" name="action" value="footer-add-address">

           <div class="form-group">
            <label for="exampleInputEmail1">Address (25 chars min, 100 max)</label>
            <textarea   id="address" placeholder="Enter Address"  value="" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required" name="value" data-parsley-minlength="25" data-parsley-maxlength="100" data-parsley-minlength-message="Need to enter at least a 25 character content.." data-parsley-validation-threshold="10"></textarea>
            </div>
          </div> 
          <!-- Modal footer -->
          <div class="modal-footer">
            <button type="submit" class="btn btn-primary" id="edit-review-btn">Add</button>
          </div>  
        </form>                       
      </div>
    </div>
  </div>

  <div class="modal fade" id="edit-address-modal">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Edit Address</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        
        <!-- Modal body -->
          <div class="modal-body">

            <form id="edit-address" method="POST" action="{{ url('admin/manage-footer-layout') }}" enctype="multipart/form-data">
               @csrf
            <input type="hidden" name="action" value="footer-edit-address">
            <input type="hidden" name="key_id" id="key_id">

            <div class="form-group">
              <label for="exampleInputEmail1">Content (25 chars min, 100 max)</label>
              <div id="textarea-div"></div>
            </div>
          </div> 
          <!-- Modal footer -->
          <div class="modal-footer">
            <button type="submit" class="btn btn-primary" id="edit-review-btn">Edit</button>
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



  $("#edit-address-modal").on("hidden.bs.modal", function()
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
      url:"{{ url('admin/get-key') }}"+'/'+key_id,
  
      success:function(data)
      {
        if(data.status == true)
        {
        
          $('#key_id').val(data.data.id);
         
          $('#textarea-div').html('<textarea class="form-control  placeholder="Enter address here......" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required" id="edit_address" name="value" data-parsley-minlength="25" data-parsley-maxlength="100" data-parsley-minlength-message="Need to enter at least a 25 character content.." data-parsley-validation-threshold="10">'+data.data.value+'</textarea>');
          CKEDITOR.replace('edit_address',{
            removeButtons: 'Image',
            extraPlugins: 'colorbutton,colordialog,font,justify'
            });
  
          $('#edit_address').attr('required', '');
      
          $('#edit-address-modal').modal( {backdrop: 'static',
          keyboard: false},'toggle');
        }  
      },
    });

  });
</script>
@endpush