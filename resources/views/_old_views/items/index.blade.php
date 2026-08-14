@extends('layouts.app')

@section('htmlheader_title')
Admin Panel
@endsection

@section('contentheader_title')
Items
@endsection

@section('main-content')


<div class="row">
    <div class="col-md-12">

        <div class="box-header with-border">
            <a href="{{ url('admin/items/create') }}" class="btn btn-xs btn-info pull-right">Add New</a>

        </div>

        <!-- general form elements -->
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
                            <label for="exampleInputEmail1">Item Code</label>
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
                            <th>Item Code</th>
                            <th>Item Name</th>
                            <th>Gender</th>
                            <th>Status</th>
                            <th></th>

                        </tr>
                        @foreach ($items as $item)
                        @if($item->status == 1)
                        <tr>
                            <td>{{ ++$i }}</td>
                            <td>{{ $item->item_code }}</td>
                            <td>{{ $item->item_name }}</td>
                            <td>{{ $item->gender }}</td>
                            <td>Active</td>
                            <td>
                                <a href="/admin/items/{{ $item->id }}/edit" class="btn btn-xs btn-simple text-green"><i class="fa fa-pencil"></i> </a>
                            </td>
                        </tr>
                        @else
                        <tr style="background-color:red;">
                            <td>{{ ++$i }}</td>
                            <td>{{ $item->item_code }}</td>
                            <td>{{ $item->item_name }}</td>
                            <td>{{ $item->gender }}</td>
                            <td>Not Active</td>
                            <td>
                                <a href="/admin/items/{{ $item->id }}/edit" class="btn btn-xs btn-simple text-green"><i class="fa fa-pencil"></i> </a>
                            </td>
                        </tr>

                        @endif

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