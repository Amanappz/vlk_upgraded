@extends('layouts.admin.master')
@section('content')
<!-- Content Header (Page header) -->

    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-4 col-md-3 mb-2">
            <button type="button" class="btn btn-primary btn-block" data-toggle="modal" data-target="#add-school-modal"><i class="fa fa-plus"></i>&nbsp;&nbsp;Add District
          </div>
          <input type="hidden" name="" id="school-id">
        </div>
      </div>
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Info boxes -->
        <livewire:admin.schools-table />
      </div>
  </section>
<!-- /.content -->

<!-- Create Folder Modal -->
  <div class="modal fade" id="add-school-modal">
    <div class="modal-dialog">
      <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Add District</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        
        <!-- Modal body -->
        <div class="modal-body">

          <div class="form-group">
          <label for="exampleInputEmail1">District name</label>
          <input type="text" class="form-control" name="school_name" id="school-name" placeholder="Enter District Name"  value="" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required">
          </div>
          <div class="form-group">
          <label for="exampleInputEmail1">Address</label>
          <textarea  class="form-control" id="address" placeholder="Enter Address"  value="" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required"></textarea>
          </div>
          <div class="form-group">
          <label for="exampleInputEmail1">Email Id</label>
          <input type="text" class="form-control"  id="email-id" placeholder="Enter Email Id"  value="" required  data-parsley-trigger="focusout" data-parsley-type="email"  data-parsley-required-message="This field is required">
          </div>
          <div class="form-group">
          <label for="exampleInputEmail1">Contact Person Name</label>
          <input type="text" class="form-control"  id="contact-person-name" placeholder="Enter Person name"  value="" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required">
          </div>
          <div class="form-group">
          <label for="exampleInputEmail1">Contact Number</label>
          <input type="text" class="form-control"  id="contact-number" placeholder="Enter Contact number"  value="" required  data-parsley-trigger="focusout" data-parsley-type="digits"data-parsley-minlength="10" data-parsley-maxlength="10" data-parsley-required-message="This field is required">
          </div>
          <div class="form-group">
          <label for="exampleInputEmail1">Number of Users</label>
          <input type="digits" min="1" data-parsley-validation-threshold="1" class="form-control"  id="no-of-users" placeholder="Enter number of users"  value="" required  data-parsley-trigger="focusout" data-parsley-type="digits" data-parsley-required-message="This field is required">
          </div>
        </div>                        
        <!-- Modal footer -->
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" id="add-school-btn">Add</button>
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

$('#add-school-btn').on('click',function()
{
    var isValid = true;
    $('#add-school-modal input').each( function() {
     if ($(this).parsley().validate() !== true) { isValid = false; }
    });
    $('#add-school-modal textarea').each( function() {
     if ($(this).parsley().validate() !== true) { isValid = false; }
    });

    if(isValid)
    {
      $.ajax({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        method:"POST",
        url:"{{url('admin/add-school')}}",
        data : {
          school_id : $('#school-id').val(),
          school_name : $('#school-name').val(),
          address   : $('#address').val(),
          email_id : $('#email-id').val(),
          contact_person_name : $('#contact-person-name').val(),
          contact_number : $('#contact-number').val(),
          no_of_users : $('#no-of-users').val(),
        },
        success: function(data) {
          if(data.status == true) {
            $('#add-school-modal').modal('toggle');
            Toast.fire({ icon: 'success', title: data.message });
            Livewire.dispatch('refreshTable');
          } else {
            Toast.fire({ icon: 'error', title: data.message });
          }
        }
      });
    }
});

  $("#add-school-modal").on("hidden.bs.modal", function()
  {
    $(this).find("input[type=text]").val('').removeClass('parsley-error').removeClass('parsley-success').end()
    .find("textarea").val('').removeClass('parsley-error').removeClass('parsley-success').end()
    .find("input[type=digits]").val('').removeClass('parsley-error').removeClass('parsley-success').end()
    .find('.parsley-required').text('').end();
    $('#school-id').val('');
  });

$(document).on('click','.edit-school',function()
{
  $('#school-id').val($(this).attr('data-id'));
  $('#school-name').val($(this).attr('data-school-name'));
  $('#address').val($(this).attr('data-address'));
  $('#email-id').val($(this).attr('data-email-id'));
  $('#contact-person-name').val($(this).attr('data-contact-person-name'));
  $('#contact-number').val($(this).attr('data-contact-number'));
  $('#no-of-users').val($(this).attr('data-no-of-users'));
  $('#add-school-modal').modal('toggle');
});

$(document).on('click','.regenerate-code',function()
{
  $.ajax({
    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
    method:"POST",
    url:"{{url('admin/regenerate-code')}}",
    data : { school_id : $(this).attr('data-id') },
    success: function(data) {
      if(data.status == true) {
        Toast.fire({ icon: 'success', title: data.message });
        Livewire.dispatch('refreshTable');
      } else {
        Toast.fire({ icon: 'error', title: data.message });
      }
    }
  });
});

$(document).on('click','.update-school-status', function ()
{
  var school_id = $(this).attr('data-id');
  if($(this).prop("checked") == true) { updateStatusSchool(school_id,'active'); }
  else if($(this).prop("checked") == false) { updateStatusSchool(school_id,'inactive'); }
});

function updateStatusSchool(school_id,status)
{
    $.ajax({
    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
    method:"POST",
    url:"{{url('admin/update-school-status')}}",
    data : { school_id : school_id, status : status },
    success: function(data) {
        Livewire.dispatch('refreshTable');
        if(data.status == true) { Toast.fire({ icon: 'success', title: data.message }); }
        else { Toast.fire({ icon: 'error', title: data.message }); }
    }
    });
}

$(document).on('click','.delete-school', function ()
{
  var school_id = $(this).attr('data-id');
  Swal.fire({
      title: 'Are you sure?', text: "You won't be able to revert this", icon: 'warning',
      showCancelButton: true, confirmButtonColor: '#3085d6', cancelButtonColor: '#d33', confirmButtonText: 'Yes, delete it!'
      }).then((result) => {
        if (result.isConfirmed) {
          $.ajax({
          headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
          method:"POST",
          url:"{{url('admin/delete-school')}}",
          data : { school_id : school_id },
          success: function(data) {
              Livewire.dispatch('refreshTable');
              if(data.status == true) { Toast.fire({ icon: 'success', title: data.message }); }
              else { Toast.fire({ icon: 'error', title: data.message }); }
          }
          });
        }
      })
});

</script>
@endpush