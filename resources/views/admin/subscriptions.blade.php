@extends('layouts.admin.master')
@section('content')
<!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Subscriptions</h1>
          </div>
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
  <section class="subscription_plan py-5">
    <div class="container">
        <div class="row justify-content-around">
          <input type="hidden" name="" id="plan-id" value="">
            <!-- <div class="col-12">
                <h2 class="subscription_main_heading">Our Subscription</h2>
            </div> -->
            @if($subscription_plans)
            @foreach($subscription_plans as $plan)
            <div class="col-lg-5 col-xl-4 col-md-6 col-sm-9 pb-5">
              <div class="subscription_card_shadow active">
                    <div class="card subscription_card">
                        <div class="card-header subscription_card_header">
                            {{$plan['name']}}
                        </div>
                        <div class="card-body subscription_card_body">
                            <div class="subscription_admin_icon new_custom_checkbox">
                                <div class="switches mt-2">
                                    <div>
                                      @php
                                      if($plan['status'] == 'active')
                                      {
                                        $checked = 'checked';
                                      }
                                      else
                                      {
                                        $checked = '';
                                      }
                                      @endphp
                                        <input type="checkbox" name="plan_status_checkbox" id="{{$plan['id']}}" class="plan_status" {{$checked}} data-id="{{$plan['id']}}">
                                        <label for="{{$plan['id']}}" >
                                            <span></span>
                                        </label>
                                    </div>
                                </div>
                                <div class="subscription_edit">
                                  <img loading="lazy" src="{{asset('assets/dist/img/admin/edit.png')}}" class="img-fluid edit_plan" alt="" data-toggle="modal" data-target="#edit-subscription-plan-modal" data-id="{{$plan['id']}}" data-plan-name="{{$plan['name']}}" data-plan-price="{{$plan['price']}}">
                                </div>
                            </div>
                            @if($plan['plan_type'] == 'monthly')
                            <div class="subscription_card_icon">
                                <img loading="lazy" src="{{asset('assets/dist/img/admin/rocket.png')}}" class="img-fluid" />
                            </div>
                            @else
                             <div class="subscription_card_icon">
                                <img loading="lazy" src="{{asset('assets/dist/img/admin/diamond.png')}}" class="img-fluid" />
                            </div>
                            @endif
                            <div class="subscription_sub_text">from</div>
                            @if($plan['plan_type'] == 'monthly')
                            <div class="subscription_sup_text"><span>${{$plan['price']}}</span><span>/Mo</span></div>
                            @else
                            <div class="subscription_sup_text"><span>${{$plan['price']}}</span><span>/yr</span></div>
                            @endif
                            <div class="subscription_sub_text pb-4">Per account</div>
                            <!-- <button class="btn btn-block subscription_card_button">Get it now</button> -->
                        </div>
                    </div>
              </div>
            </div>
            @endforeach
            @else
            <div>Subscription Plans not found.</div>
            @endif
        </div>
    </div>
  </section>
  <!-- /.content -->

    
  <!-- Edit file Name Modal -->
  <div class="modal fade" id="edit-subscription-plan-modal">
    <div class="modal-dialog">
      <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Edit Plan</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        
        <!-- Modal body -->
        <div class="modal-body">

          <div class="form-group">
          <label for="exampleInputEmail1">Plan Name</label>
          <input type="text" class="form-control" name="plan_name" id="plan-name" placeholder="Enter Plan name"  value="" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required">
          </div>
          <div class="form-group">
          <label for="exampleInputEmail1">Plan Price</label>
          <input type="text" class="form-control" name="plan_price" id="plan-price" placeholder="Enter Plan price"  value="" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required" data-parsley-type="number" data-parsley-pattern="/^[0-9]+(?:\.[0-9]{1,2})?$/"  data-parsley-pattern-message="Price can't have more than 2 decimal places"  data-parsley-type-message="Price should be digits." >
          </div>
        </div>                        
        <!-- Modal footer -->
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" id="update-plan-btn">Update</button>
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
  var isValid;
  $('input').parsley();
  $(document).on('click','#update-plan-btn',function () 
  {
    var isValid = true;
    $('#edit-subscription-plan-modal input').each( function() 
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
        url:"{{url('admin/edit-subscription-plan')}}",
        data : 
        { 
          plan_id :  $('#plan-id').val(),
          plan_name  :  $('#plan-name').val(),
          plan_price  :  $('#plan-price').val(),
        },
        success: function(data) 
        {
          if(data.status == true)
          {
            $('#edit-subscription-plan-modal').modal('toggle');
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

  function updatePlanStatus(plan_id,status)
  {
    $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    method:"POST",
    url:"{{url('admin/update-plan-status')}}",
    data : 
    { 
      plan_id :  plan_id,
      plan_status  :  status,
    },
    success: function(data) 
    {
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

  $('.plan_status').click(function()
  {
    if($(this).prop("checked") == true)
    {
      updatePlanStatus($(this).attr('data-id'),'active');
    }
    else if($(this).prop("checked") == false)
    {
      updatePlanStatus($(this).attr('data-id'),'inactive');
    }
  });

  $('.edit_plan').click(function()
  {
    $('#plan-id').val($(this).attr('data-id'));
    $('#plan-name').val($(this).attr('data-plan-name'));
    $('#plan-price').val($(this).attr('data-plan-price'));
  });

  $("#edit-subscription-plan-modal").on("hidden.bs.modal", function()
  {
    $(this).find("input[type=text]")
    .val('')
    .removeClass('parsley-error')
    .end()
    .find('.parsley-required').text('')
    .end()
    .find('.parsley-type').text('')
    .end()
    .find('.parsley-pattern').text('')
    .end();
    $('#plan-id').val('');
  });
</script>
@endpush