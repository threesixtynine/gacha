<!DOCTYPE html>
<html lang="en">

<head>
    <title>Ayodance Gacha</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!--===============================================================================================-->
    <link rel="icon" type="image/png" href="images/icons/favicon.ico" />
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/vendor/bootstrap/css/bootstrap.min.css') }}">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/fonts/font-awesome-4.7.0/css/font-awesome.min.css') }}">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/fonts/iconic/css/material-design-iconic-font.min.css') }}">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/vendor/animate/animate.css') }}">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/vendor/css-hamburgers/hamburgers.min.css') }}">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/vendor/animsition/css/animsition.min.css') }}">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/vendor/select2/select2.min.css') }}">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/vendor/daterangepicker/daterangepicker.css') }}">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/css/util.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/css/main.css') }}">
    <!--===============================================================================================-->
</head>
 
<body>

    <div class="limiter">
    <div class="container-login100" style="background-image: url( {{ asset('frontend/images/gacha-login-bg.jpg') }})">
        <div class="wrap-login100">

                <form action="{{ url('validateuser') }}" method="post" class="login100-form validate-form">

                    <input type="hidden" name="_method" value="POST">

                    {{ csrf_field() }}


                    <span class="login100-form-title p-b-15">
                        <img class="img-fluid" src="{{ asset('frontend/images/gacha-logo.png') }}" />
                    </span> 

                    <div class="wrap-innerlogin100 p-l-55 p-r-55 p-t-25 p-b-25">

                        <div class="login100-form-title m-b-20">
                            Sign In
                        </div>

                        <div class="wrap-input100 validate-input m-b-15" data-validate="Username is reauired">
                            <input class="input100" type="text" name="megaxusid" placeholder="Masukan ID Megaxus">
                            <span class="focus-input100" data-symbol="&#xf206;"></span>
                        </div>

                        <div class="wrap-input100 validate-input m-b-15" data-validate="Password is reauired">
                            <input class="input100" type="password" name="password"  placeholder="Password">
                            <span class="focus-input100" data-symbol="&#xf190;"></span>
                        </div>

                        <div class="form-group{{ $errors->has('g-recaptcha-response') ? ' has-error' : '' }}">
                            

                            <!-- <div class="col-md-6">
                                {!! app('captcha')->display() !!}
                               
                            </div> -->
                        </div>

                        <div class="container-login100-form-btn">
                            <div class="wrap-login100-form-btn">
                                <div class="login100-form-bgbtn"></div>
                                <button type="submit" id="btn_save" name="btn_save" class="login100-form-btn">
                                    LOGIN
                                </button>
                            </div>
                        </div>
                        @if (count($errors) > 0)
                        <br><br>
                        <div class="alert alert-danger">
                            @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

    <footer class="footer">
      <div class="container">
        <div class="row">
            <div class="col text-center">
                <img class="img-fluid" src="{{ asset('frontend/images/footer.png') }}" />
            </div>
        </div>
        
      </div>
    </footer>


    <div id="dropDownSelect1"></div>

    <!--===============================================================================================-->
    <script src="{{ asset('frontend/vendor/jquery/jquery-3.2.1.min.js') }}"></script>
    <!--===============================================================================================-->
    <script src="{{ asset('frontend/vendor/animsition/js/animsition.min.js') }}"></script>
    <!--===============================================================================================-->
    <script src="{{ asset('frontend/vendor/bootstrap/js/popper.js') }}"></script>
    <script src="{{ asset('frontend/vendor/bootstrap/js/bootstrap.min.js') }}"></script>
    <!--===============================================================================================-->
    <script src="{{ asset('frontend/vendor/select2/select2.min.js') }}"></script>
    <!--===============================================================================================-->
    <script src="{{ asset('frontend/vendor/daterangepicker/moment.min.js') }}"></script>
    <script src="{{ asset('frontend/vendor/daterangepicker/daterangepicker.js') }}"></script>
    <!--===============================================================================================-->
    <script src="{{ asset('frontend/vendor/countdowntime/countdowntime.js') }}"></script>
    <!--===============================================================================================-->
    <script src="{{ asset('frontend/js/main.js')}}"></script>
        <script src='https://www.google.com/recaptcha/api.js'></script>
    <script>
      $(document).ready(function(){
        $('.alert-danger').fadeIn().delay(90).fadeOut();

        $(document).on('submit', 'form', function() {
                $('#btn_save').attr('disabled', 'disabled');
            });
      });
  </script>
</body>

</html>