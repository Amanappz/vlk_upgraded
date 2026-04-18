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
        <div class="row mb-4">
          <div class="col-sm-3">
            <h1 class="m-0">Teacher's Classes</h1>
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
        <livewire:admin.switch-classes-table />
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


  // DataTable replaced by Livewire component


  $(document).on('click','.switch-teacher', function()
  {
      Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, switch it!'
        }).then((result) => {
        if (result.isConfirmed) 
        {
            return $.ajax({
            headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "POST",
            url:"{{ url('admin/switch-teacher') }}",
            data:
            {
              switch_id :  $(this).attr('data-id'),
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