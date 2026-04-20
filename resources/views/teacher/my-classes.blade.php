@extends('layouts.teacher')
@section('teacher-content')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/dist/css/admin/adminlte.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/dist/css/main.css') }}">
<link rel="stylesheet" href="{{ asset('assets/dist/css/custom.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/toastr/toastr.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/dist/css/parsley.css') }}">
@endpush

<input type="hidden" name="" id="teacher-id" value="{{Auth::user()->id}}">
<input type="hidden" name="" id="class-id" value="">
<input type="hidden" name="" id="class-quiz-id" value="">
<input type="hidden" name="" id="grade-id" value="">
<input type="hidden" name="" id="subject-id" value="">
<input type="hidden" name="" id="current-tab" value="">
<section class="pb-5 pt-3 py-sm-5 mt-md-3 mt-lg-4">
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="border_right_grey pr-3 h-100">
                    <div id="accordion" class="my_class_accordian">
                        <div class="card">
                            <div class="card-header" id="headingOne">
                                <div class="row mx-0 align-items-center">
                                    <div class="col-md-8 col-sm-7 col-8 px-0">
                                        <h5 class="mb-0">
                                            <button class="btn" data-toggle="collapse"
                                                data-target="#collapseOne" aria-expanded="true"
                                                aria-controls="collapseOne">
                                                My Classes
                                            </button>
                                        </h5>
                                    </div>
                                    <div class="col-md-4 col-sm-5 col-4 pr-0">
                                        <div class="w-100 text-right">
                                            <i class="fa fa-plus mr-2 mr-lg-3" aria-hidden="true" data-toggle="modal" data-target="#add-new-class-modal"></i>
                                            <button class="btn" data-toggle="collapse"
                                                data-target="#collapseOne" aria-expanded="true"
                                                aria-controls="collapseOne">
                                                <i class="fa fa-angle-up toggler" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div id="collapseOne" class="collapse show" aria-labelledby="headingOne"
                                data-parent="#accordion">
                                <div class="card-body" id="my-classes-section">

                                </div>
                            </div>
                        </div>

                        <div class="card mt-3">
                            <div class="card-header" id="headingTwo">
                                <div class="row mx-0 align-items-center">
                                    <div class="col-md-8 col-sm-7 col-8 px-0">
                                        <h5 class="mb-0">
                                            <button class="btn" data-toggle="collapse"
                                                data-target="#collapseTwo" aria-expanded="false"
                                                aria-controls="collapseTwo">
                                                Archived Classes
                                            </button>
                                        </h5>
                                    </div>
                                    <div class="col-md-4 col-sm-5 col-4 pr-0">
                                        <div class="w-100 text-right">
                                            <button class="btn" data-toggle="collapse"
                                                data-target="#collapseTwo" aria-expanded="false"
                                                aria-controls="collapseTwo">
                                                <i class="fa fa-angle-up toggler" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo"
                                data-parent="#accordion">
                                <div class="card-body" id="archived-classes-section">

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-12 col-lg-6 col-xl-7 mt-5 mt-lg-0 order-md-3 order-lg-2">
                <h2 class="trend_heading_3 mb-2" id="class-name"></h2>
                <span class="green_text_4 pr-4 border_right_1 class_tab" id="due-assignments-tab">Due assignments</span>
                <span class="dark_text_2 pr-4 border_right_1 class_tab" id="no-due-date-tab">No due date</span>
                <span class="dark_text_2 pr-4 class_tab border_right_1" id="class-members-tab">Class members</span>
                <span class="dark_text_2 pr-3 class_tab border_right_1" id="class-quizzes-tab">Quizzes</span>
                <span class="dark_text_2 pr-2 class_tab " id="class-files-tab">Files</span>

                <div class="py-5">
                    <div class="alert alert-info note-text" id="restore-div" style="display: none;"><i class="fa fa-exclamation-circle" aria-hidden="true"></i>  &nbsp;Restore this archived class to start using it again.  &nbsp; &nbsp;<b><a href="#" id="restore-class" class="class_action_btn" data-btn-type="restore-class">Restore class</a></b></div>
                    <div class="table-responsive" id="tab-content-div">

                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-2 text-center mt-3 mt-md-0 order-md-2 order-lg-3">

                <button type="button" class="btn green_btn_hallow px-5 px-md-3 px-lg-4 d-lg-block mt-3 ml-2" id="class-option" data-toggle="modal" data-target="#class-option-modal">
                    Class Option
                </button>
                <button type="button" class="btn green_btn text-white px-5 px-md-3 px-lg-4 d-lg-block mt-3 ml-2" data-toggle="modal" data-target="#join-request">
                    <span class="px-1 ml-1"> Join Request<span>
                </button>

            </div>
        </div>
    </div>

</section>
 <!---------------------------- Add new class Modal ---------------------------------------------->

<div class="modal fade bd-example-modal-lg" id="add-new-class-modal" tabindex="-1" role="dialog" aria-labelledby="addNewClass" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content py-5 px-5">
                <h3 class="changepaswordHeading">Add a new class</h3>

                <form class="form-group py-4 login_form personal_info" id="add-new-class-form">

                    <div class="row">
                        <div class="col-sm-12 col-md-6 form-group">
                            <label>Name</label>
                            <input type="text" class="form-control first_name bg-white" placeholder="Enter Class Name" required="" data-parsley-required-message="This field is required"  name="name" id="name">
                        </div>

                        <div class="col-sm-12 col-md-6 form-group mt-3 mt-md-0">
                            <label>Description</label>
                            <input type="text" class="form-control last_name bg-white"
                                placeholder="Type Your Description" required="" data-parsley-required-message="This field is required" name="description" id="description">
                        </div>
                    </div>
                    <div class="row align-items-center mt-3">
                        <div class="col-12 col-sm-12 col-md-6 form-group">
                            <label>Grade Level</label>
                            <select class="form-control custom_select_box" required="" data-parsley-required-message="This field is required" name="grade" id="grade">
                                <option value="">Grade</option>
                                @foreach($grades as $grade)
                                <option value="{{$grade['id']}}">{{$grade['name']}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-sm-12 col-md-6 form-group mt-3 mt-md-0">
                            <label>Subject</label>
                            <select class="form-control custom_select_box" required="" data-parsley-required-message="This field is required" name="subject" id="subject">
                                <option value="">Subject</option>
                                @foreach($subjects as $subject)
                                <option value="{{$subject['id']}}">{{$subject['name']}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-sm-12 col-md-12 col-lg-6">
                            <label>Student Class Code</label>
                            <div class="d-flex align-items-center">
                                <div class="answer-check custom-control custom-radio">
                                    <input class="custom-control-input" type="radio" name="class_type"
                                        id="answerRadios1" value="classic" required="" data-parsley-errors-container="#radio-btn-error" data-parsley-required-message="This field is required" checked>
                                    <label class="custom-control-label" for="answerRadios1">
                                        Classic
                                    </label>
                                </div>
                                <div class="answer-check custom-control custom-radio ml-4">
                                    <input class="custom-control-input" type="radio" name="class_type"
                                        id="answerRadios2" value="open" data-parsley-errors-container="#radio-btn-error" data-parsley-required-message="This field is required">
                                    <label class="custom-control-label" for="answerRadios2">
                                        Open
                                    </label>
                                </div>
                            </div>
                            <div id="radio-btn-error"></div>
                        </div>
                    </div>

                    <div class="modal-footer pb-0 border-0">
                        <button type="button" class="btn cancelPassword h_50 px-5 mt-2 ml-2" data-dismiss="modal">Cancel</button>
                        <button type="button" class="changePassSubmit btn btn_save text-white green_btn h_50 mt-2 ml-2 px-5" id="create-class-btn">Create class <i class="fa fa-spinner fa-spin" style="display: none;" id="create-class-loader"></i></button>
                      </div>
                </form>
            </div>
        </div>
</div>

<!----------------------------- End new class Modal ---------------------------------------------->

<!------------------------------ Class Option Modal ----------------------------------------------->

<div class="modal" id="class-option-modal">
        <div class="modal-dialog modal-lg">
            <div class="modal-content p-md-2">

                <!-- Modal Header -->
                <div class="modal-header justify-content-md-between py-3 flex-wrap">
                    <h5 class="modal-title text-center font-weight-bold mb-2 mb-md-0">Class Option</h5>
                    <div>
                        <button type="button" class="btn-outline-customOne py-1 px-5 mr-3 border_radius_5"  data-dismiss="modal">Cancel</button>
                        <button type="button" class="btn-custom py-1 px-5 border_radius_5" id="edit-class-btn" >Save <i class="fa fa-spinner fa-spin" style="display: none;" id="edit-class-loader"></i></button>
                    </div>
                </div>

                <!-- Modal body -->
                <div class="modal-body">
                    <div class="class_option_form">
                        <form id="edit-class-form">
                            <div class="form-row">
                              <div class="col-lg-3 mb-4">
                                <label for="grade">Name</label>
                                <input type="text"  class="form-control" placeholder="Enter Class Name" required="" data-parsley-required-message="This field is required"  name="name" id="class_name">
                              </div>
                              <div class="col-lg-5 mb-4">
                                <label for="descriptioin">Description</label>
                                <input type="text" class="form-control" placeholder="Type Your Description" required="" data-parsley-required-message="This field is required" name="description" id="class_description">
                              </div>
                            </div>
                            <div class="form-row">
                              <div class="col-lg-3 mb-4">
                                <label for="gradeSecond">Grade Level</label>
                                <select class="custom-select"  required="" data-parsley-required-message="This field is required" name="grade" id="class_grade">

                                  </select>
                              </div>
                              <div class="col-lg-5 mb-4">
                                <label for="subject">Subject</label>
                                <select class="custom-select" required="" data-parsley-required-message="This field is required" name="subject" id="class_subject">

                                  </select>
                              </div>
                            </div>
                            <div class="classType mb-2">
                                <span class="font-weight-bold">Student Class Code : </span><span class="text-muted" id="student-class-code"></span>
                            </div>

                            <div class="classCode_wrapper mb-4">
                                <div class="class_code mb-2 heading">Class Code</div>
                                <span class="text-muted" id="class-code"></span> <button type="button" class="btn-outline-custom py-1 px-4 mx-3 border_radius_5" id="generate-code-btn">Generate new code</button>
                            </div>

                            <div class="class_action">
                                <div class="mb-2 heading">
                                    Archive or Delete Class
                                </div>
                                <button type="button" class="btn-outline-custom py-1 px-4 mr-3 border_radius_5 class_action_btn" data-btn-type="archive">Archive class</button>
                                <button type="button" class="btn-customTwo py-1 px-4 mr-3 border_radius_5 class_action_btn" data-btn-type="delete">Delete class</button>
                            </div>
                          </form>
                    </div>
                </div>
            </div>
        </div>
</div>

<!-- Modal -->
<div class="modal fade" id="join-request" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog mt-5" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">
            <b>Invite your students!</b>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
        </h5>
      </div>
      <div class="modal-body text-center">
        Share your class code to allow students to join your class:
        <h2 id="join-request-code"></h2>
      </div>
    </div>
  </div>
</div>
<!------------------------------ End Class Option Modal ------------------------------------------->

<!-- Add Link Modal -->
  <div class="modal fade" id="add-quiz-code-modal">
    <div class="modal-dialog">
      <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Add Quiz Code</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>

        <!-- Modal body -->
        <div class="modal-body">

          <div class="form-group">
          <label for="exampleInputEmail1">Code</label>
          <input type="text" class="form-control" name="link" id="quiz-code" placeholder="Enter Code"  value="" data-parsley-type="digits" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required">
          </div>
        </div>
        <!-- Modal footer -->
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" id="add-quiz-code-btn">ADD</button>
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
          <button type="button" class="btn  btn_save text-white green_btn" id="change-password-btn">Save <span id="loader" style="display: none;"><i class="fa fa-spinner fa-spin" style="font-size:24px"></i></span></button>
        </div>
      </div>
    </div>
  </div>


<div class="modal fade" id="edit-due-date-modal">
    <div class="modal-dialog">
      <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Due Date</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>

        <!-- Modal body -->
        <div class="modal-body">

            <input type="hidden" name="" id="assignment-id" value="">
            <div class="form-group">
                <input type="date" id="due-date"></input>
            </div>
        </div>
        <!-- Modal footer -->
        <div class="modal-footer">
          <button type="button" class="btn  btn_save text-white green_btn" id="edit-due-date-btn">Save <span id="due-date-loader" style="display: none;"><i class="fa fa-spinner fa-spin" style="font-size:24px"></i></span></button>
        </div>
      </div>
    </div>
  </div>



@endsection

@push('scripts')
<script src="{{ asset('assets/dist/js/jquery-3.2.1.min.js') }}"></script>
<script src="{{ asset('assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/plugins/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="{{ asset('assets/plugins/toastr/toastr.min.js') }}"></script>
<script src="{{ asset('assets/dist/js/parsley.js') }}"></script>
<script type="text/javascript">

function setDueDate()
{
    var dtToday = new Date();

    var month = dtToday.getMonth() + 1;
    var day = dtToday.getDate();
    var year = dtToday.getFullYear();
    if(month < 10)
        month = '0' + month.toString();
    if(day < 10)
        day = '0' + day.toString();

    var maxDate = year + '-' + month + '-' + day;

    $('#due-date').attr('min', maxDate);
    $('#due-date').val(maxDate);
}


var grades = [];
var subjects = [];
var teacher_id = $('#teacher-id').val();
var my_classes_detail = [];
renderMyClasses(teacher_id);

var Toast = Swal.mixin({
    toast: true,
    position: 'top',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
});


function renderClassOptionContent(class_id)
{
    $('#class_grade').empty();
    $('#class_subject').empty();
    $(my_classes_detail).each(function(key,value)
    {
       if(value.id == class_id)
       {
            $(@json($grades)).each(function(key,grade)
            {
                if(grade.id == value.grade_id)
                {
                    var grade_selected = 'selected';
                }
                var grade_option = '<option value='+grade.id+' '+grade_selected+'>' +grade.name+'</option>' ;
                $('#class_grade').append(grade_option);
            });
            $(@json($subjects)).each(function(key,subject)
            {
                if(subject.id == value.subject_id)
                {
                    var subject_selected = 'selected';
                }
                var subject_option = '<option value='+subject.id+' '+subject_selected+'>'+subject.name+'</option>' ;
                $('#class_subject').append(subject_option);
            });
            $('#class_name').val(value.name);
            $('#class_description').val(value.description);
            $('#student-class-code').text(value.class_type);
            $('#class-code').text(value.class_code);
            $('#join-request-code').text(value.class_code);
       }
    });
}

function getClassCode(length)
{
    var current_time = new Date();
    var mili_seconds = current_time.getMilliseconds();
    var randomChars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789'+mili_seconds;
    var result = '';
    for ( var i = 0; i < length; i++ ) {
        result += randomChars.charAt(Math.floor(Math.random() * randomChars.length));
    }
    return result;

}

function renderMyClasses(techer_id)
{
    $('#my-classes-section').empty();
    $('#archived-classes-section').empty();
    return $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type: "GET",
    url:"{{ url('get-my-classes') }}",
    data:
    {
        teacher_id :  teacher_id
    },
    success:function(data)
    {
        if(data.status == true)
        {
            my_classes_detail = [];
            $(data.my_classes).each( function(key,value)
            {
                my_classes_detail.push(value);
                if(key == 0)
                {
                    $('#class-id').val(value.id);
                    $('#current-tab').val('due-assignments-tab');
                    renderTabContent(value.id,'due-assignments-tab');
                    $('#class-name').html('<span>'+value.name+'</span>');
                    renderClassOptionContent(value.id);
                }
                $('#my-classes-section').append('<p class="mb-2 active_green my_class" id='+value.id+' data-class-type="my-class">'+value.name+'</p>');
            });

            $(data.archived_classes).each( function(key,value)
            {
                my_classes_detail.push(value);
                $('#archived-classes-section').append('<p class="mb-2 active_green my_class" id='+value.id+' data-class-type="archive">'+value.name+'</p>');
            });
        }
    },
    error: function ()
    {
      renderMyClasses(techer_id);
    }
    });
}

function renderTabContent(class_id,tab_type)
{
    $("#tab-content-div").html('<img loading="lazy" src="{{url('/assets/dist/img/loader_2.gif')}}" style="left:0px;top: 0px;width: 13%;height: 13%;right: 0px;margin-left: 35%;" />');
    return $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type: "GET",
    url:"{{ url('get-class-tab-content') }}",
    data:
    {
        class_id :   class_id,
        tab_type :   tab_type,
    },
    success:function(data)
    {
        if(data.status == true)
        {
            $("#tab-content-div").empty();
            $('.class_tab').removeClass('green_text_4');
            $('#'+tab_type).removeClass('dark_text_2');
            $('#'+tab_type).addClass('green_text_4');

            $("#tab-content-div").append(data.data);
            $('[data-toggle-tooltip="tooltip"]').tooltip();
        }
        else
        {
            $('.class_tab').removeClass('green_text_4');
            $('#'+tab_type).removeClass('dark_text_2');
            $('#'+tab_type).addClass('green_text_4');
            $("#tab-content-div").empty();
            $("#tab-content-div").append('<p>' +data.message+ '</p>');
        }
    },
    error: function ()
    {
      renderTabContent(class_id,tab_type);
    }
    });
}

$('#add-new-class-form').parsley();
$(document).on('click', '#create-class-btn', function()
{
    $('#add-new-class-form').parsley().validate();
    if ($('#add-new-class-form').parsley().isValid())
    {
        var class_code = getClassCode(7);
        $(this).prop('disabled', true);
        $("#create-class-loader").show();
        return $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: "POST",
        url:"{{ url('add-new-class') }}",
        data:
        {
            name :  $('#name').val(),
            description :  $('#description').val(),
            grade_id :  $('#grade').val(),
            subject_id :  $('#subject').val(),
            class_type :  $('input[type=radio]:checked').val(),
            class_code :  class_code
        },
        success:function(data)
        {
        if(data.status == true)
        {
            $('#add-new-class-modal').modal('toggle');
            Swal.fire('Awsm!',data.message,'success');
            $('#create-class-btn').prop('disabled', false);
            $("#create-class-loader").hide();
            renderMyClasses(teacher_id);
        }
        },
        });
    }
});

$(document).on('click', '#edit-class-btn', function()
{
    $('#edit-class-form').parsley().validate();
    if ($('#edit-class-form').parsley().isValid())
    {
        $(this).prop('disabled', true);
        $("#edit-class-loader").show();
        return $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: "POST",
        url:"{{ url('edit-class') }}",
        data:
        {
            class_id :     $('#class-id').val(),
            name :         $('#class_name').val(),
            description :  $('#class_description').val(),
            grade_id :     $('#class_grade').val(),
            subject_id :   $('#class_subject').val(),
        },
        success:function(data)
        {
        if(data.status == true)
        {
            $('#class-option-modal').modal('toggle');
            Swal.fire('Awsm!',data.message,'success');
            $('#edit-class-btn').prop('disabled', false);
            $("#edit-class-loader").hide();
            renderMyClasses(teacher_id);
        }
        },
        });
    }
});


$('.class_tab').on('click',function(){

    var tab_type = $(this).attr('id');
    $('#current-tab').val(tab_type);
    var class_id =  $('#class-id').val();
    renderTabContent(class_id,tab_type);

});

$(document).on('click','.my_class',function(){

    var class_id =  $(this).attr('id');
    $('#class-id').val(class_id);
    var tab_type =  'due-assignments-tab';
    var class_type = $(this).attr('data-class-type');
    if(class_type == 'archive')
    {
        $('#restore-div').show();
    }
    else
    {
        $('#restore-div').hide();
    }
    renderTabContent(class_id,tab_type);
    $('#class-name').text($(this).text());
    renderClassOptionContent(class_id);

});

$(document).on('click','#generate-code-btn',function(){

    var class_code =  getClassCode(7);
    return $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type: "POST",
      url:"{{ url('generate-class-code') }}",
      data:
      {
        class_id    :  $("#class-id").val(),
        class_code :   class_code,
      },
      success:function(data)
      {
        if(data.status == true)
        {
            my_classes_detail = [];
            $(data.my_classes).each( function(key,value)
            {
                my_classes_detail.push(value);
                $('#class-code').text(class_code);
            });
        }
      },
      });
});

$(document).on('click','.class_action_btn',function()
{
    var btn_type = $(this).attr('data-btn-type');
    console.log(btn_type);
    if(btn_type == 'archive')
    {
        var text = "You can still view or restore the class in Archived Classes";
        var confirm_button_text = 'Yes, Archive it!'
    }
    else if(btn_type == 'delete')
    {
        var text = "You won't be able to revert this!";
        var confirm_button_text = 'Yes, delete it!'
    }
    else if(btn_type == 'restore-class')
    {
        var text = "This will move your class form Archived Classes to My Classes.";
        var confirm_button_text = 'Yes, restore it!'
    }

    Swal.fire({
      title: 'Are you sure?',
      text: text,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#22C284',
      cancelButtonColor: '#d33',
      confirmButtonText: confirm_button_text
      }).then((result) => {
      if (result.isConfirmed)
      {
        if(btn_type != 'restore-class')
        {
            $('#class-option-modal').modal('toggle');
        }
      return $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type: "POST",
      url:"{{ url('class-option-action') }}",
      data:
      {
        class_id    :  $("#class-id").val(),
        action_type :   btn_type,
      },
      success:function(data)
      {

        if(data.status == true)
        {
          if(btn_type == 'archive')
          {
            var success_message = 'Archived';
          }
          else if(btn_type == 'delete')
          {
            var success_message = 'Deleted';
          }
          else if(btn_type == 'restore-class')
          {
            var success_message = 'Restored';
            $('#restore-div').hide();
          }
          Swal.fire(
          success_message,
          data.message,
          'success'
          )
          renderMyClasses(teacher_id);
        }
      },
      });
      }
      })
});

$(document).on('click','.delete-assignment',function()
{
      Swal.fire({
      title: 'Are you sure?',
      text: "You won't be able to revert this!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: "Yes, delete it!"
      }).then((result) => {
      if (result.isConfirmed)
      {
      return $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type: "POST",
      url:"{{ url('delete-assignment') }}",
      data:
      {
        assignment_id    :    $(this).attr('data-id'),
        class_id         :    $('#class-id').val(),
      },
      success:function(data)
      {

        if(data.status == true)
        {
          Swal.fire(
          'Deleted',
          data.message,
          'success'
          )
          renderTabContent($('#class-id').val(),$('#current-tab').val());
        }
      },
      });
      }
      })
});

$(document).on('click','.delete-quizz',function()
{
      Swal.fire({
      title: 'Are you sure?',
      text: "You won't be able to revert this!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: "Yes, delete it!"
      }).then((result) => {
      if (result.isConfirmed)
      {
      return $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type: "POST",
      url:"{{ url('delete-class-quizz') }}",
      data:
      {
        quizz_id    :    $(this).attr('data-id'),
        class_id         :  $('#class-id').val(),
        type         :  $(this).attr('data-type'),
      },
      success:function(data)
      {

        if(data.status == true)
        {
          Swal.fire(
          'Deleted',
          data.message,
          'success'
          )
          renderTabContent($('#class-id').val(),$('#current-tab').val());
        }
      },
      });
      }
      })
});

$(document).on('click','.add_quiz_code',function()
{
    $('#class-quiz-id').val($(this).attr('data-id'));
});

$('#add-quiz-code-btn').on('click',function()
{
    var isValid = true;
    $('#add-quiz-code-modal input').each( function()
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
        url:"{{url('add-quiz-code')}}",
        data :
        {
          class_id : $('#class-id').val(),
          code     : $('#quiz-code').val(),
          quiz_id : $('#class-quiz-id').val(),
        },
        success: function(data)
        {
          if(data.status == true)
          {
            $('#add-quiz-code-modal').modal('toggle');
            Swal.fire(
            'Added',
            data.message,
            'success'
            )
            renderTabContent($('#class-id').val(),$('#current-tab').val());
          }
        }
      });
    }
});

$("#add-new-class-modal").on("hidden.bs.modal", function()
{
    $(this).find("input[type=text],select")
    .val('')
    .removeClass('parsley-error')
    .end()
    .find("#answerRadios2")
    .prop("checked",false)
    .end()
    .find("#answerRadios1")
    .prop("checked",true)
    .end()
    .find('.parsley-required').text('')
    .end();
});

$("#add-quiz-code-modal").on("hidden.bs.modal", function()
{
    $(this).find("input[type=text]")
    .val('')
    .removeClass('parsley-error')
    .end()
    .find('.parsley-required').text('')
    .end();

    $(this).find("ul .parsley-errors-list filled")
    .remove()
    .end();
});

$("#change-password-modal").on("hidden.bs.modal", function()
{
    $(this).find("input[type=text]")
    .val('')
    .removeClass('parsley-error')
    .end()
    .find('.parsley-required').text('')
    .end();

    $(this).find("ul")
    .remove()
    .end();
    $('#member-id').val('');
    $('#change-password-btn').prop('disabled',false);

});

$("#edit-due-date-modal").on("hidden.bs.modal", function()
{
    $('#assignment-id').val('');
    $('#due-date-loader').hide('');
    $('#edit-due-date-btn').prop('disabled',false);
});

$(document).on('click','.change_password',function()
{
    console.log($(this).attr('data-id'));
    $('#member-id').val($(this).attr('data-id'));
});

$(document).on('click','.edit_due_date',function()
{
    $('#assignment-id').val($(this).attr('data-id'));
});

$('#change-password-form').parsley();
$(document).on('click','#change-password-btn',function()
{
    $('#change-password-form').parsley().validate();
    if ($('#change-password-form').parsley().isValid())
    {
      $(this).prop('disabled',true);
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        method:"POST",
        url:"{{url('change-class-member-password')}}",
        data :
        {
          member_id : $('#member-id').val(),
          password  : $('#password').val()
        },
        success: function(data)
        {
          if(data.status == true)
          {
            Toast.fire({
            icon: 'success',
            title: data.message
            })
            $('#change-password-modal').modal('toggle');
            $('#loader').hide();
          }
          else
          {
            $(this).prop('disabled',false);
            Toast.fire({
            icon: 'error',
            title: data.message
            })
          }
        }
      });
    }
});

$(document).on('click','#edit-due-date-btn',function()
{
      $(this).prop('disabled',true);
      $('#due-date-loader').show();
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        method:"POST",
        url:"{{url('edit-assignment-due-date')}}",
        data :
        {
          assignment_id : $('#assignment-id').val(),
          due_date  : $('#due-date').val(),
          class_id  :  $('#class-id').val(),
        },
        success: function(data)
        {
          if(data.status == true)
          {
            Toast.fire({
            icon: 'success',
            title: data.message
            })
            $('#edit-due-date-modal').modal('toggle');
            $('#due-date-loader').hide();
            renderTabContent($('#class-id').val(),$('#current-tab').val());
          }
          else
          {
            $(this).prop('disabled',false);
            Toast.fire({
            icon: 'error',
            title: data.message
            })
          }
        }
      });
});

$(document).on('click','.delete_member',function()
{
      Swal.fire({
      title: 'Are you sure?',
      text: "You won't be able to revert this!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: "Yes, remove it!"
      }).then((result) => {
      if (result.isConfirmed)
      {
      return $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type: "POST",
      url:"{{ url('delete-class-member') }}",
      data:
      {
        member_id    :  $(this).attr('data-id'),
        class_id     :  $('#class-id').val(),
      },
      success:function(data)
      {

        if(data.status == true)
        {
          Toast.fire({
            icon: 'success',
            title: data.message
            })
          renderTabContent($('#class-id').val(),$('#current-tab').val());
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