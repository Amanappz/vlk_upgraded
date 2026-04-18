var assign_btn_disabled_file;
var checkbox_class_file = 0;
var checkbox_assign_all_file = 0;
var checkbox_assign_manually_file = 1;
var checkbox_student_file = 1;
var user_id = $('#user-id').val();
var base_path = $('meta[name="base-url"]').attr('content');
var file_id_array = [];

    $(document).on('click','.assign_file',function()
    {
        file_id_array = [];
        file_id_array.push($(this).attr('data-file-id'));
        renderMyClassesFile(user_id);
    });

    function renderMyClassesFile(user_id)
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
                $('#my-classes-section-file').empty();
                $(data.my_classes).each( function(key,value) 
                { 
                
                    if(value.students.length > 0)
                    {
                        var is_disabled = '';
                    }
                    else
                    {
                        var is_disabled = 'disabled';
                    }
                    $('#my-classes-section-file').append('<li><div><div class="form-check" ><input type="checkbox" name="class_checkbox_file" class="form-check-input check_box"   value="'+value['id']+'" data-checkbox-type="class" required="" id="collapser-file'+value['id']+'"><label class="form-check-label" for="collapser-file'+value['id']+'"></label><label for="collapser-file'+value['id']+'">'+value['name']+'</label></div><ul ><li><div  class="radio-btn-div" id="radio-btn-div-file'+value['id']+'"><div class="custom-control custom-radio editRadio"><input type="radio" id="assign-all-file'+value['id']+'" name="'+value['id']+'" class="custom-control-input assign-all-file" value="'+value['id']+'"  data-parsley-errors-container="#radio-btn-error" data-parsley-required-message="This field is required"><label class="custom-control-label" for="assign-all-file'+value['id']+'">Assign All</label></div><div class="custom-control custom-radio editRadio"><input type="radio" name="'+value['id']+'" id="assign-manually-file'+value['id']+'" value="'+value['id']+'" class="custom-control-input assign-manually-file"  data-parsley-errors-container="#radio-btn-error" data-parsley-required-message="This field is required" '+is_disabled+'><label class="custom-control-label" for="assign-manually-file'+value['id']+'">Assign Manually</label><div id="students-div-file'+value['id']+'"></div></div></div></li></ul></div></li>');
                });  
            }    
        },
        });
    }

    function renderClassStudentsFile(class_id)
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
                $('#students-div-file'+class_id).empty();
                $(data.class_students.students_info).each( function(key,value) 
                { 
                    console.log(value);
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

                    $('#students-div-file'+class_id).append('<ul  class=" px-3 small-Checkbox"><li class="mb-1"><div class="form-check"><input type="checkbox" class="form-check-input check_box student_checkbox_file'+class_id+' " id="'+class_id+value.id+'" name="student_checkbox_file[]" data-id="'+class_id+'" value="'+value.id+'" data-checkbox-type="student"><label class="form-check-label" for="'+class_id+value.id+'"></label><label for="'+class_id+value.id+'">'+value.first_name+'</label></div></li></ul>');
                }); 
            }    
        },
        });
    }

    var classes_array_file = [];
    var assign_all_array_file = [];
    var assign_manually_array_file = [];
    var students_array_file = [];
    var assign_all_id_file;
    $(document).on('click','input[name="class_checkbox_file"]',function()
    {      
        var class_id; 
        var class_checkboxes_checked = $('input[name="class_checkbox_file"]:checked').length; 
        console.log(class_checkboxes_checked);
        if($(this).prop("checked") == true && $(this).attr('data-checkbox-type') == 'class' )
        {
            assign_all_array_file.push($(this).val());
            classes_array_file.push($(this).val());
            if(class_checkboxes_checked > 0)
            {
                checkbox_class_file = 1;
                checkbox_assign_all_file
                 = 1;

                if(assign_manually_array_file.length > 0)
                {
                    $(assign_manually_array_file).each(function (key,value){

                        var is_checked =  $('.student_checkbox_file'+value+':checked').length;
                        if(is_checked > 0)
                        {
                            $('#assign-btn-file').prop('disabled',false).css({"opacity": "1.65","cursor": "pointer"});
                        }
                        else
                        {
                            $('#assign-btn-file').prop('disabled',true).css({"opacity": "0.65","cursor": "not-allowed"});
                        }
                    });
                }
                else
                {
                    $('#assign-btn-file').prop('disabled',false).css({"opacity": "1.65","cursor": "pointer"});
                }


                // $('#assign-btn').prop('disabled',false).css({"opacity": "1.65","cursor": "pointer"});
            }
            class_id = $(this).val();
            
            $('#assign-all-file'+class_id).prop('checked',true);
            $('#assign-manually-file'+class_id).prop('checked',false);

            $('#radio-btn-div-file'+class_id).show();
            
        }
        else if($(this).prop("checked") == false && $(this).attr('data-checkbox-type') == 'class')
        {
            assign_all_array_file.splice($(this).val(), 1); 
            assign_manually_array_file.splice($.inArray($(this).val(), assign_manually_array_file), 1); 
            classes_array_file.splice($.inArray($(this).val(), classes_array_file), 1); 

            var i = students_array_file.length;
            while (i--) 
            {
                if(students_array_file[i].class_id == $(this).val())
                { 
                    students_array_file.splice(i,1);
                }
            }

            // console.log(students_array_file);

            if(class_checkboxes_checked == 0)
            {
                checkbox_class_file = 0;
                $('#assign-btn-file').prop('disabled',true).css({"opacity": "0.65","cursor": "not-allowed"});
            }
            else 
            {
                console.log(assign_manually_array_file);
                if(assign_manually_array_file.length > 0)
                {
                    $(assign_manually_array_file).each(function (key,value){

                        var is_checked =  $('.student_checkbox_file'+value+':checked').length;
                        if(is_checked > 0)
                        {
                            $('#assign-btn-file').prop('disabled',false).css({"opacity": "1.65","cursor": "pointer"});
                        }
                    });
                }
                else
                {
                    $('#assign-btn-file').prop('disabled',false).css({"opacity": "1.65","cursor": "pointer"});
                }
                
            }


            class_id = $(this).val();
            $('#assign-all-file'+class_id).prop('checked',true);
            $('#assign-manually-file'+class_id).prop('checked',false);
            $('#radio-btn-div-file'+class_id).hide();
            $('#students-div-file'+class_id).empty();
        }
    });

    var assign_radio_checked_file = 0;
    var assign_manually_id_array_file = [];
    $(document).on('click','.assign-manually-file',function()
    {
        if($(this).prop('checked'))
        {
            assign_manually_id_array_file.push($(this).val());
            assign_manually_array_file.push($(this).val());
            assign_all_array_file.splice($.inArray($(this).val(), assign_all_array_file), 1);
            assign_manually_id_array_file = $.grep(assign_manually_id_array_file, function(elm, idx){
            return idx == assign_manually_id_array_file.indexOf(elm)
            });

            assign_manually_array_file = $.grep(assign_manually_array_file, function(elm, index){
            return index == assign_manually_array_file.indexOf(elm)
            });

            console.log(assign_manually_array_file);

        }
        
        assign_radio_checked_file = $('.assign-manually-file:checked').length;
        
        $('#assign-btn-file').prop('disabled',true).css({"opacity": "0.65","cursor": "not-allowed"});
        checkbox_assign_manually_file = 0;
        var class_id = $(this).val();
        renderClassStudentsFile(class_id);

    });

    $(document).on('click','.assign-all-file',function()
    {
        assign_all_id_file = $(this).val();
        assign_all_array_file.push( $(this).val());
        assign_all_array_file = $.grep(assign_all_array_file, function(elm, index){
        return index == assign_all_array_file.indexOf(elm)
        });
        assign_manually_id_array_file.splice($.inArray($(this).val(), assign_manually_id_array_file), 1); 
        assign_manually_array_file.splice($.inArray($(this).val(), assign_manually_array_file), 1); 
        var i = students_array_file.length;
        while (i--) 
        {
            if(students_array_file[i].class_id == assign_all_id_file)
            { 
                students_array_file.splice(i,1);
            }
        }
      
        if(assign_manually_id_array_file.length > 0)
        {
            assign_btn_disabled_file = 1;
            $(assign_manually_id_array_file).each(function(key,value) {
                
                var custom_class = '.student_checkbox_file'+value+':checked';
                
                student_checkboxes_checked_file = $(custom_class).length;
                if(student_checkboxes_checked_file == 0)
                {
                    assign_btn_disabled_file = 0;
                }
            });
        }
        else
        {
            assign_btn_disabled_file = 1;
        }
        assign_radio_checked_file = $('.assign-manually-file:checked').length;
        console.log(assign_radio_checked_file);
        console.log(assign_btn_disabled_file);
        if(assign_radio_checked_file == 0 && assign_btn_disabled_file == 1)
        {
            checkbox_assign_all_file
             = 1;
            checkbox_assign_manually_file = 1;
            checkbox_student_file = 1;
            $('#assign-btn-file').prop('disabled',false).css({"opacity": "1.65","cursor": "pointer"});
        }
        else if(assign_radio_checked_file > 0 && assign_btn_disabled_file == 1)
        {
            checkbox_assign_all_file
             = 1;
            checkbox_assign_manually_file =1;
            checkbox_student_file = 1;
            $('#assign-btn-file').prop('disabled',false).css({"opacity": "1.65","cursor": "pointer"});
        }
        
        var class_id = $(this).val();
        $('#students-div-file'+class_id).empty();
    });

    var student_checkboxes_checked_file = 0;
    $(document).on('click','input[name="student_checkbox_file[]"]',function()
    {
        if($(this).prop("checked") == true)
        { 
            var index = $(this).attr('data-id')+ $(this).val();
            students_array_file.push({class_id: $(this).attr('data-id'),  student_id:  $(this).val(), index: index });
            console.log(students_array_file);
            if(assign_manually_id_array_file.length > 0)
            {
                assign_btn_disabled_file = 1;
                $(assign_manually_id_array_file).each(function(key,value) {
                    
                    var custom_class = '.student_checkbox_file'+value+':checked';
                    
                    student_checkboxes_checked_file = $(custom_class).length;
                    if(student_checkboxes_checked_file == 0)
                    {
                        assign_btn_disabled_file = 0;
                    }
                    else
                    {
                        assign_btn_disabled_file = 1;
                    }
                });
                if(assign_btn_disabled_file == 1)
                {
                    checkbox_student_file = 1;
                    checkbox_assign_manually_file = 1;
                    $('#assign-btn-file').prop('disabled',false).css({"opacity": "1.65","cursor": "pointer"});
                }
                else
                {
                    checkbox_student_file = 0;
                    checkbox_assign_manually_file = 0;
                    $('#assign-btn-file').prop('disabled',true).css({"opacity": "0.65","cursor": "not-allowed"});
                }
            }
        }
        else if($(this).prop("checked") == false)
        {
            var index = $(this).attr('data-id')+ $(this).val();
            $(students_array_file).each( function(key,value)
            {
                if(value.index == index)
                {   
                    students_array_file.splice(key,1); 
                }
            });
            console.log(students_array_file);
            if(assign_manually_id_array_file.length > 0)
            {
                $(assign_manually_id_array_file).each(function(key,value) {
                    var custom_class = '.student_checkbox_file'+value+':checked';
                    student_checkboxes_checked_file = $(custom_class).length;
                    if(student_checkboxes_checked_file == 0)
                    {
                        checkbox_student_file = 0;
                        $('#assign-btn-file').prop('disabled',true).css({"opacity": "0.65","cursor": "not-allowed"});
                    }
                });
            }
            else
            {
                checkbox_student_file = 1;
            }
        }

    });

    $(document).on('click', '#assign-btn-file', function() 
    {
        console.log(checkbox_class_file);
        console.log(checkbox_assign_all_file
            );
        console.log(checkbox_assign_manually_file);
        console.log(checkbox_student_file);
        if(checkbox_class_file == 1 && checkbox_assign_all_file
         == 1 && checkbox_assign_manually_file == 1 && checkbox_student_file == 1)
        {
	    $('#assign-btn-file').prop('disabled',true).css({"opacity": "0.65","cursor": "not-allowed"});
            return $.ajax({
            headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "POST",
            url: base_path+'assign-quizzes',
            data:
            {
                classes_array : classes_array_file,
                assign_all_array : assign_all_array_file,
                assign_manually_array : assign_manually_array_file,
                students_array : students_array_file,
                file_id_array : file_id_array,
                content_type : 'teacher',
            },
            success:function(data)
            {
                if(data.status == true)
                {
		    $('#assign-btn-file').prop('disabled',false).css({"opacity": "1.65","cursor": "pointer"});
                    $('#assign-modal-file').modal('toggle');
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

    $("#assign-modal-file").on("hidden.bs.modal", function()
    {
        students_array_file = [];
        assign_all_array_file = [];
        assign_manually_array_file = [];
        classes_array_file = [];
        assign_manually_id_array_file = [];
        $('#my-classes-section-file').empty();
        $('#assign-btn-file').prop('disabled',true).css({"opacity": "0.65","cursor": "not-allowed"});
    });
