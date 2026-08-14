<header>    
    
    <nav class="navbar navbar-expand-md navbar-dark fixed-top bg-primary">
        <div class="container">
            <a class="navbar-brand mr-auto" href="{{ url('/') }}">
                <img src="{{ asset('frontend/images/gacha-logo-small.png') }}" height="30" alt="">
            </a>
            <!-- <ul class="nav nav-pills">
                <li class="nav-item dropdown">
                    <span class="nav-link dropdown-toggle text-light font-weight-bold" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"><i class="fa fa-user"></i> {{$userid}}</span>
                    <div class="dropdown-menu">
                        <a class="dropdown-item text-info font-weight-bold" href="{{ url('history') }}"><i class="fa fa-history"></i> History</a>
                        <a class="dropdown-item text-danger font-weight-bold" href="{{ route('logout') }}"><i class="fa fa-sign-out"></i> Logout</a>
                    </div>
                </li>
                <li class="nav-item">
                    <span class="nav-link text-light font-weight-bold"><i class="fa fa-user"></i> {{$userid}}</span>
                </li>
                <li class="nav-item"><a class="nav-link btn btn-light text-info shadow-sm font-weight-bold m-r-10" href="{{ url('history') }}" role="button"><i class="fa fa-history"></i> History</a></li>
                <li class="nav-item"><a class="nav-link btn btn-light text-danger shadow-sm font-weight-bold" href="{{ route('logout') }}" role="button"><i class="fa fa-sign-out"></i> Logout</a></li>
            </ul> -->

            <span class="text-light font-weight-bold m-r-15"><i class="fa fa-user"></i> {{$userid}}</span>
            <a class="btn btn-light btn-sm text-danger shadow-sm font-weight-bold" href="{{ route('logout') }}"><i class="fa fa-sign-out"></i> Logout</a>
            
        </div>
    </nav>
</header>

