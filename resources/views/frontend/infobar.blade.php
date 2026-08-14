<div class="navbar navbar-dark bg-primary rounded m-t-20 m-b-20">
    <div class="mr-auto"></div>
    {{-- <h5><span class="badge badge-light shadow-sm text-danger"><i class="fa fa-product-hunt"></i> Points: <span id="point">{{$points}}</span></span></h5>    
         --}}
    @if(isset($events))
              
       
                    
        @if(date($events->end_period) > date('Y-m-d H:i:s') && date($events->start_period) < date('Y-m-d H:i:s') )
             <h5><span class="badge badge-light shadow-sm text-danger"><i class="fa fa-product-hunt"></i> Points: <span id="point">0</span></span></h5>    
        @else
            <h5><span class="badge badge-light shadow-sm text-danger"><i class="fa fa-product-hunt"></i> Points: <span id="point">{{$points}}</span></span></h5>    
   
        @endif

    @else
        <h5><span class="badge badge-light shadow-sm text-danger"><i class="fa fa-product-hunt"></i> Points: <span id="point">0</span></span></h5>    
    @endif

</div>