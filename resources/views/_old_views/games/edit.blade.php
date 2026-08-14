@extends('layouts.app')

@section('htmlheader_title')
Master Items
@endsection

@section('contentheader_title')
Items
@endsection

@section('header-extra')

@endsection

@section('main-content')


<div class="row">

    <div class="col-md-12">
        <div class="box box-warning">
            <div class="box-header with-border">
                <h3 class="box-title">Items</h3>
            </div>
            <div class="box-body">
                @if (count($errors) > 0)
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                    @endforeach
                </div>
                @endif

                <form action="{{ url('admin/games/update') }}" method="post">
                    <input type="hidden" name="_method" value="POST">
                    {{ csrf_field() }}

                    <input type="hidden" class="form-control" name="gameid" value="{{ $games->game_id }}">

                    <div class="form-group has-feedback">
                        <label>Game Name</label>
                        <input type="text" class="form-control" maxlength="25" placeholder="Item Code" name="gamename" value="{{ $games->game_name }}" required autofocus>

                    </div>


                    <div class="form-group has-feedback">
                        <label>Status</label>
                        <select class="form-control" id="status" name="status">
                            <option value="1" {{ $games->status === 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ $games->status === 0 ? 'selected' : '' }}>Not Active</option>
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
<script src="{{ asset('/plugins/ckeditor/ckeditor.js') }}"></script>
<script>

</script>

@endsection