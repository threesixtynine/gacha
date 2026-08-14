<!DOCTYPE html>
<html lang="en">

<head>
    <title>Megaxus Bonus</title>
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

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">
</head>

<body>
<div id="fb-root"></div>
<script async defer crossorigin="anonymous" src="https://connect.facebook.net/id_ID/sdk.js#xfbml=1&version=v5.0&appId=402692653250210&autoLogAppEvents=1"></script>
    <div class="limiter">

        <div class="container-login100" style="background-image: url( https://adm.duniapp.com/rewards/img/upload/{{  $config->image_url }})">
        <div class="wrap-login100">


                <form action="{{ url('validatecode2') }}" method="post" class="login100-form validate-form">

                    <input type="hidden" name="_method" value="POST">

                    {{ csrf_field() }}


                    <span class="login100-form-title p-b-15">
                        <img class="img-fluid" src="{{ asset('frontend/images/bonus-header.png') }}" />
                    </span> 

                    <div class="wrap-innerlogin100 p-l-55 p-r-55 p-t-25 p-b-25">
                        <div class="wrap-input100 validate-input m-b-23" data-validate="Username is reauired">
                            <input class="input100" type="text" name="vouchercode" placeholder="Masukan kode voucher">

                        </div>

                        <div class="container-login100-form-btn">
                            <div class="wrap-login100-form-btn">
                                <div class="login100-form-bgbtn"></div>
                                <button type="submit" class="login100-form-btn">
                                    VALIDASI KODE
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
    <script src="{{ asset('frontend/js/main.js"></script>
  
        <script src='https://www.google.com/recaptcha/api.js'></script>
    <script>
      $(document).ready(function(){
        $('.alert-danger').fadeIn().delay(2000).fadeOut();
      });
  </script>
</body>

</html>