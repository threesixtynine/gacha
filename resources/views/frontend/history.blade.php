@extends('frontend.app')


@section('bgstyle', '')

@section('header')
    @include('frontend.header')
@endsection

@section('content')
<div class="col-md-8 col-12">
    
    <div class="navbar navbar-dark bg-primary rounded m-t-20 m-b-20">
        <span class="navbar-brand mr-auto"><h6><i class="fa fa-history"></i> History</h6></span>
        <a class="badge badge-light text-info shadow-sm font-weight-bold m-r-5" href="{{ url('/home') }}"><i class="fa fa-home"></i> Home</a> 
        <a class="badge badge-light text-info shadow-sm font-weight-bold m-r-5" href="https://rewards.megaxus.com/" target="_blank"><i class="fa fa-gift"></i> Reedem</a>
        <!-- <a class="badge badge-light text-info shadow-sm font-weight-bold" href="{{ url('/export') }}/{{$userid}}"><i class="fa fa-print"></i> Export</a> -->
    </div>
    <div class="jumbotron bg-light border-cyan table-responsive">
        <table class="table table-sm table-striped table-bordered table-history">
            <thead>
                <tr>
                    <th scope="col">Item</th>
                    <th scope="col">Voucher Code</th>
                    <th scope="col">Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transactions as $transaction)
                    <tr>
                        <td class="fit">{{ $transaction->item_name}}</td>
                        <td class="fit">{{ $transaction->voucher_code}}</td>
                        <td class="fit">{{ $transaction->created_at}}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="row justify-content-center">
            {{ $transactions->links('vendor.pagination.bootstrap-4') }}
        </div>
    </div>
</div>
<!-- Modal -->


@endsection


@section('footer')
    @include('frontend.footer')
@endsection