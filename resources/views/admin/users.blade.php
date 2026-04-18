@extends('layouts.admin.master')
@section('content')
<!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-4 col-md-3 mb-2">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#add-user-modal"><i class="fa fa-plus"></i>&nbsp;&nbsp;Add Management User
            </div>
             <div class="col-sm-4 col-md-3 mb-2 mr-1 refresh_div" style="display: none;">
                <button type="button" class="btn " id="refresh-btn"><i class="fa fa-refresh"></i>&nbsp;&nbsp;Reset District
            </div>
          <!--<div class="col-sm-6">-->
          <!--  <h1 class="m-0">Users</h1>-->
          <!--</div>-->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <!-- <li class="breadcrumb-item active">Dashboard v2</li> -->
            </ol>
          </div>
        </div>
      </div>
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <livewire:admin.users-table />
      </div>
    </section>
    <!-- /.content -->
    
    <!-- Create User Modal -->
    <div class="modal fade" id="add-user-modal">
    <div class="modal-dialog">
      <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Add District Management User</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        
        <!-- Modal body -->
        <form id="add-user-form">
        <input type="hidden" name="country_code" id="country_code" value="">
        <div class="modal-body">
          <form id="add-user-form">
          <div class="form-group">
          <label for="exampleInputEmail1">First Name</label>
          <input type="text" class="form-control" name="first_name" id="first-name" placeholder="Enter First Name"  value="" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required">
          </div>
          <div class="form-group">
          <label for="exampleInputEmail1">Last Name</label>
          <input type="text" class="form-control" name="last_name" id="last-name" placeholder="Enter Last Name"  value="" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required">
          </div>
          <div class="form-group">
          <label for="exampleInputEmail1">Email</label>
          <input type="text" class="form-control"  id="email" placeholder="Enter Email Id"  value="" required  data-parsley-trigger="focusout" data-parsley-type="email"  data-parsley-required-message="This field is required" name="email">
          </div>
          <div class="form-group">
          <label for="exampleInputEmail1">Mobile Number</label><br>
          <input type="tel" class="form-control" placeholder="Mobile number"  value="" required="" data-parsley-trigger="change"  data-parsley-required-message="This mobile no. field is required" id="mobile_no" data-parsley-pattern="/^([0][1-9]\d{9}$|^[1-9]\d{3,14})$/"  data-parsley-pattern-message="Please enter a valid phone number." name="mobile_no" style="width: 465px;">
          </div>
          <div class="form-group">
          <label for="exampleInputEmail1">District</label>
          <select  class="form-control" name="school" required="" data-parsley-required-message="This field is required">
            <option value="0" disabled selected>Select District</option>
            @foreach($schools as $school)
            <option value="{{$school['id']}}">{{$school['name']}}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label for="exampleInputEmail1">Password</label>
          <input type="password" class="form-control" placeholder="Password" required=""  data-parsley-trigger="change" data-parsley-required-message="This password field is required" data-parsley-pattern="/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[a-zA-Z]).{8,}$/" data-parsley-pattern-message="Password must be 8 character or more and<br><br>Password should contain 1 alphabet(uppercase),1 alphabet(lowercase),<br><br>1 special character and 1 numeric." name="password">
          </div>
        </div>                        
        </form>
        <!-- Modal footer -->
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" id="add-user-btn">Add</button>
        </div>  
      </div>
    </div>
  </div>

  <!-- Change Password Modal -->
  <div class="modal fade" id="change-password-modal">
    <div class="modal-dialog">
      <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Change Password</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        
        <!-- Modal body -->
        <div class="modal-body">
            <form id="change-password-form">
              <input type="hidden" name="" id="member-id" value="">  
              <div class="form-group">
              <label for="exampleInputEmail1">Password</label>
              <input type="text" class="form-control" name="link" id="password" placeholder="Enter Password"  value=""  data-parsley-pattern="/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[a-zA-Z]).{8,}$/" data-parsley-pattern-message="Password must be 8 character or more and<br><br>Password should contain 1 alphabet(uppercase),1 alphabet(lowercase),<br><br>1 special character and 1 numeric." required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required">
              </div>
            </form>
        </div>                        
        <!-- Modal footer -->
        <div class="modal-footer">
          <button type="button" class="btn  btn_save text-white btn-primary" id="change-password-btn">Save <span id="loader" style="display: none;"><i class="fa fa-spinner fa-spin" style="font-size:24px"></i></span></button>
        </div>  
      </div>
    </div>
  </div>

  <div class="modal fade" id="extend-trial-date-modal">
    <div class="modal-dialog">
      <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Extend Trial Date</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        
        <!-- Modal body -->
        <div class="modal-body">
            
            <input type="hidden" name="" id="user-id" value="">  
            <div class="form-group">
                <input type="date" id="trial-date"></input>
            </div>
        </div>                        
        <!-- Modal footer -->
        <div class="modal-footer">
          <button type="button" class="btn  btn_save text-white btn-primary" id="edit-trial-date-btn">Save <span id="due-date-loader" style="display: none;"><i class="fa fa-spinner fa-spin" style="font-size:24px"></i></span></button>
        </div>  
      </div>
    </div>
  </div>

  <!-- Change Email Modal -->
  <div class="modal fade" id="change-email-modal">
    <div class="modal-dialog">
      <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Change Email</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        
        <!-- Modal body -->
        <div class="modal-body">
            <form id="change-email-form">
              <input type="hidden" name="member_id" id="member-id-email" value="">  
              <div class="form-group">
              <label for="exampleInputEmail1">Email</label>
              <input type="text" class="form-control" name="email" id="change-email" placeholder="Enter Email"  value=""  data-parsley-type="email"  required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required">
              </div>
            </form>
        </div>                        
        <!-- Modal footer -->
        <div class="modal-footer">
          <button type="button" class="btn  btn_save text-white btn-primary" id="change-email-btn">Save <span id="loader" style="display: none;"><i class="fa fa-spinner fa-spin" style="font-size:24px"></i></span></button>
        </div>  
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script type="text/javascript">
  $(function ()
  {
    var Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000
    });

    var input = document.querySelector("#mobile_no");
    if(input) {
      $('#country_code').val('+1');
      var iti = window.intlTelInput(input, {});
      input.addEventListener("countrychange",function() {
        var country_code = iti.getSelectedCountryData().dialCode;
        $('#country_code').val('+'+country_code);
      });
    }

    $('#add-user-form').parsley();

    $('#add-user-btn').on('click',function()
    {
      $('#add-user-form').parsley().validate();
        if($('#add-user-form').parsley().isValid())
        {
          resetErrors();
          var form_data = $('#add-user-form').serialize();
          $.ajax({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            method:"POST",
            url:"{{url('admin/add-user')}}",
            data: form_data,
            success: function(data)
            {
              if(data.status == true)
              {
                $('#add-user-modal').modal('toggle');
                Toast.fire({ icon: 'success', title: data.message });
                Livewire.dispatch('refreshTable');
              }
            },
            error: function (response)
            {
              $.each(response.responseJSON.errors, function(i, v) {
                var msg = '<label class="error" for="'+i+'">'+v+'</label>';
                $('input[name="' + i + '"], select[name="' + i + '"]').addClass('inputTxtError').after(msg);
              });
            }
          });
        }
    });

    function resetErrors() {
      $('form input, form select').removeClass('inputTxtError');
      $('label.error').remove();
    }

    $('#add-user-modal').on('hidden.bs.modal', function (e)
    {
      $(this).find("input,textarea,select").val('').removeClass('parsley-error').removeClass('parsley-success').end()
        .find('.parsley-required').text('').end()
        .find('.parsley-type').remove().end()
        .find('.parsley-pattern').remove().end()
        .find('.error').remove().end();
    });

    $(document).on('click','.change_password',function() {
      $('#member-id').val($(this).attr('data-id'));
    });

    $(document).on('click','.change_email',function() {
      $('#member-id-email').val($(this).attr('data-id'));
    });

    $('#change-password-form').parsley();
    $(document).on('click','#change-password-btn',function()
    {
        $('#change-password-form').parsley().validate();
        if ($('#change-password-form').parsley().isValid())
        {
          $(this).prop('disabled',true);
          $.ajax({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            method:"POST",
            url:"{{url('admin/change-user-password')}}",
            data: { member_id : $('#member-id').val(), password : $('#password').val() },
            success: function(data)
            {
              if(data.status == true) {
                Toast.fire({ icon: 'success', title: data.message });
                $('#change-password-modal').modal('toggle');
                $('#loader').hide();
              } else {
                $(this).prop('disabled',false);
                Toast.fire({ icon: 'error', title: data.message });
              }
            }
          });
        }
    });

    $('#change-email-form').parsley();
    $(document).on('click','#change-email-btn',function()
    {
        $('#change-email-form').parsley().validate();
        if ($('#change-email-form').parsley().isValid())
        {
          resetErrors();
          var form_data = $('#change-email-form').serialize();
          $(this).prop('disabled',true);
          $.ajax({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            method:"POST",
            url:"{{url('admin/change-user-email')}}",
            data: form_data,
            success: function(data)
            {
              if(data.status == true) {
                Toast.fire({ icon: 'success', title: data.message });
                $('#change-email-modal').modal('toggle');
                window.location.reload();
              } else {
                $(this).prop('disabled',false);
                Toast.fire({ icon: 'error', title: data.message });
              }
            },
            error: function (response)
            {
              $.each(response.responseJSON.errors, function(i, v) {
                var msg = '<label class="error" for="'+i+'">'+v+'</label>';
                $('input[name="' + i + '"], select[name="' + i + '"]').addClass('inputTxtError').after(msg);
              });
              $('#change-email-btn').prop('disabled',false);
            }
          });
        }
    });

    $("#change-password-modal").on("hidden.bs.modal", function() {
        $(this).find("input[type=text]").val('').removeClass('parsley-error').end().find('.parsley-required').text('').end();
        $(this).find("ul li").empty().end();
        $('#member-id').val('');
        $('#change-password-btn').prop('disabled',false);
    });

    $("#change-email-modal").on("hidden.bs.modal", function() {
        $(this).find("input[type=text]").val('').removeClass('parsley-error').end().find('.parsley-required').text('').end().find('.error').remove().end();
        $(this).find("ul li").empty().end();
        $('#member-id-email').val('');
        $('#change-email-btn').prop('disabled',false);
    });

    $("#extend-trial-date-modal").on("hidden.bs.modal", function() {
        $('#user-id').val('');
        $('#edit-trial-date-btn').prop('disabled',false);
    });

    $(document).on('click','.extend_trial_date',function() {
      $('#user-id').val($(this).attr('data-id'));
    });

    $(document).on('click','#edit-trial-date-btn',function()
    {
          $(this).prop('disabled',true);
          $.ajax({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            method:"POST",
            url:"{{url('admin/edit-trial-date')}}",
            data: { user_id : $('#user-id').val(), trial_date : $('#trial-date').val() },
            success: function(data)
            {
              if(data.status == true) {
                Toast.fire({ icon: 'success', title: data.message });
                $('#extend-trial-date-modal').modal('toggle');
              } else {
                $('#edit-trial-date-btn').prop('disabled',false);
                Toast.fire({ icon: 'error', title: data.message });
              }
            }
          });
    });
  });
</script>
@endpush
