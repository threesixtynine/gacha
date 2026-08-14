
@extends('frontend.app')


@section('bgstyle', '')

@section('header')
    @include('frontend.header')
@endsection

@section('content')
    <div class="col-md-8 col-12">
        <div class="navbar navbar-dark bg-primary rounded m-t-20 m-b-10">

            
        <span class="navbar-brand mr-auto"><h6>&nbsp;</h6></span>
            

        @if(isset($events))
                
                
                    @if(date($events->end_period) > date('Y-m-d H:i:s') && date($events->start_period) < date('Y-m-d H:i:s') )
                    <a class="badge badge-light shadow-sm text-info shadow-sm font-weight-bold m-r-10" href="{{ url('history') }}"><i class="fa fa-history"></i> History</a><span class="badge badge-light shadow-sm text-danger"><i class="fa fa-product-hunt"></i> Points: <span id="point">{{$points}}</span> <i id="info" class="fa fa-info-circle info text-info"></i></span>
                    @else
                    <a class="badge badge-light shadow-sm text-info shadow-sm font-weight-bold m-r-10" href="{{ url('history') }}"><i class="fa fa-history"></i> History</a>
                    @endif
                
        @else
        <a class="badge badge-light shadow-sm text-info shadow-sm font-weight-bold m-r-10" href="{{ url('history') }}"><i class="fa fa-history"></i> History</a>
        @endif
        
          
        </div>
        
        <input type="hidden" name="_method" value="POST">

        {{ csrf_field() }}

        <div class=" gx-4 justify-content-center">
            <div class="row">
                @if(isset($events))
                
                
                    @if(date($events->end_period) > date('Y-m-d H:i:s') && date($events->start_period) < date('Y-m-d H:i:s') )
                        <div class="col-6"><h6 data-toggle="tooltip" data-placement="top" title="Periode"><i class="fa fa-calendar text-primary align-middle"></i> <span class="badge badge-primary">{{ date('j M', strtotime($events->start_period)) }} - {{ date('j M', strtotime($events->end_period)) }}</span></h6></div>
                        <div class="col-6"><h6 class="float-right"  data-toggle="tooltip" data-placement="top" title="Sisa Waktu Event"><i class="fa fa-clock-o text-primary align-middle"></i> <span id="countdown"></span></h6></div>
                        <div class="col-12 m-t-10"><img class="img-fluid w-100" src="{{ $events->event_image }}" /></div>
                    @else
                        <div class="col-12"><img class="img-fluid w-100" src="{{ asset('frontend/images/event-ended.jpg') }}" /></div>
                    @endif
                
                @else
                    <div class="col-12"><img class="img-fluid w-100" src="{{ asset('frontend/images/event-ended.jpg') }}" /></div>
                @endif
            </div>
        </div>

        @if(isset($events))
            @if(date($events->end_period) > date('Y-m-d H:i:s') && date($events->start_period) < date('Y-m-d H:i:s') )
            <div class=" gx-4 justify-content-center m-t-20 m-b-7">
                <a href="#" id="showprizes" class="btn btn-primary btn-md btn-block">Daftar Hadiah</a>
            </div>
            <div class=" gx-4 justify-content-center m-t-7 m-b-20">
                <a href="#" id="spin" class="btn btn-primary btn-md btn-block {{ $points<10 ? 'disabled' : '' }}" role="button" aria-disabled="{{ $points<10 ? 'true' : 'false' }}" >Putar 1x<small>(10 Poin)</small></a>
            </div>
            @endif
        @endif
    </div>
    
    <!-- Modal -->


    <div class="modal fade" id="modal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modalTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="container justify-content-center">
                        
                        
                </div> 
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-info" tabindex="-1" role="dialog" aria-labelledby="modalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                
                <div class="modal-header text-white bg-primary rounded-top">
                    <h5 class="modal-title" id="modalTitle"><i class="fa fa-info-circle" aria-hidden="true"></i> Info</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="container justify-content-center align-items-center">
                        <ul class="list-display list-checkmarks">
                            <li>Gacha Point diperoleh dari setiap pengisian MI-Cash kelipatan 10.000 selama event berlangsung</li>
                            <li>Kumpulkan 10 Gacha Point untuk mendapatkan 1 kali kesempatan <b>Putar Gacha</b></li>
                            <li>Gacha Point yang kamu miliki akan di-reset setelah setiap event Gacha berakhir</li>
                            <li>Voucher code akan expired dalam 6 bulan, setelah event Gacha selesai</li>
                            <li>Segera redeem voucher code kamu di <a class="text-info" href="https://rewards.megaxus.com"><b>rewards.megaxus.com</b></a></li>
                        </ul>
                    </div>
                </div>
                        
                
            </div>
        </div>
    </div>

    
@endsection

@section('footer')
    @include('frontend.footer')
    @if(isset($events))
    <script>
        jQuery(function ($) {
       // var deadline = new Date(); 
        //    deadline = new Date('{{$events->end_period}}'); 
            deadline = moment('{{$events->end_period}}', 'YYYY-MM-DD HH:mm:ss').toDate();
            console.log(deadline);
             
            $('#countdown').countdown({
                until: deadline,
                compact: true,
                layout: '<span class="badge badge-primary">{dn}{dl}</span> <span class="badge badge-primary">{hnn}</span> <span class="badge badge-primary">{mnn}</span> <span class="badge badge-primary">{snn}</span>'
            });
        });
            </script>
            @endif
@endsection