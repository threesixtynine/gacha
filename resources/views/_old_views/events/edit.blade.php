@extends('layouts.app')

@section('htmlheader_title')
Master Items
@endsection

@section('contentheader_title')
Event
@endsection

@section('header-extra')

@endsection

@section('main-content')


<div class="row">

    <div class="col-md-12">
        <div class="box box-warning">
            <div class="box-header with-border">
                <h3 class="box-title">Events</h3>
            </div>
            <div class="box-body">
                @if (count($errors) > 0)
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                    @endforeach
                </div>
                @endif

                <form action="{{ url('admin/events/update') }}" method="post">

                    {{ csrf_field() }}


                    <input type="hidden" class="form-control" id="eventid" name="eventid" value="{{  $events->event_id  }}">

                    <div class="form-group has-feedback">
                        <label>Event Name</label>
                        <input type="text" class="form-control" maxlength="25" placeholder="Event Name" name="eventname" value="{{ $events->event_name }}" required autofocus>

                    </div>

                    <div class="form-group has-feedback">
                        <label>Game Name</label>
                        <select class="form-control" id="games" name="games">

                            @foreach ($games as $game)
                            <option value="{{ $game->game_id }}">{{ $game->game_name }}</option>

                            @endforeach
                        </select>
                    </div>

                    <div class="form-group has-feedback">
                        <label>Item Male</label>
                        <div class="col-6">
                            <input type="text" value="{{ $events->item_male }}" data-role="tagsinput" id="itemmale" name="itemmale" class="form-control">

                        </div>
                    </div>


                    <div class="form-group has-feedback">
                        <label>Item Female</label>
                        <div class="form-group has-feedback">
                            <input type="text" value="{{ $events->item_female }}" data-role="tagsinput" id="itemfemale" name="itemfemale" class="form-control">
                        </div>

                    </div>
                    <div class="form-group has-feedback">
                        <label>Period (days)</label>
                        <input type="text" class="form-control" maxlength="25" placeholder="Period" name="period" value="{{ $events->period }}" required autofocus>

                    </div>

                    <div class="form-group has-feedback">
                        <label>Status</label>
                        <select class="form-control" id="status" name="status">
                            <option value="1" {{ $events->status === 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ $events->status === 0 ? 'selected' : '' }}>Not Active</option>
                        </select>
                    </div>
                    <button type="submit" id="btnsave" class="btn btn-primary btn-block btn-flat" data-toggle="tooltip" title="Save">Save</button>
                </form>
            </div>
        </div>
    </div>

</div>

@endsection
@section('scripts-extra')
<script>

</script>

@endsection