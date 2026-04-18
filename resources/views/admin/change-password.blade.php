<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Visual Learning Kids</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" href="{{ asset('assets/dist/img/icon.png') }}">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome-free/css/all.min.css') }}">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{ asset('assets/dist/css/admin/adminlte.min.css') }}">
  <!-- Google Font: Source Sans Pro -->
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/dist/css/custom.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/dist/css/parsley.css') }}">
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-logo">
    <a><b>Visual Learning Kids </b> Admin </a>
  </div>
  <!-- /.login-logo -->
  <div class="card">
    <div class="card-body login-card-body">
    
      <p class="login-box-msg">Change Password</p>

      <form action="{{ url('login-admin')}}" method="post" id="change-password-form">
        @csrf
         <div class="input-group mb-3">
          <input type="text" name="email" class="form-control" placeholder="Email" required="" data-parsley-type="email" data-parsley-trigger="change"data-parsley-required-message="This field is required" data-parsley-errors-container="#email-error" value="" id="email">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span><br>
            </div>
          </div>
        </div>
        <div id="email-error"></div>
        @if($errors->has('email'))
        <div class="error login-validation-error">{{ $errors->first('email') }}</div>
        @endif
        <div class="input-group mb-3">
          <input type="password" name="password" class="form-control" placeholder="Enter new password" required="" data-parsley-trigger="change" data-parsley-required-message="This field is required" data-parsley-errors-container="#password-error" value="" id="password" data-parsley-pattern="/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[a-zA-Z]).{8,}$/" data-parsley-pattern-message="Password must be 8 character or more and<br><br>Password should contain 1 alphabet(uppercase),1 alphabet(lowercase),<br><br>1 special character and 1 numeric.">
          <div class="input-group-append">
            <div class="input-group-text">
               <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <input type="hidden" name="code" id="code">
        <div id="password-error"></div>
        @if($errors->has('password'))
        <div class="error login-validation-error">{{ $errors->first('password') }}</div>
        @endif
       
        @if($errors->has('code'))
        <div class="error login-validation-error">{{ $errors->first('code') }}</div>
        @endif
        <div class="row">
          <div class="col-8">
            <div class="icheck-primary">
            <!-- <p class="mb-1">
              <a href="forgot-password.html">I forgot my password</a>
            </p> -->
            </div>
          </div>
    
          <div class="col-4">
            <button type="button" class="btn btn-primary btn-block" id="continue-btn">Continue</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="verification-modal">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header">
          <h4 class="modal-title">Verification</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        
        <!-- Modal body -->
          <div class="modal-body">
            <div class="form-group">
            <label for="exampleInputEmail1">Verificaton Code</label>
            <input type="password" class="form-control" name="verification-code" id="verification-code" placeholder="Enter code"  value="" required  data-parsley-trigger="focusout" data-parsley-required-message="This field is required">
            </div>
          </div> 
          <!-- Modal footer -->
          <div class="modal-footer">
            <button type="button" class="btn btn-primary" id="verification-btn">Submit</button>
          </div>                    
      </div>
    </div>
</div>
<!-- /.login-box -->

<!-- jQuery -->
<script src="{{ asset('assets/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('assets/dist/js/parsley.js') }}"></script>
<!-- Bootstrap 4 -->
<script src="{{ asset('assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<!-- bs-custom-file-input -->
<script src="{{ asset('assets/plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>
<!-- AdminLTE App -->
<script src="{{ asset('assets/dist/js/admin/adminlte.min.js') }}"></script>
<!-- AdminLTE for demo purposes -->
<script src="{{ asset('assets/dist/js/admin/demo.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.js"></script>

<script type="text/javascript">
$('.login-validation-error').slideDown(function() {
  setTimeout(function() {
  $('.login-validation-error').slideUp();
  }, 3000);
});
$(document).ready(function () {
  bsCustomFileInput.init();

  // $('#login-form').parsley();
  $('#continue-btn').on('click',function()
  {
    $('#change-password-form').parsley().validate();
    if ($('#change-password-form').parsley().isValid()) 
    {
        $('#verification-modal').modal( {backdrop: 'static',
          keyboard: false},'toggle');
    }
  });

  $('#verification-btn').on('click',function()
  {
    $('#verification-code').parsley().validate();
    if ($('#verification-code').parsley().isValid()) 
    {
      var code = $('#verification-code').val();
      $('#code').val(code);
      $("#change-password-form").submit();
    }
  });
});


</script>
</body>
</html>
