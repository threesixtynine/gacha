
@extends('frontend.app')

@section('bgstyle', '')

@section('header')

@endsection

@section('content')



    <div class="limiter">
    <div class="container-login100">
        <div class="wrap-login100">

                <form action="{{ url('validateuser') }}" method="post" class="login100-form validate-form">

                    <input type="hidden" name="_method" value="POST">

                    {{ csrf_field() }}

                    <span class="login100-form-title m-b-35">
                        <img class="img-fluid" style="max-width:420px;" src="{{ asset('frontend/images/gacha-logo.png') }}" />
                    </span> 

                    
                        
                        <div class="login100-form-title">
                        <h3 class="m-t-50">We Are Preparing.</h3>
                        <lottie-player src="{{ asset('js/preparing_gift.json') }}"  background="transparent"  speed="1"  style="width: 100%; height: 300px;"  loop autoplay></lottie-player>
                        </div>
                    
                </form>
            </div>
        </div>
    </div>

@endsection

@section('footer')
    @include('frontend.footer')
@endsection