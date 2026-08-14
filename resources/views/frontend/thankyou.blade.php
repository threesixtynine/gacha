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
</head>

<body>

    <div class="limiter">
    <div class="container-login100" style="background-image: url( https://adm.megaxus.com/rewards/img/upload/{{  $config->image_url }})">
        <div class="wrap-login100">

                <form action="{{ url('validateuser') }}" method="post" class="login100-form validate-form">

                    <input type="hidden" name="_method" value="POST">

                    {{ csrf_field() }}
                    <div class="wrap-innerlogin100 p-l-55 p-r-55 p-t-25 p-b-25 text-center text-white">
                        <span class="login100-form-title p-b-25">
                            TERIMA KASIH
                        </span>
                        Voucher berhasil di-klaim.<br />Hadiah sudah dikirimkan ke akun kamu.
                    </div>
					
					<div class="container-login100-form-btn">
                            <div class="wrap-login100-form-btn">
                                <a href="{{ url('/') }}">
								<div class="login100-form-bgbtn"></div>
								  <button type="button" class="login100-form-btn">
										KEMBALI
									</button>
								</a>
                            </div>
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

</body>

</html>