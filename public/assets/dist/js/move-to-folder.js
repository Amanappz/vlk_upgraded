var base_path = $('meta[name="base-url"]').attr('content');
var video_id_array = [];
var folder_id_array = [];
var current_folder_id = $('#current-folder-id').val();
var user_id = $('#user-id').val();
var video_id;
var folder_name;
var content_id_array = [];
var file_id_array = [];
    
    function renderFolders(folder_id)
    {
        $('#modal-left-side').empty();
        $('#modal-right-side').empty();
        $('#folder-name').hide();
        $('#folder-name').val('');
        $('#move-btn').show();
        $('#create-new-folder-btn').show();
        $('#create-folder-btn').hide();
        $('#cancel-btn').hide();


        return $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: "GET",
        url: base_path+'get-folders',
        data:
        {
            folder_id :  folder_id,
            video_id :   video_id,
            video_id_array :   video_id_array,
            content_id_array :   content_id_array,
            folder_id_array :  folder_id_array,
            file_id_array : file_id_array
        },
        success:function(data)
        {
            if(data.status == true)
            {

                $(data.folder).each( function(key,value) 
                { 
                    
                    sub_folder_exist = 0;
                    if(value.parent_folder_id)
                    {
                        $('.back').attr('id',value.parent_folder_id);
                        $('.back').css('pointer-events','auto');
                    }
                    else
                    {
                        $('.back').css('pointer-events','none');
                    }
                    
                    if(data.folder_files)
                    {
                      if(data.folder_files.length > 0)
                      {  
                        $('#move-btn').prop('disabled',true);  
                      }
                      else
                      {   
                        $('#move-btn').prop('disabled', false);
                      }
                    }

                    else
                    {
                        if(data.folder_videos.length > 0)
                        {  
                            $('#move-btn').prop('disabled',true);  
                        }
                        else
                        {   
                            if($('#current-folder-id').val() == 1 && data.folder_videos_exist.length == 0 )
                            {
                                $('#move-btn').prop('disabled', true);
                            }
                            else
                            {
                                $('#move-btn').prop('disabled', false);
                            }
                        }
                    }
                    
                    
                    // $('#modal-left-side').append('<a class="nav-item nav-link active demo" href="javascript:void(0)" id='+value.id+'>'+value.folder_name+'</a>');

                    $('#modal-left-side').append('<div class="mt-2"><button type="button" class="btn darker_grey_btn px-5" id='+value.id+'>'+value.folder_name+'</button></div>');

                });
                var folder_key;
                var new_folder_input;
                if(data.sub_folders.length > 0)
                {
                    $(data.sub_folders).each( function(key,value) 
                    {
                        folder_key = key+1;
                        // $('#modal-right-side').append('<a class="nav-item nav-link active demo2 sub_folder" href="javascript:void(0)" id='+value['id']+'>'+value['folder_name']+'</a>');

                        $('#modal-right-side').append('<div class="mt-2"><button type="button" class="btn darker_grey_btn px-5 sub_folder" id='+value['id']+'>'+value['folder_name']+'</button></div>');
                        if(folder_key == data.sub_folders.length)
                        {
                            new_folder_input = '<input type="text" class="btn px-3 darker_grey_btn" placeholder="Enter folder name" required="" data-parsley-required-message="This field is required" name="folder_name" id="folder-name" style="display: none">';
                            $('#modal-right-side').append('<div class="mt-2">'+new_folder_input+'</div>');
                        }
                    });
                }
                else
                {
                    new_folder_input = '<input type="text" class="btn px-3 darker_grey_btn" placeholder="Enter folder name" required="" data-parsley-required-message="This field is required" name="folder_name" id="folder-name" style="display: none">';
                    $('#modal-right-side').append('<div class="mt-2">'+new_folder_input+'</div>');
                }
                
            }    
        },
        });
    }


    function renderActionDiv(add_question_url,edit_url)
    {
        $('.fixed').append('<div class="breadcumbs_container"><nav aria-label="breadcrumb"><ol class="breadcrumb" id="bottom-div"><li class="assign"><a href="#" data-toggle="modal" data-target="#assign-modal" class="assign">Assign</a></li><li class="add_question"><a href="'+add_question_url+'">Add Question</a></li><li class="move-to-folder-btn"><a href="#" id="'+$(this).attr('data-id')+'" data-toggle="modal" data-target="#folder-modal" id="move-to-folder-btn" class="move-to-folder-btn">Move to folder</a></li><li class="delete"><a href="#" id="'+$(this).attr('data-id')+'"  id="delete" class="delete">Delete</a></li></ol></nav></div>');
        // <li class="edit"><a href="'+edit_url+'">Edit</a></li>
    }

    $('input[name="action-checkbox"]').click(function()
    {
        // var checkboxes_checked = $('input:checkbox:checked').length;

        if($(this).prop("checked") == true && ( $(this).attr('data-checkbox-type') == 'video' || $(this).attr('data-checkbox-type') == 'folder') )
        {
            $('.fixed').empty();
            file_id_array = [];
            $('.files_checkbox').prop('checked',false);
            var checkboxes_checked = $('input:checkbox:checked').length;
            if(checkboxes_checked == 1 )
            {
                if($('input:checkbox:checked').attr('data-checkbox-type') == 'folder')
                {
                    var add_question_url = "";
                    var edit_url = base_path+'folder/'+$('input:checkbox:checked').attr('data-id')+'/'+'edit';
                    renderActionDiv(add_question_url,edit_url);

                    $('.fixed').show();
                    $('.add_question').hide();
                    $('.assign').hide();
                }
                else if($('input:checkbox:checked').attr('data-checkbox-type') == 'video')
                {
                    var content_id = $('input:checkbox:checked').attr('data-content-id');
                    if(content_id)
                    {
                        content_id = content_id;
                    }
                    else
                    {
                        content_id = 0;
                    }
                    var add_question_url = base_path+'video/'+$('input:checkbox:checked').attr('data-id')+'/'+'add-question/'+content_id;
                    var edit_url = base_path+'video/'+$('input:checkbox:checked').attr('data-id')+'/'+'edit/'+content_id;
                    renderActionDiv(add_question_url,edit_url);
                    $('.fixed').show();
                    if($('.folder_checkbox:checked').length == 0)
                    {
                        $('.assign').show();
                    }
                    else
                    {
                        $('.assign').hide();
                    }
                    $('.add_question').show();
                    $('.edit').show();
                }
            }
            else
            {
                renderActionDiv("","");
                $('.add_question').hide();
                $('.edit').hide();
                if($('.folder_checkbox:checked').length == 0)
                {
                    $('.assign').show();
                }
                else
                {
                    $('.assign').hide();
                }
            }
            
            

            if($(this).attr('data-checkbox-type') == 'video')
            {
                video_id_array.push($(this).attr('data-id'));
                content_id_array.push($(this).attr('data-content-id'));
            }
            else if($(this).attr('data-checkbox-type') == 'folder')
            {
                folder_id_array.push($(this).attr('data-id'));
            }
        }
        else if($(this).prop("checked") == false && ( $(this).attr('data-checkbox-type') == 'video' || $(this).attr('data-checkbox-type') == 'folder'))
        {
            file_id_array = [];
            $('.files_checkbox').prop('checked',false);
            var checkboxes_checked = $('input:checkbox:checked').length;
            if(checkboxes_checked == 1 )
            {
                if($('input:checkbox:checked').attr('data-checkbox-type') == 'folder')
                {   

                    $('.fixed').empty();
                    var add_question_url = "";
                    var edit_url = base_path+'folder/'+$('input:checkbox:checked').attr('data-id')+'/'+'edit';
                    $('.fixed').append('<div class="breadcumbs_container"><nav aria-label="breadcrumb"><ol class="breadcrumb" id="bottom-div"><li class="assign"><a href="#" data-toggle="modal" data-target="#assign-modal" class="assign">Assign</a></li><li class="add_question"><a href="'+add_question_url+'">Add Question</a></li><li class="move-to-folder-btn"><a href="#" id="'+$(this).attr('data-id')+'" data-toggle="modal" data-target="#folder-modal" id="move-to-folder-btn" class="move-to-folder-btn">Move to folder</a></li><li class="delete"><a href="#" id="'+$(this).attr('data-id')+'"  id="delete" class="delete">Delete</a></li></ol></nav></div>');
                    // <li class="edit"><a href="'+edit_url+'">Edit</a></li>
                    $('.fixed').show();
                    if($('.folder_checkbox:checked').length == 0)
                    {
                        $('.assign').show();
                    }
                    else
                    {
                        $('.assign').hide();
                    }
                    $('.add_question').hide();
                    $('.edit').show();
                }
                else if($('input:checkbox:checked').attr('data-checkbox-type') == 'video')
                {
                    $('.fixed').empty();
                    var content_id = $('input:checkbox:checked').attr('data-content-id');
                    if(content_id)
                    {
                        content_id = content_id;
                    }
                    else
                    {
                        content_id = 0;
                    }
                    var add_question_url = base_path+'video/'+$('input:checkbox:checked').attr('data-id')+'/'+'add-question/'+content_id;
                    var edit_url = base_path+'video/'+$('input:checkbox:checked').attr('data-id')+'/'+'edit/'+content_id;
                    $('.fixed').append('<div class="breadcumbs_container"><nav aria-label="breadcrumb"><ol class="breadcrumb" id="bottom-div"><li class="assign"><a href="#" data-toggle="modal" data-target="#assign-modal" class="assign">Assign</a></li><li class="add_question"><a href="'+add_question_url+'">Add Question</a></li><li class="move-to-folder-btn"><a href="#" id="'+$(this).attr('data-id')+'" data-toggle="modal" data-target="#folder-modal" id="move-to-folder-btn" class="move-to-folder-btn">Move to folder</a></li><li class="delete"><a href="#" id="'+$(this).attr('data-id')+'"  id="delete" class="delete">Delete</a></li></ol></nav></div>');
                    // <li class="edit"><a href="'+edit_url+'">Edit</a></li>
                    $('.fixed').show();
                    $('.edit').show();
                    $('.add_question').show();
                }
            }
            else if(checkboxes_checked > 1)
            {
                if($('.folder_checkbox:checked').length == 0)
                {
                    $('.assign').show();
                }
                else
                {
                    $('.assign').hide();
                }
            }
            else if(checkboxes_checked == 0)
            {
                $('.fixed').hide();
            }

            if($(this).attr('data-checkbox-type') == 'video')
            {
                video_id_array.splice($.inArray($(this).attr('data-id'), video_id_array), 1); 
                content_id_array.splice($.inArray($(this).attr('data-content-id'), content_id_array), 1); 
            }
            else if($(this).attr('data-checkbox-type') == 'folder')
            {
                folder_id_array.splice($.inArray($(this).attr('data-id'), folder_id_array), 1); 
            }
        }
        else if($(this).prop("checked") == true && $(this).attr('data-checkbox-type') == 'files')
        {   
            video_id_array = [];
            folder_id_array = [];
            content_id_array = [];

            file_id_array.push($(this).attr('data-id'));
            $('.fixed').empty();
            $('.action').prop('checked',false);
            $('.folder_checkbox').prop('checked',false);
            $('.fixed').append('<div class="breadcumbs_container"><nav aria-label="breadcrumb"><ol class="breadcrumb" id="bottom-div"><li class="move-to-folder-btn"><a href="#" id="'+$(this).attr('data-id')+'" data-toggle="modal" data-target="#folder-modal" id="move-to-folder-btn" class="move-to-folder-btn">Move to folder</a></li></ol></nav></div>');
            $('.fixed').show();
        }
        else if($(this).prop("checked") == false && $(this).attr('data-checkbox-type') == 'files')
        {
            video_id_array = [];
            folder_id_array = [];
            content_id_array = [];

            if($.inArray($(this).attr('data-id'), file_id_array) !== -1)
            {
                file_id_array.splice($.inArray($(this).attr('data-id'), file_id_array), 1);
            }

            $('.action').prop('checked',false);
            $('.folder_checkbox').prop('checked',false);
            if($('.files_checkbox:checked').length == 0)
            {
                $('.fixed').empty();
                $('.fixed').hide();
            }

        }
    });

    $('#create-new-folder-btn').on('click',function()
    {
        $(this).hide();
        $('#move-btn').hide();
        $('#folder-name').show();
        $('#create-folder-btn').show();
        $('#cancel-btn').show();
        $('#folder-name').val('');
    });

    $('#cancel-btn').on('click',function()
    {
        $(this).hide();
        $('#move-btn').show();
        $('#create-new-folder-btn').show();
        $('#folder-name').hide();
        $('#create-folder-btn').hide();
        $('#folder-name').val('');
    });

    $(document).on('keyup','#folder-name',function()
    {
        folder_name = $(this).val();
        if(folder_name)
        {
            $('#create-folder-btn').prop('disabled',false);
        }
        else
        {
            $('#create-folder-btn').prop('disabled',true);
        }
    });

    $(document).on('click','.move-to-folder-btn',function()
    {
        video_id = $(this).attr('id');
        renderFolders($('#current-folder-id').val());
    })


    $('#create-folder-btn').on('click',function()
    {
        $('#create-folder-loader').show();
        $('#create-folder-btn').hide();
        $('#folder-name').hide();
        $('#create-folder-btn').prop('disabled',true);

        return $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: "POST",
        url: base_path+'create-folder',
        data:
        {
            parent_folder_id :  $('#current-folder-id').val(),
            folder_name :  folder_name,
        },
        success:function(data)
        {
            
            if(data.status == true)
            {
                $('#create-folder-btn').prop('disabled',false);
                $('#create-folder-loader').hide();
                $('#move-btn').show();
                $('#create-new-folder-btn').show();
                renderFolders($('#current-folder-id').val());
            }    
        },
        });
    });

    $(document).on('click','.sub_folder',function()
    {
        var sub_folder_id = $(this).attr('id');
        $('#current-folder-id').val(sub_folder_id);
        renderFolders(sub_folder_id);
    });

    $(document).on('click','.back',function()
    {
        var previous_folder_id = $(this).attr('id');
        $('#current-folder-id').val(previous_folder_id);
        renderFolders(previous_folder_id);
    });

    $(document).on('click','#move-btn',function()
    {
        $(this).prop('disabled',false);
        
        return $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: "POST",
        url:base_path+'move-to-folder',
        data:
        {
            folder_id :  $('#current-folder-id').val(),
            // video_id :  video_id,
            video_id_array :  video_id_array,
            content_id_array :  content_id_array,
            folder_id_array : folder_id_array,
            file_id_array : file_id_array
        },
        success:function(data)
        {
            if(data.status == true)
            {
                $('#folder-modal').modal('toggle');
                Swal.fire({
                title: 'Awsm!',
                text: data.message,
                icon: 'success',
                }).then((result) => {
                // Reload the Page
                location.reload();
                });
               // location.reload();
            }    
        },
        });  
    });

    $(".modal").on("hidden.bs.modal", function()
    {
        $('#current-folder-id').val(1);
        $('#move-btn').show();
        $('#create-new-folder-btn').show();
        $('#folder-name').hide();
        $('#create-folder-btn').hide();
        $('#folder-name').val('');
        $('#my-classes-section').empty();
        $('#my-classes-section-file').empty();
    });

    // ............................ End Manage Move to Folders .................................. //
