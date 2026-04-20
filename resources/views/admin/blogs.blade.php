@extends('layouts.admin.master')
@section('content')
<style type="text/css">
 
.image-uploader {
    min-height: 10rem;
    border: 1px solid #d9d9d9;
    position: relative;
}

/* Style on hover */
.image-uploader.drag-over {
    background-color: #f3f3f3;
}

/* Hide the file input */
.image-uploader input[type="file"] {
    width: 0;
    height: 0;
    position: absolute;
    z-index: -1;
    opacity: 0;
}

/* Text container */
.image-uploader .upload-text {
    position: absolute;
    top: 0;
    right: 0;
    left: 0;
    bottom: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
}

.image-uploader .upload-text i {
    display: block;
    font-size: 3rem;
    margin-bottom: .5rem;
}

.image-uploader .upload-text span {
    display: block;
}

/* Hide the text if there is at least one uploaded image */
.image-uploader.has-files .upload-text {
    display: none;
}

/* Uploaded images container */
.image-uploader .uploaded {
    padding: .5rem;
    line-height: 0;
}

.image-uploader .uploaded .uploaded-image {
    display: inline-block;
    width: calc(16.6666667% - 1rem);
    padding-bottom: calc(16.6666667% - 1rem);
    height: 0;
    position: relative;
    margin: .5rem;
    background: #f3f3f3;
    cursor: default;
}
.ck-editor__editable_inline:not(.ck-comment__input *) {
    height: 300px;
    overflow-y: auto;
}
.image-uploader .uploaded .uploaded-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    position: absolute;
}

/* Delete image button */
.image-uploader .uploaded .uploaded-image .delete-image {
    display: none;
    cursor: pointer;
    position: absolute;
    top: .2rem;
    right: .2rem;
    border-radius: 50%;
    padding: .3rem;
    background-color: rgba(0, 0, 0, .5);
    -webkit-appearance: none;
    border: none;
}

.image-uploader .uploaded .uploaded-image:hover .delete-image {
    display: block;
}

.image-uploader .uploaded .uploaded-image .delete-image i {
    color: #fff;
    font-size: 1.4rem;
}

table.dataTable tbody td {
    word-break: break-word;
    vertical-align: top;
}

.cross-icon {
  cursor: pointer;
  position: absolute;
  top: -11px;
  right: 5px;
  background: #fff;
  box-shadow: 0px 0px 16px -4px #000;
  border-radius: 50%;
  height: 21px;
  width: 21px;
  display: flex;
  justify-content: center;
  align-items: center;
  font-size: 15px;
}

.edit-blog-img{
  height: 100px;
  width: 100px;
  object-fit: cover;
  object-position: center;
}

</style>
<!-- Content Header (Page header) -->

    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-4 col-md-2 mb-2">
            <button type="button" class="btn btn-primary btn-block" data-toggle="modal" data-target="#create-folder-modal"><i class="fa fa-plus"></i>&nbsp;&nbsp;Create Folder
          </div>

          <div class="col-sm-2 col-md-2 mb-2">
            <button type="button" class="btn btn-primary btn-block add_blogs" data-toggle="modal" data-target="#add-tutorial-modal" data-backdrop="static" data-keyboard="false"><i class="fa fa-plus"></i>&nbsp;&nbsp;Add Blog
          </div>
        </div>
      </div>
    </div>

    <!-- /.content-header -->
    <section class="content">
      <input type="hidden" name="" id="edit-folder-id" value="">
      <div class="container-fluid">
        @if (session()->has('message'))
        <div class="alert alert-info note-text" id="message">
        {{ session('message') }}
        </div>
        @endif
         <div class="row">
        @foreach($folders as $folder)
        <div class="col-12 col-sm-6 col-md-3 href_class">
           <div class="info-box">
             <span class="info-box-icon bg-danger elevation-1"><i class="far fa-folder"></i></span>
             <div class="d-flex justify-content-between pl-2 align-items-center" style="flex: 1" >
               <a href="{{url('admin/blogs')}}/{{$folder['id']}}" class="curriculums_folder" data-toggle="tooltip" data-placement="top" title="{{$folder['folder_name']}}">

                  <span class="">{{\Illuminate\Support\Str::limit($folder['folder_name'],50,$end='....')}}</span>
                     
                    <!-- <span class="info-box-number">
                      10
                      <small>%</small>
                    </span> -->
                
                  <!-- /.info-box-content -->
                </a>

                <span class="info-box-number">
                  <i class="fa fa-edit edit_folder_name" data-id="{{$folder['id']}}" data-folder-name="{{$folder['folder_name']}}" style="cursor: pointer;" data-toggle="modal" data-target="#edit-folder-name-modal"></i>
                  <i class="fa fa-trash delete_blog_folder" data-id="{{$folder['id']}}" style="cursor: pointer;"></i>
                </span>
             </div>
          </div>
            <!-- /.info-box -->
        </div>
        @endforeach 
        </div>
        <!-- Info boxes -->
        <livewire:admin.blogs-table />
      </div>
    </section>

<!-- Create Folder Modal -->
  <div class="modal fade" id="add-tutorial-modal">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Add Blog</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        
        <!-- Modal body -->
          <div class="modal-body">

            <form id="add-blog" method="POST" action="{{ url('admin/add-blog') }}" enctype="multipart/form-data">
               @csrf
            <div class="form-group">
            <label for="exampleInputEmail1">Heading</label>
            <input type="text" class="form-control" name="heading" id="heading" placeholder="Enter heading"  value="" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required">
            </div>

            <div class="form-group">
            <label for="exampleInputEmail1">Sub Heading</label>
            <input type="text" class="form-control" name="sub_heading" id="sub-heading" placeholder="Enter sub heading"  value="" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required">
            </div>
            <div class="form-group">
              <label for="exampleInputEmail1">Images</label>
              <div class="input-images"></div>
            </div>
            <div class="form-group">
            <label for="exampleInputEmail1">Video Url</label>
            <input type="text" class="form-control" name="video_url" id="video-url" placeholder="Enter youtube video url"  value=""   data-parsley-trigger="focusout" data-parsley-required-message="This field is required">
            </div>
            <div class="form-group">
            <label for="exampleInputEmail1">Content</label>
            <textarea  class="form-control" id="content" placeholder="Enter Content"  value="" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required" name="content"></textarea>
            </div>
            <div class="form-group">
            <label for="exampleInputEmail1">Folder</label>
            <select  class="form-control" name="folder" id="folder">
              <option value="" selected>Select Folder</option>
              @foreach($folders as $folder)
              <option value="{{$folder['id']}}">{{$folder['folder_name']}}</option>
              @endforeach
            </select>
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

<!-- Edit folder Name Modal -->
  <div class="modal fade" id="edit-folder-name-modal">
    <div class="modal-dialog">
      <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Edit Folder</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        
        <!-- Modal body -->
        <div class="modal-body">

          <div class="form-group">
          <label for="exampleInputEmail1">Folder Name</label>
          <input type="text" class="form-control" name="folder_name" id="edit-folder-text" placeholder="Enter Folder name"  value="" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required">
          </div>
        </div>                        
        <!-- Modal footer -->
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" id="edit-folder-name-btn">Update</button>
        </div>  
      </div>
    </div>
  </div>

  <div class="modal fade" id="edit-blog-modal">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Edit Blog</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        
        <!-- Modal body -->
          <div class="modal-body">

            <form id="edit-blog" method="POST" action="{{ url('admin/edit-blog') }}" enctype="multipart/form-data">
               @csrf
            <input type="hidden" name="remove_img[]">
            <input type="hidden" name="blog_id" id="edit_blog_id">
            <input type="hidden" name="blog_edit_section" value="home">
            <div class="form-group">
            <label for="exampleInputEmail1">Heading</label>
            <input type="text" class="form-control" name="heading" id="edit-heading" placeholder="Enter heading"  value="" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required">
            </div>

            <div class="form-group">
            <label for="exampleInputEmail1">Sub Heading</label>
            <input type="text" class="form-control" name="sub_heading" id="edit-sub-heading" placeholder="Enter sub heading"  value="" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required">
            </div>
            <div class="form-group">
              <label for="exampleInputEmail1">Images</label>
              <div class="input-images-edit"></div>
              <div id="image-div" class="mt-4 d-flex" style="flex-wrap: wrap;"></div>
            </div>
            <div class="form-group">
            <label for="exampleInputEmail1">Video Url</label>
            <input type="text" class="form-control" name="video_url" id="edit-video-url" placeholder="Enter youtube video url"  value=""   data-parsley-trigger="focusout" data-parsley-required-message="This field is required">
            </div>
            <div class="form-group">
            <label for="exampleInputEmail1">Content</label>
            <div id="textarea-div"></div>
           <!--  <textarea  class="form-control" id="edit_content" placeholder="Enter Content"   required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required" name="edit_content"></textarea> -->
            </div>
            <div class="form-group">
            <label for="exampleInputEmail1">Folder</label>
            <select  class="form-control" name="folder" id="edit-blog-folder">
              <option value="" selected>Select Folder</option>
              @foreach($folders as $folder)
              <option value="{{$folder['id']}}">{{$folder['folder_name']}}</option>
              @endforeach
            </select>
          </div>
          </div> 
          <!-- Modal footer -->
          <div class="modal-footer">
            <button type="submit" class="btn btn-primary" id="edit-blog-btn">Edit</button>
          </div>  
        </form>                       
      </div>
    </div>
  </div>

  <!-- Create Folder Modal -->
    <div class="modal fade" id="create-folder-modal">
      <div class="modal-dialog">
        <div class="modal-content">
          <!-- Modal Header -->
          <div class="modal-header">
            <h4 class="modal-title">Create Folder</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
          </div>
          
          <!-- Modal body -->
          <div class="modal-body">

            <div class="form-group">
            <label for="exampleInputEmail1">Folder name</label>
            <input type="text" class="form-control" name="folder_name" id="folder-name" placeholder="Enter Folder Name"  value="" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required">
            </div>
          </div>                        
          <!-- Modal footer -->
          <div class="modal-footer">
            <button type="button" class="btn btn-primary" id="create-folder-btn">Create</button>
          </div>  
        </div>
      </div>
    </div> 

@endsection

@push('scripts')
<!-- <script src="https://cdn.ckeditor.com/4.20.1/standard/ckeditor.js"></script> -->
<script type="text/javascript">
// CKEDITOR.replace( 'content' ,{
//   removeButtons: 'Image',
//   extraPlugins: 'colorbutton,colordialog,font,justify'
//   });

ClassicEditor.create( document.querySelector( '#content' ), editorConfig)
.then( editor=> {
    blogEditor =  editor
} )
.catch( error => {
    console.error(Object.values(error ));
} );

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

$('#add-blog').parsley();
$('#edit-blog').parsley();
// $('input').parsley();
// $('textarea').parsley();

 var table = '';

  $(document).on('click','.delete-blog', function()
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
            url:"{{ url('admin/delete-blog') }}",
            data:
            {
              blog_id :  $(this).attr('data-id'),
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

  $("#add-tutorial-modal").on("hidden.bs.modal", function()
  {
    // CKupdate();
    $(this).find('.input-images').empty()
    $(this).find("inp ut[type=text]")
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
    $('#folder').val('');
  });

  $("#edit-blog-modal").on("hidden.bs.modal", function()
  {
    // CKupdate();
    //  CKEDITOR.instances.edit_content.destroy();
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
    .end()
    $('#edit-blog-folder').val('');
  });

  (function ($) {

    $.fn.imageUploader = function (options) {

        // Default settings
        let defaults = {
            preloaded: [],
            imagesInputName: 'images',
            preloadedInputName: 'preloaded',
            label: 'Click to browse image'
        };

        // Get instance
        let plugin = this;

        // Set empty settings
        plugin.settings = {};

        // Plugin constructor
        plugin.init = function () {

            // Define settings
            plugin.settings = $.extend(plugin.settings, defaults, options);

            // Run through the elements
            plugin.each(function (i, wrapper) {

                // Create the container
                let $container = createContainer();

                // Append the container to the wrapper
                $(wrapper).append($container);

                // Set some bindings
                // $container.on("dragover", fileDragHover.bind($container));
                // $container.on("dragleave", fileDragHover.bind($container));
                // $container.on("drop", fileSelectHandler.bind($container));

                // If there are preloaded images
                if (plugin.settings.preloaded.length) {

                    // Change style
                    $container.addClass('has-files');

                    // Get the upload images container
                    let $uploadedContainer = $container.find('.uploaded');

                    // Set preloaded images preview
                    for (let i = 0; i < plugin.settings.preloaded.length; i++) {
                        $uploadedContainer.append(createImg(plugin.settings.preloaded[i].src, plugin.settings.preloaded[i].id, true));
                    }

                }

            });

        };


        let dataTransfer = new DataTransfer();

        let createContainer = function () {

            // Create the image uploader container
            let $container = $('<div>', {class: 'image-uploader'}),

                // Create the input type file and append it to the container
                $input = $('<input>', {
                    type: 'file',
                    id: plugin.settings.imagesInputName + '-' + random(),
                    name: plugin.settings.imagesInputName + '[]',
                    multiple: '',
                    accept :"image/jpg,image/jpeg,image/png" ,
                    required: '',
                    "data-parsley-required-message": "This field is required",
                    "data-parsley-trigger":"change"
                }).appendTo($container),

                // Create the uploaded images container and append it to the container
                $uploadedContainer = $('<div>', {class: 'uploaded'}).appendTo($container),

                // Create the text container and append it to the container
                $textContainer = $('<div>', {
                    class: 'upload-text'
                }).appendTo($container),

                // Create the icon and append it to the text container
                $i = $('<i>', {class: 'fa fa-cloud-upload'}).appendTo($textContainer),

                // Create the text and append it to the text container
                $span = $('<span>', {text: plugin.settings.label}).appendTo($textContainer);


            // Listen to container click and trigger input file click
            $container.on('click', function (e) {
                // Prevent browser default event and stop propagation
                prevent(e);

                // Trigger input click
                $input.trigger('click');
            });

            // Stop propagation on input click
            $input.on("click", function (e) {
                e.stopPropagation();
            });

            // Listen to input files changed
            $input.on('change', fileSelectHandler.bind($container));

            return $container;
        };


        let prevent = function (e) {
            // Prevent browser default event and stop propagation
            e.preventDefault();
            e.stopPropagation();
        };

        let createImg = function (src, id) {

            
            // Create the upladed image container
            let $container = $('<div>', {class: 'uploaded-image'}),

                // Create the img tag
                $img = $('<img>', {src: src}).appendTo($container);

                // Create the delete button
                $button = $('<button>', {class: 'delete-image',"data-id":id}).appendTo($container),

                // Create the delete icon
                $i = $('<i>', {class: 'fa fa-close'}).appendTo($button);

            // If the images are preloaded
            if (plugin.settings.preloaded.length) {

                // Set a identifier
                $container.attr('data-preloaded', true);

                // Create the preloaded input and append it to the container
                let $preloaded = $('<input>', {
                    type: 'hidden',
                    name: plugin.settings.preloadedInputName + '[]',
                    value: id
                }).appendTo($container)

            } else {

                // Set the identifier
                $container.attr('data-index', id);

            }

            // Stop propagation on click
            $container.on("click", function (e) {
                // Prevent browser default event and stop propagation
                prevent(e);
            });

            // Set delete action
            $button.on("click", function (e) {
                // Prevent browser default event and stop propagation
                prevent(e);

                var data_id = $(this).attr('data-id');
                
                // If is not a preloaded image
                // if ($container.data('index')) {
                if (data_id) {

                    // Get the image index
                    let index = parseInt($container.data('index'));

                    // Update other indexes
                    $(document).find('.uploaded-image[data-index]').each(function (i, cont) {
                     
                        if (i > index) {
                            // $(cont).attr('data-index', i);
                            $(cont).attr('data-index', i - 1);
                            $(cont).find('.delete-image').attr('data-id', i - 1);
                        }
                    });

                    
                    // Remove the file from input
                    // dataTransfer.items.remove(index);
                    dataTransfer.items.remove(data_id);
                    if(dataTransfer.items.length <= 0){
                      total_len = 0;
                    }
                }

                // Remove this image from the container
                $container.remove();

                // If there is no more uploaded files
                if (!$container.find('.uploaded-image').length) {

                    // Remove the 'has-files' class
                    $container.removeClass('has-files');

                }

                if($(document).find('.uploaded-image').length == 0){
                  $('.upload-text').show().css({"display":"flex"});
                }
                else{
                  $('.upload-text').hide().css({"display":"none"});
                }

               
                $input = $container.find('input[type="file"]');
                $input.prop('files', dataTransfer.files);

            });
            return $container;
        };

        let fileDragHover = function (e) {

            // Prevent browser default event and stop propagation
            prevent(e);

            // Change the container style
            if (e.type === "dragover") {
                $(this).addClass('drag-over');
            } else {
                $(this).removeClass('drag-over');
            }
        };

        let fileSelectHandler = function (e) {

            // Prevent browser default event and stop propagation
            prevent(e);

            // Get the jQuery element instance
            let $container = $(this);

            // Change the container style
            $container.removeClass('drag-over');

            // Get the files
            let files = e.target.files || e.originalEvent.dataTransfer.files;

            // Makes the upload
            if(files.length > 4)
            {
              Toast.fire({
              icon: 'error',
              title: 'Only 4 images can be upload.'
              })
              return;
              
            }
            setPreview($container, files);
        };

        var total_len = 0;
        let setPreview = function ($container, files) {

             $('.upload-text').hide().css({"display":"none"});
            // Add the 'has-files' class
            $container.addClass('has-files');

            // Get the upload images container
            let $uploadedContainer = $container.find('.uploaded'),

                // Get the files input
                $input = $container.find('input[type="file"]');

            // Run through the files
            
            $(files).each(function (i, file) {
                
                
                // Add it to data transfer
                if(dataTransfer.items.length > 3)
                {
                  Toast.fire({
                  icon: 'error',
                  title: 'Only 4 images can be upload.'
                  })
                  return;
                  
                }

                else if(Math.round(file.size / (1024 * 1024)) > 4)
                {
                  Toast.fire({
                    icon: 'error',
                    title: 'Image size must be equal or less than 4 MB.'
                    })
                    return;
                }
                else
                {
                  dataTransfer.items.add(file);
                  var reader = new FileReader();
                  reader.onload = function(e) {

                  // total_len =  dataTransfer.items.length;
                  console.log(file);

                  $uploadedContainer.append(createImg(e.target.result, total_len));
                  total_len++;
                  }
                  reader.readAsDataURL(file);
                  // Set preview
                }
                
            });

            // Update input files
            console.log(dataTransfer.files);
                  
            $input.prop('files', dataTransfer.files);

        };

        // Generate a random id
        let random = function () {
            return Date.now() + Math.floor((Math.random() * 100) + 1);
        };

        this.init();

        // Return the instance
        return this;
    };

}(jQuery));

// $('.input-images').imageUploader();

$(document).on('click','.add_blogs',function()
{
  $('.input-images').imageUploader();
  $('#content').attr('required', '');
});

// function CKupdate(){
//     for ( instance in CKEDITOR.instances ){
//         CKEDITOR.instances[instance].updateElement();
//         CKEDITOR.instances[instance].setData('');

//     }
// }

  // CKEDITOR.on('instanceReady', function () 
  // {
  //   console.log(1111111111111111)
  //     $.each(CKEDITOR.instances, function (instance) {
  //         CKEDITOR.instances[instance].on("change", function (e) {
  //             console.log(CKEDITOR.instances[instance]['name']);
  //             for (instance in CKEDITOR.instances) {
  //                 CKEDITOR.instances[instance].updateElement();
                  
  //                 if($('#'+CKEDITOR.instances[instance]['name']).length )
  //                 {               
  //                     $('#'+CKEDITOR.instances[instance]['name']).parsley().validate();
  //                 }
                  
  //             }
  //         });
  //     });  
  // });

  // DataTable replaced by Livewire component

  var image_array = [];
  $(document).on('click','.edit-blog',function()
  {
    count = 0;
    var blog_id = $(this).attr('data-id');
    return $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type: "GET",
      url:"{{ url('admin/get-blog') }}"+'/'+blog_id,
  
      success:function(data)
      {
        if(data.status == true)
        {
          image_array = [];
          $('#image-div').empty();
          $('.input-images-edit').imageUploader();
          $('#edit_blog_id').val(data.data.id);
          $('#edit-heading').val(data.data.heading);
          $('#edit-sub-heading').val(data.data.sub_heading);
         
          $('#textarea-div').html('<textarea class="form-control  placeholder="Enter your question here......" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required" id="edit_content" name="edit_content">'+data.data.content+'</textarea>');
          // CKEDITOR.replace('edit_content',{
          //   removeButtons: 'Image',
          //   extraPlugins: 'colorbutton,colordialog,font,justify'
          //   });
  
          ClassicEditor.create( document.querySelector( '#edit_content' ), editorConfig)
            .then( editor=> {
                editBlogEditor =  editor
            } )
            .catch( error => {
                console.error(Object.values(error ));
            } );
          $('#edit_content').attr('required', '');
      
          $('#edit-blog-modal').modal( {backdrop: 'static',
          keyboard: false},'toggle');
          $('input[type="file"]').removeAttr('required');
          $(data.data.blog_media).each(function(i,data)
          {
            if(data.media_type =='video'){
               $('#edit-video-url').val(data.media);
            }

            if(data.media_type =='image')
            {
              image_array.push(data.media);
              var image_url = "{{ url('/') }}"+"/blog-images/"+data.media;
              var html = "<div class='position-relative mb-4'><img loading="lazy" src="+image_url+" width='105' height='120' class='mr-3 img_"+data.id+" edit-blog-img'><span style='cursor:pointer;' data-id="+data.id+" class='remove_img cross-icon'><i class='fa fa-times' aria-hidden='true'></i></span></div>";
              $('#image-div').append(html);
            }
            console.log(data);
          });
        }  
      },
    });

  });

  var img_id_array = [];
  var count = 0;
  $(document).on('click','.remove_img',function(){
    count++;
    console.log(count);
    console.log(image_array.length);
    var img_id = $(this).attr('data-id');
    img_id_array.push(img_id);
    $('.img_'+img_id).remove();
    $(this).remove();
    $('[name="remove_img[]"]').val(img_id_array); 

    
    if(count == image_array.length)
    {
      $('input[type="file"]').attr("required", '');
    }
    
  });

  $('#create-folder-btn').click(function () 
  {
    var isValid = true;
    $('#create-folder-modal input').each( function() 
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
        url:"{{url('admin/create-blog-folder')}}",
        data : 
        { 
          folder_name :  $('#folder-name').val(),
        },
        success: function(data) 
        {
          if(data.status == true)
          {
            $('#create-folder-modal').modal('toggle');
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

  $('#edit-folder-name-btn').on('click',function()
  {
      var isValid = true;
      $('#edit-folder-name-modal input').each( function() 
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
          url:"{{url('admin/edit-blog-folder')}}",
          data : 
          { 
            folder_id :  $('#edit-folder-id').val(),
            folder_name : $('#edit-folder-text').val()
          },
          success: function(data) 
          {
            if(data.status == true)
            {
              $('#edit-folder-name-modal').modal('toggle');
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

  $('.edit_folder_name').on('click',function()
  {
    $('#edit-folder-text').val('');
    var folder_name = $(this).attr('data-folder-name');
    $('#edit-folder-text').val(folder_name);
    $('#edit-folder-id').val($(this).attr('data-id'));
  });

  $('.delete_blog_folder').click(function()
  {   
      Swal.fire({
        title: 'Are you sure?',
        text: "You want to delete this folder, if yes then all the content related to this folder will be permanently deleted.",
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
            url:"{{ url('admin/delete-blog-folder') }}",
            data:
            {
              folder_id :  $(this).attr('data-id'),
            },
            success:function(data)
            {
              if(data.status == true)
              {
                Toast.fire({
                  icon: 'success',
                  title: data.message
                })
                window.location.reload();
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

  $("#create-folder-modal").on("hidden.bs.modal", function()
  {
    $(this).find("input[type=text]")
    .val('')
    .removeClass('parsley-error')
    .end()
    .find('.parsley-required').text('')
    .end();
  });

  $("#edit-folder-name-modal").on("hidden.bs.modal", function()
  {
    $(this).find("input[type=text]")
    .val('')
    .removeClass('parsley-error')
    .end()
    .find('.parsley-required').text('')
    .end();
  });


</script>
@endpush