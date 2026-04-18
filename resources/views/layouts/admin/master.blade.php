<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="base-url" content="{{ asset('/') }}">
  <title>Visual Learning Kids| Admin</title>

  <!-- <link rel="icon" href="{{ asset('assets/dist/img/icon.png') }}"> -->
  <link rel="icon" href="{{ asset('assets/dist/img/logo.svg') }}">
  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome-free/css/all.min.css') }}">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="{{ asset('assets/plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{ asset('assets/dist/css/admin/adminlte.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/dist/css/admin/main.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/dist/css/parsley.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/dist/css/admin/custom.css') }}?v=4.0">
  <!-- SweetAlert2 -->
  <link rel="stylesheet" href="{{ asset('assets/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css') }}">
  <!-- Toastr -->
  <link rel="stylesheet" href="{{ asset('assets/plugins/toastr/toastr.min.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/noUiSlider/14.6.3/nouislider.css" integrity="sha512-XXtRBFtk/QfR8GEWwQPYjrQBHQwjidXg0wo8HJi9YOaFycWqd2uWkjJoAyx8Mb/+H8uhvmf70EAIxDnQxrwrvw==" crossorigin="anonymous" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link href = "https://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css" rel = "stylesheet">
  
   {{-- DataTables removed — replaced with Livewire table components --}}
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.8.0/css/bootstrap-datepicker.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/css/intlTelInput.css" integrity="sha512-gxWow8Mo6q6pLa1XH/CcH8JyiSDEtiwJV78E+D+QP0EVasFs8wKXq16G8CLD4CJ2SnonHr4Lm/yY2fSI2+cbmw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/42.0.1/ckeditor5.css">
  <link rel="stylesheet" href="{{ asset('css/ckeditor.css') }}">
  @livewireStyles
  {{-- Alpine.js is bundled with Livewire — do NOT load separately --}}
  @stack('head')
</head>
<div id="overlay">
  <div class="cv-spinner">
    <span class="spinner"></span>
  </div>
</div>
<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed">
<div class="wrapper">
  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="index3.html" class="nav-link">Home</a>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <!-- Messages Dropdown Menu -->
      
      <!-- Notifications Dropdown Menu -->
      <li class="nav-item">
          <button type="button" class="btn btn-primary btn-block" data-toggle="modal" data-target="#change-password-admin-modal"><i class="fa fa-user-secret"></i>&nbsp;&nbsp;Change Password
      </li>
      <li class="nav-item">
        <a class="nav-link"  href="{{ url('logout') }}" >
          Logout
        </a>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->
  
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    
      @include('layouts.admin.sidebar')

      @yield('content')

      @include('layouts.admin.footer')
  </div>
  <!-- /.content-wrapper -->

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
  <div class="modal fade" id="change-password-admin-modal">
      <div class="modal-dialog">
      <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Create Password</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        
        <form id="change-password-admin-form">
          <div class="modal-body">
            <div class="form-group">
              <label for="exampleInputEmail1">Old Password</label>
              <input type="password" class="form-control" placeholder="Password" required=""  data-parsley-trigger="change" data-parsley-required-message="This password field is required" data-parsley-pattern="/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[a-zA-Z]).{8,}$/" data-parsley-pattern-message="Password must be 8 character or more and<br><br>Password should contain 1 alphabet(uppercase),1 alphabet(lowercase),<br><br>1 special character and 1 numeric." name="old_password">
            </div>    
            <div class="form-group">
              <label for="exampleInputEmail1">New Password</label>
              <input id="new_password" type="password" class="form-control" placeholder="Password" required=""  data-parsley-trigger="change" data-parsley-required-message="This password field is required" data-parsley-pattern="/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[a-zA-Z]).{8,}$/" data-parsley-pattern-message="Password must be 8 character or more and<br><br>Password should contain 1 alphabet(uppercase),1 alphabet(lowercase),<br><br>1 special character and 1 numeric." name="new_password">
            </div>    
            <div class="form-group">
              <label for="exampleInputEmail1">Confirm new Password</label>
              <input type="password" class="form-control" placeholder="Password" required=""  data-parsley-trigger="change"  data-equalto="#new_password" data-parsley-required-message="This password field is required" data-parsley-pattern="/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[a-zA-Z]).{8,}$/" data-parsley-pattern-message="Password must be 8 character or more and<br><br>Password should contain 1 alphabet(uppercase),1 alphabet(lowercase),<br><br>1 special character and 1 numeric." name="confirm_new_password">
            </div>                        
          </div>
        </form>               
        <!-- Modal footer -->
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" id="change-password-admin-btn">Change</button>
        </div>  
      </div>
    </div>
  </div> 
  
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->
<!-- jQuery -->
<script type="importmap">
    {
        "imports": {
            "ckeditor5": "https://cdn.ckeditor.com/ckeditor5/42.0.1/ckeditor5.js",
            "ckeditor5/": "https://cdn.ckeditor.com/ckeditor5/42.0.1/"
        }
    }
</script>
<script type="module" async>
import {
	ClassicEditor,AccessibilityHelp,Alignment,AutoLink,Autosave,BlockQuote,Bold,Code,CodeBlock,Essentials,FontBackgroundColor,FontColor,FontFamily,FontSize,GeneralHtmlSupport,Heading,Highlight,HorizontalLine,Indent,IndentBlock,Italic,Link,List,ListProperties,Paragraph,RemoveFormat,SelectAll,SpecialCharacters,SpecialCharactersArrows,SpecialCharactersCurrency,SpecialCharactersEssentials,SpecialCharactersLatin,SpecialCharactersMathematical,SpecialCharactersText,Strikethrough,Style,Subscript,Superscript,Table,TableCaption,TableCellProperties,TableColumnResize,TableProperties,TableToolbar,TodoList,Underline,Undo,ImageBlock,ImageInsert,SimpleUploadAdapter
} from 'ckeditor5';
  window.ClassicEditor = ClassicEditor;
  window.AccessibilityHelp = AccessibilityHelp;
  window.Alignment = Alignment;
  window.AutoLink = AutoLink;
  window.Autosave = Autosave;
  window.BlockQuote = BlockQuote;
  window.Bold = Bold;
  window.Code = Code;
  window.CodeBlock = CodeBlock;
  window.Essentials = Essentials;
  window.FontBackgroundColor = FontBackgroundColor;
  window.FontColor = FontColor;
  window.FontFamily = FontFamily;
  window.FontSize = FontSize;
  window.GeneralHtmlSupport = GeneralHtmlSupport;
  window.Heading = Heading;
  window.Highlight = Highlight;
  window.HorizontalLine = HorizontalLine;
  window.Indent = Indent;
  window.IndentBlock = IndentBlock;
  window.Italic = Italic;
  window.Link = Link;
  window.List = List;
  window.ListProperties = ListProperties;
  window.Paragraph = Paragraph;
  window.RemoveFormat = RemoveFormat;
  window.SelectAll = SelectAll;
  window.SpecialCharacters = SpecialCharacters;
  window.SpecialCharactersArrows = SpecialCharactersArrows;
  window.SpecialCharactersCurrency = SpecialCharactersCurrency;
  window.SpecialCharactersEssentials = SpecialCharactersEssentials;
  window.SpecialCharactersLatin = SpecialCharactersLatin;
  window.SpecialCharactersMathematical = SpecialCharactersMathematical;
  window.SpecialCharactersText = SpecialCharactersText;
  window.Strikethrough = Strikethrough;
  window.Style = Style;
  window.Subscript = Subscript;
  window.Superscript = Superscript;
  window.Table = Table;
  window.TableCaption = TableCaption;
  window.TableCellProperties = TableCellProperties;
  window.TableColumnResize = TableColumnResize;
  window.TableProperties = TableProperties;
  window.TableToolbar = TableToolbar;
  window.TodoList = TodoList;
  window.Underline = Underline;
  window.Undo = Undo;
  window.ImageBlock = ImageBlock
  window.ImageInsert = ImageInsert
  window.SimpleUploadAdapter = SimpleUploadAdapter
</script>  
<script src="{{asset('assets/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('assets/dist/js/parsley.js') }}"></script>
<script src = "https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>
<!-- Bootstrap -->
<script src="{{asset('assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<!-- overlayScrollbars -->
<script src="{{asset('assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>
<!-- AdminLTE App -->
<script src="{{asset('assets/dist/js/admin/adminlte.js') }}"></script>

<!-- PAGE PLUGINS -->
<!-- jQuery Mapael -->
<script src="{{asset('assets/plugins/jquery-mousewheel/jquery.mousewheel.js') }}"></script>
<script src="{{asset('assets/plugins/raphael/raphael.min.js') }}"></script>
<script src="{{asset('assets/plugins/jquery-mapael/jquery.mapael.min.js') }}"></script>
<script src="{{asset('assets/plugins/jquery-mapael/maps/usa_states.min.js') }}"></script>
<!-- SweetAlert2 -->
<script src="{{asset('assets/plugins/sweetalert2/sweetalert2.min.js') }}"></script>
<!-- Toastr -->
<script src="{{asset('assets/plugins/toastr/toastr.min.js') }}"></script>

<!-- AdminLTE for demo purposes -->
<script src="{{asset('assets/dist/js/admin/demo.js') }}"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="{{asset('assets/dist/js/admin/pages/dashboard2.js') }}"></script>
 <script src="https://www.youtube.com/iframe_api"></script>
 <script src="https://cdn.ckeditor.com/4.16.0/standard-all/ckeditor.js">  </script>
 <script>
   // Disable CKEditor version check warning globally
   if (typeof CKEDITOR !== 'undefined') {
     CKEDITOR.config.versionCheck = false;
   }
 </script>
 
 {{-- DataTables JS removed — replaced with Livewire table components --}}
 
 <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.8.0/js/bootstrap-datepicker.js"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/intlTelInput.js" integrity="sha512-Re9cWc8hkn7aWsPHHlX+FusmIyrNeKQy17imsq9KxIPauDx1XGnBhJn7+ItWi7fwT35i+81pDJGQtolFwnUXZg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
 <script type="text/javascript">

  $('#change-password-admin-form').parsley();
  var Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000
    });
  $('#change-password-admin-btn').on('click',function()
  {
    $('#change-password-admin-form').parsley().validate();
      if($('#change-password-admin-form').parsley().isValid())
      {
        $("#change-password-admin-btn").text("Please Wait.....");
        $("#change-password-admin-btn").attr('disabled', true);
        resetErrors();
        var form_data = $('#change-password-admin-form').serialize();
        console.log(form_data);
        $.ajax({
          headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          method:"POST",
          url:"{{url('admin/change-password')}}",
          data: form_data,
          success: function(data) 
          {
            $("#change-password-admin-btn").attr('disabled', false);
            $("#change-password-admin-btn").text("Change");
            if(data.status == true)
            {
              $('#change-password-admin-modal').modal('toggle');
              Toast.fire({
                icon: 'success',
                title: data.message
                })
            }else{
              Toast.fire({
                icon: 'error',
                title: data.message
              })
            }
          },
          error: function (response) 
          {
            $("#change-password-admin-btn").attr('disabled', false);
            $("#change-password-admin-btn").text("Change");
            $.each(response.responseJSON.errors, function(i, v) {
            var msg = '<label class="error" for="'+i+'">'+v+'</label>';
            $('input[name="' + i + '"], select[name="' + i + '"]').addClass('inputTxtError').after(msg);
                    });
            var keys = Object.keys(response);
            $('input[name="'+keys[0]+'"]').focus();
          }
        });    
      }
  });

  function resetErrors() {
    $('form input, form select').removeClass('inputTxtError');
    $('label.error').remove();
    }
    
    $('#change-password-admin-modal').on('hidden.bs.modal', function (e) 
    {
      $(this)
      .find("input,textarea,select")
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
    //   $('#country_code').val('');
    });

   $('.delete_content_folder').click(function()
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
              url:"{{ url('admin/delete-folder') }}",
              data:
              {
                folder_id :  $(this).attr('data-id'),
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
const editorConfig = {
	toolbar: {
		items: [
			'undo','redo','|','selectAll','|','heading','style','|','fontSize','fontFamily','fontColor','fontBackgroundColor','|','bold','italic','underline','strikethrough','subscript','superscript','code','removeFormat','|','specialCharacters','horizontalLine','link','insertTable','highlight','blockQuote','codeBlock','|','alignment','|','bulletedList','numberedList','todoList','outdent','indent','|','accessibilityHelp'
		],
		shouldNotGroupWhenFull: true
	},
	plugins: [
		Alignment,AutoLink,Autosave,BlockQuote,Bold,Code,CodeBlock,Essentials,FontBackgroundColor,FontColor,FontFamily,FontSize,GeneralHtmlSupport,Heading,Highlight,HorizontalLine,Indent,IndentBlock,Italic,Link,List,ListProperties,Paragraph,RemoveFormat,SelectAll,SpecialCharacters,Strikethrough,Style,Subscript,Superscript,Table,TableCaption,TableCellProperties,TableColumnResize,TableProperties,TableToolbar,TodoList,Underline,Undo
	],
	fontFamily: {
		supportAllValues: true
	},
	fontSize: {
		options: [10, 12, 14, 'default', 18, 20, 22],
		supportAllValues: true
	},
	heading: {
		options: [
			{
				model: 'paragraph',
				title: 'Paragraph',
				class: 'ck-heading_paragraph'
			},
			{
				model: 'heading1',
				view: 'h1',
				title: 'Heading 1',
				class: 'ck-heading_heading1'
			},
			{
				model: 'heading2',
				view: 'h2',
				title: 'Heading 2',
				class: 'ck-heading_heading2'
			},
			{
				model: 'heading3',
				view: 'h3',
				title: 'Heading 3',
				class: 'ck-heading_heading3'
			},
			{
				model: 'heading4',
				view: 'h4',
				title: 'Heading 4',
				class: 'ck-heading_heading4'
			},
			{
				model: 'heading5',
				view: 'h5',
				title: 'Heading 5',
				class: 'ck-heading_heading5'
			},
			{
				model: 'heading6',
				view: 'h6',
				title: 'Heading 6',
				class: 'ck-heading_heading6'
			}
		]
	},
	htmlSupport: {
		allow: [
			{
				name: /^.*$/,
				styles: true,
				attributes: true,
				classes: true
			}
		]
	},
	link: {
		addTargetToExternalLinks: true,
		defaultProtocol: 'https://',
		decorators: {
			toggleDownloadable: {
				mode: 'manual',
				label: 'Downloadable',
				attributes: {
					download: 'file'
				}
			}
		}
	},
	list: {
		properties: {
			styles: true,
			startIndex: true,
			reversed: true
		}
	},
	placeholder: 'Type or paste your content here!',
	style: {
		definitions: [
			{
				name: 'Article category',
				element: 'h3',
				classes: ['category']
			},
			{
				name: 'Title',
				element: 'h2',
				classes: ['document-title']
			},
			{
				name: 'Subtitle',
				element: 'h3',
				classes: ['document-subtitle']
			},
			{
				name: 'Info box',
				element: 'p',
				classes: ['info-box']
			},
			{
				name: 'Side quote',
				element: 'blockquote',
				classes: ['side-quote']
			},
			{
				name: 'Marker',
				element: 'span',
				classes: ['marker']
			},
			{
				name: 'Spoiler',
				element: 'span',
				classes: ['spoiler']
			},
			{
				name: 'Code (dark)',
				element: 'pre',
				classes: ['fancy-code', 'fancy-code-dark']
			},
			{
				name: 'Code (bright)',
				element: 'pre',
				classes: ['fancy-code', 'fancy-code-bright']
			}
		]
	},
	table: {
		contentToolbar: ['tableColumn', 'tableRow', 'mergeTableCells', 'tableProperties', 'tableCellProperties']
	}
};
 </script>
@livewireScripts
@stack('scripts')
</body>
</html>
