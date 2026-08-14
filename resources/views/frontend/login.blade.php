
@extends('frontend.app')

@section('bgstyle', '')

@section('header')

@endsection

@section('content')



    <div class="limiter">
    <div class="container-login100">
        <div class="wrap-login100">

                <form id="login" action="{{ url('validateuser') }}" method="post" class="login100-form validate-form">

                    <input type="hidden" name="_method" value="POST">

                    {{ csrf_field() }}

                    <span class="login100-form-title m-b-35">
                        <img class="img-fluid" style="max-width:420px;" src="{{ asset('frontend/images/gacha-logo.png') }}" />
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

                        <div class="container-login100-form-btn m-b-15">
                            <div class="wrap-login100-form-btn">
                                <div class="login100-form-bgbtn"></div>
                                <!-- <button type="submit" id="login" name="login" class="login100-form-btn">
                                    LOGIN
                                </button> -->
                                {!! NoCaptcha::displaySubmit('login', 'LOGIN', ['class' => 'login100-form-btn']) !!}
                            </div>
                        </div>
                        @if (count($errors) > 0)
                        
                        <div class="alert alert-danger">
                            @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                            @endforeach
                        </div>
                        
                        @endif
                        <div class="m-b-15 m-t-15 row">
                            <div class="col-6"><a href="https://member.megaxus.com/?op=register" target="blank" class="btn btn-outline-secondary btn-sm btn-block">Daftar Sekarang</a></div>
                            <div class="col-6"><a href="https://member.megaxus.com/?op=forgotpass" target="blank" class="btn btn-outline-secondary btn-sm btn-block">Lupa Password</a></div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@section('footer')
    @include('frontend.footer')
    {!! NoCaptcha::renderJs() !!}
@endsection