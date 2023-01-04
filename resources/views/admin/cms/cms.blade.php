@extends('admin.layouts.index')

<!---:- page meta keyword begin -:--->
@section('metaKeyword')

@endsection
<!---:- page meta keyword end -:--->

<!---:- page meta description begin -:--->
@section('metaDescription')

@endsection
<!---:- page meta description end -:--->


<!---:- page title begin -:--->
@section('pageTitle')
CMS Edit
@endsection
<!---:- page title end -:--->


<!---:- page css begin -:--->
@section('pageCss')
<link rel="stylesheet" type="text/css"
    href="{{ asset('public/admin') }}/app-assets/css/plugins/forms/validation/form-validation.css">
@endsection
<!---:- page css end -:--->


@section('breadCrumbs')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-left mb-0">Cms Management</h2>
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.cms.index') }}">cms list</a>
                    </li>
                    <li class="breadcrumb-item active">{{ isset($data)?'Edit':'Add New' }}
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>
{{-- <div class="content-header-right text-md-right col-md-3 col-12 d-md-block d-none">
    <div class="form-group breadcrum-right">
        <div class="dropdown">
            <button class="btn-icon btn btn-primary btn-round btn-sm dropdown-toggle" type="button"
                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i
                    class="feather icon-settings"></i></button>
            <div class="dropdown-menu dropdown-menu-right"><a class="dropdown-item" href="#">Chat</a><a
                    class="dropdown-item" href="#">Email</a><a class="dropdown-item" href="#">Calendar</a></div>
        </div>
    </div>
</div> --}}
@endsection
<!---:- body content begin -:--->
@section('bodyContent')

<!-- Input Validation start -->
<section class="input-validation">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Cms Info</h4>
                </div>
                <div class="card-content">
                    <div class="card-body">
                        {{-- <form class="form-horizontal" novalidate> --}}
                        @if(isset($data))
                        {!! Form::model($data, ['route' => ['admin.cms.update',
                        $data->id],'method'=>'post','enctype'=>'multipart/form-data',"class"=>"form-horizontal",
                        'novalidate']) !!}
                        @method('PUT')
                        @else
                        {!! Form::open(['route'
                        =>['admin.cms.store'],'method'=>'post','enctype'=>'multipart/form-data',"class"=>"form-horizontal",
                        'novalidate'])
                        !!}
                        @endif

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Title <strong data-toggle="tooltip" data-placement="top"
                                            data-original-title="This field is required"
                                            class="text-danger">*</strong></label>
                                    <div class="controls">
                                        {!! Form::text('title', null, [
                                        'class' =>'form-control',
                                        'required'=>true,
                                        'data-validation-required-message'=>'This field is required',
                                        'placeholder'=>'Title'])
                                        !!}
                                    </div>
                                    @error('title')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                            </div>
                            {{-- <div class="col-md-6">
                                <div class="form-group">
                                    <label>Slug <strong data-toggle="tooltip" data-placement="top"
                                            data-original-title="This field is required"
                                            class="text-danger">*</strong></label>
                                    <div class="controls">
                                        {!! Form::text('slug', null, [
                                        'class' =>'form-control',
                                        'required'=>true,
                                        'data-validation-required-message'=>'This field is required',
                                        'placeholder'=>'slug','readonly'=>true])
                                        !!}
                                    </div>
                                </div>
                                @error('slug')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div> --}}

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="meta_keyword">Meta Keyword</label>
                                <div class="controls">
                                    {!! Form::textarea('meta_keyword', null, ['class' => 'form-control
                                    m-b-5','placeholder'=>'meta key word','id'=>'meta_keyword']) !!}
                                </div>
                            </div>

                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="meta_description">Meta Descriptions</label>
                                <div class="controls">
                                    {!! Form::textarea('meta_description', null, ['class' => 'form-control
                                    m-b-5','placeholder'=>'meta keyboard','id'=>'meta_description']) !!}
                                </div>
                            </div>

                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Descriptions </label>
                                <div class="controls">
                                    {!! Form::textarea('description', null, ['class' =>
                                    'form-control','placeholder'=>'','id'=>'description']) !!}
                                </div>
                            </div>

                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Page Image </label>
                                <div class="controls">
                                    {!! Form::file('image', ['class' => 'form-control','placeholder'=>'pic']) !!}
                                    <p> <b>Image size : 200pxX200px </b></p>

                                </div>
                            </div>
                            @error('image')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Status <strong data-toggle="tooltip" data-placement="top"
                                        data-original-title="This field is required"
                                        class="text-danger">*</strong></label>
                                <div class="controls">
                                    <ul class="list-unstyled mb-0">
                                        <li class="d-inline-block mr-2">
                                            <fieldset>
                                                <div class="vs-radio-con vs-radio-success">
                                                    {{-- <input type="radio" name="radiocolor" value="false"> --}}
                                                    {!! Form::radio('status', '1', true,['id'=>'active']); !!}
                                                    <span class="vs-radio">
                                                        <span class="vs-radio--border"></span>
                                                        <span class="vs-radio--circle"></span>
                                                    </span>
                                                    <span class="">Active</span>
                                                </div>
                                            </fieldset>
                                        </li>
                                        <li class="d-inline-block mr-2">
                                            <fieldset>
                                                <div class="vs-radio-con vs-radio-danger">
                                                    {{-- <input type="radio" name="radiocolor" value="false"> --}}
                                                    {!! Form::radio('status', '2', null,['id'=>'inactive']); !!}
                                                    <span class="vs-radio">
                                                        <span class="vs-radio--border"></span>
                                                        <span class="vs-radio--circle"></span>
                                                    </span>
                                                    <span class="">Inactive</span>
                                                </div>
                                            </fieldset>
                                        </li>

                                    </ul>
                                </div>
                            </div>
                            @error('status')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    </div>
</section>
<!-- Input Validation end -->

@endsection
<!---:- body content end -:--->
<!---:- page js begin -:--->
@section('pageJs')

<script src="{{ asset('public/admin') }}/app-assets/vendors/js/forms/validation/jqBootstrapValidation.js"></script>

<script src="{{ asset('public/admin') }}/app-assets/js/scripts/forms/validation/form-validation.js"></script>

<script src="//cdn.ckeditor.com/4.13.1/standard/ckeditor.js"></script>
<script src="{{asset('public/admin')}}/ckfinder/ckfinder.js"></script>

<script>
    var editor = CKEDITOR.replace( 'description', {
        filebrowserBrowseUrl: '../../../public/admin/ckfinder/ckfinder.html',
        filebrowserImageBrowseUrl: '../../../public/admin/ckfinder/ckfinder.html?Type=Images',
        filebrowserFlashBrowseUrl: '../../../public/admin/ckfinder/ckfinder.html?Type=Flash',
        filebrowserUploadUrl: '../../../public/admin/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files',
        filebrowserImageUploadUrl: '../../../public/admin/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images',
        filebrowserFlashUploadUrl: '../../../public/admin/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Flash'
    } );
    editor.config.allowedContent = {
        $1: {
            // Use the ability to specify elements as an object.
            elements: CKEDITOR.dtd,
            attributes: true,
            styles: true,
            classes: true
        }
    };

</script>
@endsection
<!---:- page js end -:--->
