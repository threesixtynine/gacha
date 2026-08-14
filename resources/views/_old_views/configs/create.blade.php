@extends('layouts.app')

@section('htmlheader_title')
Master Configuration
@endsection

@section('contentheader_title')
Configuration
@endsection

@section('header-extra')

@endsection

@section('main-content')


<div class="row">

    <div class="col-md-12">
        <div class="box box-warning">
            <div class="box-header with-border">
                <h3 class="box-title">Configuration</h3>
            </div>
            <div class="box-body">
                @if (count($errors) > 0)
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                    @endforeach
                </div>
                @endif


                <form action="{{ url('admin/config/save') }}" enctype="multipart/form-data" method="POST">
                    {{ csrf_field() }}


                    <div class="form-group has-feedback">
                        <label>Image</label>
                        <input type="file" name="image" />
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-fileinput/4.4.7/js/fileinput.js" type="text/javascript"></script>

<script type="text/javascript">
    $("#file-1").fileinput({
        theme: 'fa',
        uploadUrl: "/image-view",
        uploadExtraData: function() {
            return {
                _token: $("input[name='_token']").val(),
            };
        },
        allowedFileExtensions: ['jpg', 'png', 'gif'],
        overwriteInitial: false,
        maxFileSize: 2000,
        maxFilesNum: 10,
        slugCallback: function(filename) {
            return filename;
        }
    });
</script>

@endsection