@extends('layouts.admin.master')
@section('content')
<style type="text/css">
 
  table.dataTable tbody td {
    word-break: break-word;
    vertical-align: top;
}
</style>
<!-- Content Header (Page header) -->

    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-2 col-md-2 mb-2">
            <button type="button" class="btn btn-primary btn-block " data-toggle="modal" data-target="#add-state-modal" data-backdrop="static" data-keyboard="false"><i class="fa fa-plus"></i>&nbsp;&nbsp;Add State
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
        <livewire:admin.states-table />
      </div>
    </section>

<!-- Create Folder Modal -->
  <div class="modal fade" id="add-state-modal">
    <div class="modal-dialog modal-dialog-scrollable">
      <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Add State</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        
        <!-- Modal body -->
          <div class="modal-body">

            <form id="add-state" method="POST" action="{{ url('admin/add-state') }}" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
            <label for="exampleInputEmail1">State</label>
            <input type="text" class="form-control" name="state_name" id="state-name" placeholder="Enter state name"  value="" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required" data-parsley-maxlength="50">
            </div>
          </div> 
          <!-- Modal footer -->
          <div class="modal-footer">
            <button type="submit" class="btn btn-primary" id="add-tutorial-btn">Add</button>
          </div>  
        </form>                       
      </div>
    </div>
  </div>

  <div class="modal fade" id="edit-state-modal">
    <div class="modal-dialog modal-dialog-scrollable">
      <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Edit State</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        
        <!-- Modal body -->
          <div class="modal-body">

            <form id="edit-state" method="POST" action="{{ url('admin/edit-state') }}" enctype="multipart/form-data">
               @csrf
            <input type="hidden" name="state_id" id="edit-state-id">
      
            <div class="form-group">
            <label for="exampleInputEmail1">State</label>
            <input type="text" class="form-control" name="state_name" id="edit-state-name" placeholder="Enter state name"  value="" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required" name="profession" data-parsley-maxlength="44">
            </div>
           
          </div> 
          <!-- Modal footer -->
          <div class="modal-footer">
            <button type="submit" class="btn btn-primary" id="edit-state-btn">Edit</button>
          </div>  
        </form>                       
      </div>
    </div>
  </div>

@endsection

@push('scripts')
<!-- <script src="https://cdn.ckeditor.com/4.20.1/standard-all/ckeditor.js"></script> -->
<script type="text/javascript">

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

$('#add-state').parsley();
$('#edit-state').parsley();
// $('input').parsley();
// $('textarea').parsley();

 var table = '';
 

  $("#add-state-modal").on("hidden.bs.modal", function()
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

  $("#edit-state-modal").on("hidden.bs.modal", function()
  {
    $(this).find('.input-images-edit').empty()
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


  // DataTable replaced by Livewire component

  $(document).on('click','.edit-state',function()
  {
    var state_id = $(this).attr('data-id');
    return $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type: "GET",
      url:"{{ url('admin/get-state') }}"+'/'+state_id,
  
      success:function(data)
      {
        if(data.status == true)
        {
          $('#edit-state-id').val(data.data.id);
          $('#edit-state-name').val(data.data.name);
          $('#edit-state-modal').modal( {backdrop: 'static',
          keyboard: false},'toggle');
        }  
      },
    });

  });
</script>
@endpush