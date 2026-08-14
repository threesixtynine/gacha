@extends('layouts.app')

@section('htmlheader_title')
Edit My Profile
@endsection

@section('contentheader_title')
Vouchers
@endsection

@section('header-extra')

@endsection

@section('main-content')


<div class="row">

    <div class="col-md-12">
        <div class="box box-warning">
            <div class="box-header with-border">
                <h3 class="box-title">Generate Voucher</h3>
            </div>
            <div class="box-body">
                @if (count($errors) > 0)
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                    @endforeach
                </div>
                @endif

                <form action="{{ url('admin/voucher/generatevoucher') }}" method="post">

                    <input type="hidden" name="_method" value="post">

                    {{ csrf_field() }}

                    <div class="form-group has-feedback">
                        <label>Prefix Voucher</label>
                        <input type="text" class="form-control" maxlength="4" placeholder="Prefix" name="prefix" value="{{ old('prefix') }} " />

                    </div>

                    <div class="form-group has-feedback">
                        <label>Event Name</label>
                        <select class="form-control" id="ddevent" name="ddevent">

                            @foreach ($events as $event)
                            <option value="{{ $event->event_id }}">{{ $event->event_name }}</option>

                            @endforeach
                        </select>
                    </div>

                    <div class="form-group has-feedback">
                        <label>Notes</label>
                        <input type="text" class="form-control" placeholder="Notes" name="notes" value="{{ old('notes') }} " />

                    </div>

                    <div class="form-group has-feedback">
                        <label>Number Voucher</label>
                        <input type="text" class="form-control" placeholder="Number Voucher" name="numbervoucher" value="{{ old('numbervoucher') }} " />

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