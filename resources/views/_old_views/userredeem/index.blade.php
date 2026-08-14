@extends('layouts.app')

@section('htmlheader_title')
Admin Panel
@endsection

@section('contentheader_title')
User Redeem
@endsection

@section('main-content')


<div class="row">
    <div class="col-md-12">



        <!-- general form elements -->
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Search</h3>
            </div>
            <!-- /.box-header -->
            <!-- form start -->
            <form method="POST" id="search-form" class="form-inline" role="form" action="{{ url('admin/userredeem/search') }}">
                {{ csrf_field() }}
                <div class="box-body">
                    <div class="form-group col-md-6">
                        <div class="col-xs-6">
                            <label for="exampleInputEmail1">Voucher</label>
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
                <h3 class="box-title">Items</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <table class="table table-bordered" id="categorytable" name="categorytable">

                    <tbody>
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>User ID</th>
                            <th>NickName</th>
                            <th>Gender</th>
                            <th>Voucher</th>
                            <th>RedeemDate</th>


                        </tr>
                        @foreach ($items as $item)

                        <tr>
                            <td>{{ ++$i }}</td>
                            <td>{{ $item->user_id }}</td>
                            <td>{{ $item->nickname }}</td>
                            <td>{{ $item->gender }}</td>
                            <td>{{ $item->voucher_code }}</td>
                            <td>{{ $item->redeem_date }}</td>

                        </tr>


                        @endforeach
                    </tbody>


                </table>
            </div>
            {!! $items->render() !!}

        </div>
        <!-- /.box -->
    </div>
</div>
@endsection
@section('scripts-extra')

@endsection