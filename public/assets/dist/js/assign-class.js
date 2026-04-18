var base_path = $('meta[name="base-url"]').attr('content');
var assign_btn_disabled;
var checkbox_class = 0;
var checkbox_assign_all = 0;
var checkbox_assign_manually = 1;
var checkbox_student = 1;

$('.start_date_time').datetimepicker({
    startDate: new Date(),
    weekStart: 1,
    autoclose: 1,
    // todayHighlight: 1,
    startView: 2,
    forceParse: 0,
    showMeridian: 1,
}).datetimepicker("setDate", new Date()).on('changeDate', function (selected) {
    var minDate = new Date(selected.date.valueOf());
    $('.start_date_time').datetimepicker('setStartDate', minDate);
    var dueDate = new Date(minDate);
    dueDate.setDate(minDate.getDate() + 1);
    $('.due_date_time').datetimepicker('setDate', dueDate);
});

$(".start_parentdiv").click(()=>{
    $("input.start_date_time").focus();
});

$(".due_parentdiv").click(()=>{
    $("input.due_date_time").focus();
});

$('.due_date_time').datetimepicker({
    startDate: new Date(),
    minView: 2,
    format: 'dd M yyyy',
    autoclose: 1,
    
}).datetimepicker("setDate", new Date());


function renderMyClasses(user_id)
{
    return $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type: "GET",
    url: base_path+'get-my-classes',
    data:
    {
        teacher_id :  user_id,
    },
    success:function(data)
    {
        if(data.status == true)
        {
            $('#my-classes-section').empty();
            $(data.my_classes).each( function(key,value) 
            { 
                // $('#my-classes-section').append('<div class="input-group date  col-md-2" ><input type="checkbox" name="class_checkbox" class="form-control" size="16"  value="'+value['id']+'" data-checkbox-type="class" required="" >'+value['name']+'</div><div class=" align-items-center radio-btn-div" id="radio-btn-div'+value['id']+'"><div class="answer-check custom-control custom-radio"><input class="custom-control-input assign-all" type="radio" name="'+value['id']+'" id="assign-all'+value['id']+'" value="'+value['id']+'"  data-parsley-errors-container="#radio-btn-error" data-parsley-required-message="This field is required"><label class="custom-control-label" for="assign-all'+value['id']+'">Assign all</label></div><div class="answer-check custom-control custom-radio ml-4"><input class="custom-control-input assign-manually" type="radio" name="'+value['id']+'" id="assign-manually'+value['id']+'" value="'+value['id']+'" data-parsley-errors-container="#radio-btn-error" data-parsley-required-message="This field is required" ><label class="custom-control-label" for="assign-manually'+value['id']+'">Assign manually</label><div id="students-div'+value['id']+'"></div></div></div>');
                if(value.students.length > 0)
                {
                    var is_disabled = '';
                }
                else
                {
                    var is_disabled = 'disabled';
                }
                $('#my-classes-section').append('<li><div><div class="form-check" ><input type="checkbox" name="class_checkbox" class="form-check-input check_box"   value="'+value['id']+'" data-checkbox-type="class" required="" id="collapser'+value['id']+'"><label class="form-check-label" for="collapser'+value['id']+'"></label><label for="collapser'+value['id']+'">'+value['name']+'</label></div><ul ><li><div  class="radio-btn-div" id="radio-btn-div'+value['id']+'"><div class="custom-control custom-radio editRadio"><input type="radio" id="assign-all'+value['id']+'" name="'+value['id']+'" class="custom-control-input assign-all" value="'+value['id']+'"  data-parsley-errors-container="#radio-btn-error" data-parsley-required-message="This field is required"><label class="custom-control-label" for="assign-all'+value['id']+'">Assign All</label></div><div class="custom-control custom-radio editRadio"><input type="radio" name="'+value['id']+'" id="assign-manually'+value['id']+'" value="'+value['id']+'" class="custom-control-input assign-manually"  data-parsley-errors-container="#radio-btn-error" data-parsley-required-message="This field is required" '+is_disabled+'><label class="custom-control-label" for="assign-manually'+value['id']+'">Assign Manually</label><div id="students-div'+value['id']+'"></div></div></div></li></ul></div></li>');
            });  
        }    
    },
    });
}


function renderClassStudents(class_id)
{

    return $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type: "GET",
    url: base_path+'get-class-students',
    data:
    {
        class_id :  class_id,
    },
    success:function(data)
    {
        if(data.status == true)
        {
            $('#students-div'+class_id).empty();
            $(data.class_students.students_info).each( function(key,value) 
            { 
                required = "";
                var required_message = "";
                var trigger = "";
                if(key == 0)
                {
                    required = "required";
                    required_message = "data-parsley-required-message='This field is required' ";
                    trigger = "data-parsley-trigger='change'";
                }
                // $('#students-div'+class_id).append('<div class="input-group date  col-md-2" ><input type="checkbox" name="student_checkbox[]" class="form-control student_checkbox'+class_id+'" size="16" data-id="'+class_id+'" value="'+value['id']+'" data-checkbox-type="student" >'+value['first_name']+'</div>');

                $('#students-div'+class_id).append('<ul  class=" px-3 small-Checkbox"><li class="mb-1"><div class="form-check"><input type="checkbox" class="form-check-input check_box student_checkbox'+class_id+' " id="'+class_id+value.id+'" name="student_checkbox[]" data-id="'+class_id+'" value="'+value.id+'" data-checkbox-type="student"><label class="form-check-label" for="'+class_id+value.id+'"></label><label for="'+class_id+value.id+'">'+value.first_name+'</label></div></li></ul>');
            }); 
        }    
    },
    });
}

$(document).on('click','.assign',function()
{
    renderMyClasses(user_id);
});

var classes_array = [];
var assign_all_array = [];
var assign_manually_array = [];
var students_array = [];
var assign_all_id;
$(document).on('click','input[name="class_checkbox"]',function()
{      
    var class_id; 
    var class_checkboxes_checked = $('input[name="class_checkbox"]:checked').length; 
    console.log(class_checkboxes_checked);
    if($(this).prop("checked") == true && $(this).attr('data-checkbox-type') == 'class' )
    {
        assign_all_array.push($(this).val());
        classes_array.push($(this).val());
        if(class_checkboxes_checked > 0)
        {
            checkbox_class = 1;
            checkbox_assign_all = 1;

            if(assign_manually_array.length > 0)
            {
                $(assign_manually_array).each(function (key,value){

                    var is_checked =  $('.student_checkbox'+value+':checked').length;
                    if(is_checked > 0)
                    {
                        $('#assign-btn').prop('disabled',false).css({"opacity": "1.65","cursor": "pointer"});
                    }
                    else
                    {
                        $('#assign-btn').prop('disabled',true).css({"opacity": "0.65","cursor": "not-allowed"});
                    }
                });
            }
            else
            {
                $('#assign-btn').prop('disabled',false).css({"opacity": "1.65","cursor": "pointer"});
            }


            // $('#assign-btn').prop('disabled',false).css({"opacity": "1.65","cursor": "pointer"});
        }
        class_id = $(this).val();
        
        $('#assign-all'+class_id).prop('checked',true);
        $('#assign-manually'+class_id).prop('checked',false);

        $('#radio-btn-div'+class_id).show();
        
    }
    else if($(this).prop("checked") == false && $(this).attr('data-checkbox-type') == 'class')
    {
        assign_all_array.splice($(this).val(), 1); 
        assign_manually_array.splice($.inArray($(this).val(), assign_manually_array), 1); 
        classes_array.splice($.inArray($(this).val(), classes_array), 1); 

        var i = students_array.length;
        while (i--) 
        {
            if(students_array[i].class_id == $(this).val())
            { 
                students_array.splice(i,1);
            }
        }

        // console.log(students_array);

        if(class_checkboxes_checked == 0)
        {
            checkbox_class = 0;
            $('#assign-btn').prop('disabled',true).css({"opacity": "0.65","cursor": "not-allowed"});
        }
        else 
        {
            if(assign_manually_array.length > 0)
            {
                $(assign_manually_array).each(function (key,value){

                    var is_checked =  $('.student_checkbox'+value+':checked').length;
                    if(is_checked > 0)
                    {
                        $('#assign-btn').prop('disabled',false).css({"opacity": "1.65","cursor": "pointer"});
                    }
                });
            }
            else
            {
                $('#assign-btn').prop('disabled',false).css({"opacity": "1.65","cursor": "pointer"});
            }
            
        }


        class_id = $(this).val();
        $('#assign-all'+class_id).prop('checked',true);
        $('#assign-manually'+class_id).prop('checked',false);
        $('#radio-btn-div'+class_id).hide();
        $('#students-div'+class_id).empty();
    }
});

var assign_radio_checked = 0;
var assign_manually_id_array = [];
$(document).on('click','.assign-manually',function()
{
    if($(this).prop('checked'))
    {
        assign_manually_id_array.push($(this).val());
        assign_manually_array.push($(this).val());
        assign_all_array.splice($.inArray($(this).val(), assign_all_array), 1);
        assign_manually_id_array = $.grep(assign_manually_id_array, function(elm, idx){
        return idx == assign_manually_id_array.indexOf(elm)
        });

        assign_manually_array = $.grep(assign_manually_array, function(elm, index){
        return index == assign_manually_array.indexOf(elm)
        });

        console.log(assign_manually_array);

    }
    
    assign_radio_checked = $('.assign-manually:checked').length;
    
    $('#assign-btn').prop('disabled',true).css({"opacity": "0.65","cursor": "not-allowed"});
    checkbox_assign_manually = 0;
    var class_id = $(this).val();
    renderClassStudents(class_id);

});

$(document).on('click','.assign-all',function()
{
    assign_all_id = $(this).val();
    assign_all_array.push( $(this).val());
    assign_all_array = $.grep(assign_all_array, function(elm, index){
    return index == assign_all_array.indexOf(elm)
    });
    assign_manually_id_array.splice($.inArray($(this).val(), assign_manually_id_array), 1); 
    assign_manually_array.splice($.inArray($(this).val(), assign_manually_array), 1); 
    var i = students_array.length;
    while (i--) 
    {
        if(students_array[i].class_id == assign_all_id)
        { 
            students_array.splice(i,1);
        }
    }
    
    if(assign_manually_id_array.length > 0)
    {
        assign_btn_disabled = 1;
        $(assign_manually_id_array).each(function(key,value) {
            
            var custom_class = '.student_checkbox'+value+':checked';
            
            student_checkboxes_checked = $(custom_class).length;
            if(student_checkboxes_checked == 0)
            {
                assign_btn_disabled = 0;
            }
        });
    }
    else
    {
        assign_btn_disabled = 1;
    }
    assign_radio_checked = $('.assign-manually:checked').length;
    console.log(assign_radio_checked);
    console.log(assign_btn_disabled);
    if(assign_radio_checked == 0 && assign_btn_disabled == 1)
    {
        checkbox_assign_all = 1;
        checkbox_assign_manually = 1;
        checkbox_student = 1;
        $('#assign-btn').prop('disabled',false).css({"opacity": "1.65","cursor": "pointer"});
    }
    else if(assign_radio_checked > 0 && assign_btn_disabled == 1)
    {
        checkbox_assign_all = 1;
        checkbox_assign_manually =1;
        checkbox_student = 1;
        $('#assign-btn').prop('disabled',false).css({"opacity": "1.65","cursor": "pointer"});
    }
    
    var class_id = $(this).val();
    $('#students-div'+class_id).empty();
});

var student_checkboxes_checked = 0;
$(document).on('click','input[name="student_checkbox[]"]',function()
{
    if($(this).prop("checked") == true)
    { 
        var index = $(this).attr('data-id')+ $(this).val();
        students_array.push({class_id: $(this).attr('data-id'),  student_id:  $(this).val(), index: index });
        console.log(students_array);
        if(assign_manually_id_array.length > 0)
        {
            assign_btn_disabled = 1;
            $(assign_manually_id_array).each(function(key,value) {
                
                var custom_class = '.student_checkbox'+value+':checked';
                
                student_checkboxes_checked = $(custom_class).length;
                if(student_checkboxes_checked == 0)
                {
                    assign_btn_disabled = 0;
                }
                else
                {
                    assign_btn_disabled = 1;
                }
            });
            if(assign_btn_disabled == 1)
            {
                checkbox_student = 1;
                checkbox_assign_manually = 1;
                $('#assign-btn').prop('disabled',false).css({"opacity": "1.65","cursor": "pointer"});
            }
            else
            {
                checkbox_student = 0;
                checkbox_assign_manually = 0;
                $('#assign-btn').prop('disabled',true).css({"opacity": "0.65","cursor": "not-allowed"});
            }
        }
    }
    else if($(this).prop("checked") == false)
    {
        var index = $(this).attr('data-id')+ $(this).val();
        $(students_array).each( function(key,value)
        {
            if(value.index == index)
            {   
                students_array.splice(key,1); 
            }
        });
        console.log(students_array);
        if(assign_manually_id_array.length > 0)
        {
            $(assign_manually_id_array).each(function(key,value) {
                var custom_class = '.student_checkbox'+value+':checked';
                student_checkboxes_checked = $(custom_class).length;
                if(student_checkboxes_checked == 0)
                {
                    checkbox_student = 0;
                    $('#assign-btn').prop('disabled',true).css({"opacity": "0.65","cursor": "not-allowed"});
                }
            });
        }
        else
        {
            checkbox_student = 1;
        }
    }

});

function formatToUTC(date) {
    const localDate = new Date(date);
    const year = localDate.getUTCFullYear();
    const month = String(localDate.getUTCMonth() + 1).padStart(2, '0');  // Month is zero-indexed
    const day = String(localDate.getUTCDate()).padStart(2, '0');
    const hours = String(localDate.getUTCHours()).padStart(2, '0');
    const minutes = String(localDate.getUTCMinutes()).padStart(2, '0');
    const seconds = String(localDate.getUTCSeconds()).padStart(2, '0');
    
    return `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;
  }

$(document).on('click', '#assign-btn', function() 
{
    console.log(checkbox_class);
    console.log(checkbox_assign_all);
    console.log(checkbox_assign_manually);
    console.log(checkbox_student);
    if(checkbox_class == 1 && checkbox_assign_all == 1 && checkbox_assign_manually == 1 && checkbox_student == 1)
    {
        $(this).prop('disabled',true).css({"opacity": "0.65","cursor": "not-allowed"});
        return $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: "POST",
        url: base_path+'assign-class',
        data:
        {
            classes_array : classes_array,
            assign_all_array : assign_all_array,
            assign_manually_array : assign_manually_array,
            students_array : students_array,
            content_id_array : content_id_array,
            start_date_time : formatToUTC($('#start-date-time').val()),
            due_date_time : $('#due-date-time').val(),
            prevent_skipping : $('input[name="prevent_skippping_checkbox"]:checked').val(),
            turn_on_cc :       $('input[name="turn_on_cc_checkbox"]:checked').val(),
        },
        success:function(data)
        {
            if(data.status == true)
            {
        $(this).prop('disabled',false).css({"opacity": "1.65","cursor": "pointer"});
                $('#assign-modal').modal('toggle');
                Swal.fire({
                title: 'Awsm!',
                text: data.message,
                icon: 'success',
                }).then((result) => {
                // Reload the Page
                location.reload();
                });
            }    
        },
        });
    }
});

$("#assign-modal").on("hidden.bs.modal", function()
{
    students_array = [];
    assign_all_array = [];
    assign_manually_array = [];
    classes_array = [];
    assign_manually_id_array = [];
    $('#my-classes-section').empty();
    $('#assign-btn').prop('disabled',true).css({"opacity": "0.65","cursor": "not-allowed"});
});

    // ............................ End Manage Assign Classes ................................ //


$("#file").change(function () 
{
  // var validImageTypes = ["application/pdf", "image/jpeg", "image/png"];
  var validImageTypes = ["jpeg","jpg", "png",'PNG','docx','doc','ppt','pptx','pdf'];
  var file = this.files[0], img;
  // var fileType = file['type'];
  var fileType = file['name'].substr(file['name'].lastIndexOf('.') + 1);

  if($.inArray(fileType, validImageTypes) < 0)
  {
      $("#file").val('');
       Toast.fire({
            icon: 'error',
            title: 'You can upload only png,jpg,jpeg,docx,ppt,pdf and doc file'
            })
  }
  else if(Math.round(file.size / (1024 * 1024)) > 15)
  {
    $("#file").val('');
    Toast.fire({
      icon: 'error',
      title: 'File size must be equal or less than 15 MB.'
      })
  }
  else
  {  
    $('#overlay').show();
    var form_data = new FormData();
    var folder_id = $("#current-folder-id").val();
    form_data.append("file",file);
    form_data.append("folder_id",folder_id);

    $.ajax({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    method: 'POST', 
    url: base_path+'upload-file',
    data: form_data,
    contentType: false, // The content type used when sending data to the server.
    cache: false, // To unable request pages to be cached
    processData: false,
    success: function(data) 
    {
       
      if(data.status == true)
      {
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
          title: 'Something went wrong.'
          })
      }
    }
    });

  }
});

$('.edit-file-name-modal').on('click',function()
{
  $('#edit-file-text').val('');
  var file_name = $(this).attr('data-file-name'); 
  var file_link = $(this).attr('data-file-link'); 
  $('#edit-file-text').val(file_name);
  $('#file-link').val(file_link);
  $('#edit-file-id').val($(this).attr('data-id'));
});

$('#edit-file-name-btn').on('click',function()
{
    var isValid = true;
    $('#edit-file-name-modal #edit-file-text').each( function() 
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
        url: base_path+'edit-file',
        data : 
        { 
          file_id :  $('#edit-file-id').val(),
          file_name : $('#edit-file-text').val(),
          link : $('#file-link').val(),
        },
        success: function(data) 
        {
          if(data.status == true)
          {
            $('#edit-file-name-modal').modal('toggle');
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

 $("#edit-file-name-modal").on("hidden.bs.modal", function()
  {
    $(this).find("input[type=text]")
    .val('')
    .removeClass('parsley-error')
    .end()
    .find('.parsley-required').text('')
    .end();
  });

 $(document).on('click','.delete_file', function()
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
            url: base_path+'delete-file',
            data:
            {
              file_id :  $(this).attr('data-id'),
            },
            success:function(data)
            {
              if(data.status == true)
              {
              Swal.fire({
              title: 'Awsm!',
              text: data.message,
              icon: 'success',
              }).then((result) => {
              // Reload the Page
              location.reload();
              });
              }  
            },
           });
          }
        })
  }); 
