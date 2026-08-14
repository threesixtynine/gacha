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

                <form action="{{ url('admin/items/update') }}" method="post">
                    <input type="hidden" name="_method" value="POST">
                    {{ csrf_field() }}

                    <input type="hidden" class="form-control" name="itemid" value="{{ $items->id }}">

                    <div class="form-group has-feedback">
                        <label>Item Code</label>
                        <input type="text" class="form-control" maxlength="25" placeholder="Item Code" name="itemcode" value="{{ $items->item_code }}" required autofocus>

                    </div>

                    <div class="form-group has-feedback">
                        <label>Item Name</label>
                        <input type="text" class="form-control" placeholder="Item Code" name="itemname" value="{{ $items->item_name }}" required autofocus>
                    </div>

                    <div class="form-group has-feedback">
                        <label>Game Name</label>
                        <select class="form-control" id="game" name="game">

                            @foreach ($games as $game)
                            <option value="{{ $game->game_id }}" {{ $items->game_id === $game->game_id ? 'selected' : '' }}>{{ $game->game_name }}</option>
                            @endforeach
                        </select>
                    </div>

                       <div class=" form-group has-feedback">
                        <label>Gender</label>
                        <select class="form-control" id="gender" name="gender">
                            <option value="M" {{ $items->gender === "M" ? 'selected' : '' }}>M</option>
                            <option value="F" {{ $items->gender === "F" ? 'selected' : '' }}>F</option>
                        </select>
                    </div>

                    <div class="form-group has-feedback">
                        <label>Status</label>
                        <select class="form-control" id="status" name="status">
                            <option value="1" {{ $items->status === 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ $items->status === 0 ? 'selected' : '' }}>Not Active</option>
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