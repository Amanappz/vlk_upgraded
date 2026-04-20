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

.edit-review-img{
  height: 100px;
  width: 100px;
  object-fit: cover;
  object-position: center;
}

 

</style>
<!-- Content Header (Page header) -->
  <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          
         
        </div>
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content-header -->
    <section class="content">
      <div class="container-fluid">
        @if (session()->has('message'))
        <div class="alert alert-info note-text" id="message">
        {{ session('message') }}
        </div>
        @endif
        <div class="card card-primary">
            <div class="card-header card-body">
              <h3 class="card-title">Edit Logo</h3>
            </div>
        <form id="edit-logo" method="POST" action="{{ url('admin/edit-logo') }}" enctype="multipart/form-data">
           @csrf
          <div class="card-body">
            <div class="form-group">
              <label for="exampleInputEmail1">Logo Image (Height: 68px & Width: 170 | Type: jpge,jpg,png,svg)</label>
              <div class="input-images"></div>
              @if(isset($logo_setting->image))
              <div id="image-div" class="mt-4 d-flex" style="flex-wrap: wrap;">
                <div class='position-relative mb-4'><img loading="lazy" src="{{ asset('assets/dist/img') }}/{{$logo_setting->image}}" class='mr-3"'></div>
              </div>
              @endif
            </div>
             @if($errors->has('image.*'))
              <div class="error">{{ $errors->first('image.*') }}</div>
              @endif
          </div>
               
          <div class="card-footer">
            <button type="submit" class="btn btn-primary">Submit</button>
          </div>
        </form>
      </div>
      </div>
    </section>

@endsection

@push('scripts')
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
$('.error').slideDown(function() {
  setTimeout(function() {
  $('.error').slideUp();
  }, 3000);
});

$('#edit-logo').parsley();

 

(function ($) {

    $.fn.imageUploader = function (options) {

        // Default settings
        let defaults = {
            preloaded: [],
            imagesInputName: 'image',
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
                    accept :"image/jpg,image/jpeg,image/png,image/svg" ,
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
            if(files.length > 1)
            {
              Toast.fire({
              icon: 'error',
              title: 'Only 1 image can be upload.'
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
                if(dataTransfer.items.length > 0)
                {
                  Toast.fire({
                  icon: 'error',
                  title: 'Only 1 image can be upload.'
                  })
                  return;
                  
                }

                else if(Math.round(file.size / (1024 * 1024)) > 2)
                {
                  Toast.fire({
                    icon: 'error',
                    title: 'Image size must be equal or less than 2 MB.'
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

$('.input-images').imageUploader();

</script>
@endpush