@extends('layouts.app')

@section('htmlheader_title')
Admin Panel
@endsection

@section('contentheader_title')
Events
@endsection

@section('main-content')


<div class="row">
    <div class="col-md-12">

        <div class="box-header with-border">
            <a href="{{ url('admin/events/create') }}" class="btn btn-xs btn-info pull-right">Add New</a>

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
                            <label for="exampleInputEmail1">Event</label>
                        </div>
                        <div class="col-xs-6">
                            <input type="text" class="form-control" name="eventname" id="eventname" placeholder="search event">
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
                <h3 class="box-title">Events</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <table class="table table-bordered" id="categorytable" name="categorytable">

                    <tbody>
                        <tr>
                            <th style="width: 10px">#</th>

                            <th>Event Name</th>
                            <th>Game Name</th>
                            <th>Item Male</th>
                            <th>Item Female</th>
                            <th>Status</th>
                            <th></th>

                        </tr>
                        @foreach ($events as $event)

                        <tr>
                            <td>{{ ++$i }}</td>
                            <td>{{ $event->event_name }}</td>
                            <td>{{ $event->game_name }}</td>
                            <td>{{ $event->item_male }}</td>
                            <td>{{ $event->item_female }}</td>
                            @if($event->event_id == 1)
                            <td>Active</td>
                            @else
                            <td>Active</td>
                            @endif
                            <td>
                                <a href="/admin/events/{{ $event->event_id }}/edit" class="btn btn-xs btn-simple text-green"><i class="fa fa-pencil"></i> </a>
                            </td>
                        </tr>


                        @endforeach
                    </tbody>


                </table>
            </div>
            {!! $events->render() !!}

        </div>
        <!-- /.box -->
    </div>
</div>
@endsection
@section('scripts-extra')

@endsection