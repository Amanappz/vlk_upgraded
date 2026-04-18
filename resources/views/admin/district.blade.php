@extends('layouts.admin.master')
@section('content')
<!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-4 col-md-3 mb-2">
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#add-district-modal"><i class="fa fa-plus"></i>&nbsp;&nbsp;Add School
          </div>
          <!-- <div class="col-sm-6">
            <h1 class="m-0">Users</h1>
          </div> -->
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

        <!-- Info boxes -->
        <livewire:admin.districts-table />
      </div>
    </section>
    <!-- /.content -->

  <!-- Create User Modal -->
  <div class="modal fade" id="add-district-modal">
    <div class="modal-dialog">
      <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Add School</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        
        <!-- Modal body -->
        <form id="add-district-form">
        <div class="modal-body">
          <div class="form-group">
            <label for="exampleInputEmail1">District</label>
            <select  class="form-control" name="district" required="" data-parsley-required-message="This field is required" id="district">
              <option value="" disabled selected>Select District</option>
              @foreach($districts as $district)
              <option value="{{$district['id']}}">{{$district['name']}}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
          <input type="hidden" name="district_id" id="district-id">
          <label for="exampleInputEmail1">School Name</label>
          <input type="text" class="form-control" name="district_name" id="district-name" placeholder="Enter School Name"  value="" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required">
          </div>
          <div class="form-group">
          <label for="exampleInputEmail1">Address</label>
          <textarea  class="form-control" id="address" name="address" placeholder="Enter Address"  value="" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required"></textarea>
          </div>
        </div>                        
        </form>
        <!-- Modal footer -->
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" id="add-district-btn">Add</button>
        </div>  
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script type="text/javascript">
  $(function () 
  {
    var table = '';
    var Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000
    });

  // DataTable replaced by Livewire component


$('#add-district-form').parsley();

$('#add-district-btn').on('click',function()
{
  $('#add-district-form').parsley().validate();
    

    if($('#add-district-form').parsley().isValid())
    {
      resetErrors();
      var form_data = $('#add-district-form').serialize();
      console.log(form_data);
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        method:"POST",
        url:"{{url('admin/add-district')}}",
        data: form_data,
        success: function(data) 
        {
          if(data.status == true)
          {
            $('#add-district-modal').modal('toggle');
            Toast.fire({
              icon: 'success',
              title: data.message
              })
            Livewire.dispatch('refreshTable');
            // table.draw();
          }
        },
        error: function (response) 
        {
          $.each(response.responseJSON.errors, function(i, v) {
          console.log(i + " => " + v);
          var msg = '<label class="error" for="'+i+'">'+v+'</label>';
          $('input[name="' + i + '"], select[name="' + i + '"]').addClass('inputTxtError').after(msg);
                  });
          var keys = Object.keys(response);
          $('input[name="'+keys[0]+'"]').focus();
        }
      });    
    }
});

  function resetErrors() 
  {
    $('form input, form select').removeClass('inputTxtError');
    $('label.error').remove();
  }

  $(document).on('click','.edit-district',function()
  {
    $('#district-id').val($(this).attr('data-id'));
    $('#district-name').val($(this).attr('data-district-name'));
    $('#district').val($(this).attr('data-district-id'));
    $('#address').val($(this).attr('data-address'));
    $('#add-district-modal').modal('toggle');
  });

  $(document).on('click','.delete-district', function ()
  {
      var district_id = $(this).attr('data-id');  
      Swal.fire({
          title: 'Are you sure?',
          text: "You won't be able to revert this",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Yes, delete it!'
          }).then((result) => 
          {
            if (result.isConfirmed) 
            {
              $.ajax({
              headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              },
              method:"POST",
              url:"{{url('admin/delete-district')}}",
              data : 
              {
                district_id : district_id,
              },
              success: function(data) 
              {
                $('[data-toggle="tooltip"]').tooltip('dispose');
                Livewire.dispatch('refreshTable');
                if(data.status == true)
                {
                  Toast.fire({
                  icon: 'success',
                  title: data.message
                  })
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
          })
  });

  $('#add-district-modal').on('hidden.bs.modal', function (e) {
    $(this)
    .find("input,textarea")
    .val('')
    .removeClass('parsley-error')
    .removeClass('parsley-success')
    .end()
    .find('.parsley-required').text('')
    .end()
    .find('.parsley-type').remove()
    .end()
    .find('.parsley-pattern').remove()
    .end()
    .find('.error').remove()
    .end();
    $('#district-id').val('');
    $('#district').val('');
    $('#address').val('');
  }) 

  $(document).on('click','.update-district-status', function ()
  {
    var district_id = $(this).attr('data-id');  
    if($(this).prop("checked") == true)
    {
      updateStatusDistrict(district_id,'active');
    }
    else if($(this).prop("checked") == false)
    {
      updateStatusDistrict(district_id,'inactive');
    }
  });

  function updateStatusDistrict(district_id,status)
  {
      $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      method:"POST",
      url:"{{url('admin/update-district-status')}}",
      data : 
      {
          school_id : district_id,
          status : status
      },
      success: function(data) {
          $('[data-toggle="tooltip"]').tooltip('dispose');
          Livewire.dispatch('refreshTable');
          if(data.status == true)
          {
            Toast.fire({
            icon: 'success',
            title: data.message
            })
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
</script>
@endpush