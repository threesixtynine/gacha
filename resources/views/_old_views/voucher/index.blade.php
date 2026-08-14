@extends('layouts.app')

@section('htmlheader_title')
Admin Panel
@endsection

@section('contentheader_title')
Voucher
@endsection

@section('main-content')


<div class="row">
    <div class="col-md-12">
        <!-- general form elements -->


        <div class="box-header with-border">
            <a href="{{ url('admin/voucher/create') }}" class="btn btn-xs btn-info pull-right">Add New</a>

        </div>
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Search</h3>
            </div>
            <!-- /.box-header -->
            <!-- form start -->
            <form method="POST" id="search-form" class="form-inline" role="form" action="{{ url('voucher/search') }}">
                {{ csrf_field() }}
                <div class="box-body">
                    <div class="form-group col-md-6">
                        <div class="col-xs-6">
                            <label for="exampleInputEmail1">Voucher Code</label>
                        </div>
                        <div class="col-xs-6">
                            <input type="text" class="form-control" name="vouchercode" id="vouchercode" placeholder="search voucher code">
                        </div>
                    </div>
                </div>

                <!-- /.box-body -->
                <div class="box-footer">
                    <button type="submit" class="btn btn-info pull-right">Search</button>
                </div>
            </form>
        </div>
        <!-- /.box -->


        <div class="box box-primary">



            <div class="box-header with-border">
                <h3 class="box-title">Voucher</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <table class="table table-bordered" id="categorytable" name="categorytable">

                    <tbody>
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>Events</th>
                            <th>Voucher Code</th>
                            <th>Desc</th>
                            <th>Status</th>

                        </tr>
                        @foreach ($vouchers as $voucher)
                        @if($voucher->status == 1)
                        <tr>
                            <td>{{ ++$i }}</td>
                            <td>{{ $voucher->event_name }}</td>
                            <td>{{ $voucher->voucher_code }}</td>
                            <td>{{ $voucher->notes }}</td>
                            <td>Available</td>
                        </tr>
                        @else
                        <tr style="background-color:green;">
                            <td>{{ ++$i }}</td>
                            <td>{{ $voucher->event_name }}</td>
                            <td>{{ $voucher->voucher_code }}</td>
                            <td>{{ $voucher->notes }}</td>
                            <td>Used</td>
                        </tr>
                        @endif
                        @endforeach
                    </tbody>


                </table>
            </div>
            {!! $vouchers->render() !!}

        </div>
        <!-- /.box -->
    </div>
</div>
@endsection
@section('scripts-extra')

@endsection