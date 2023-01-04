@extends('admin.layouts.index')

<!---:- page meta keyword begin -:--->
@section('metaKeyword')
User Feedback
@endsection
<!---:- page meta keyword end -:--->

<!---:- page meta description begin -:--->
@section('metaDescription')
User Feedback
@endsection
<!---:- page meta description end -:--->


<!---:- page title begin -:--->
@section('pageTitle')
User Feedback {{ isset($data)?'Edit':'Add New' }}
@endsection
<!---:- page title end -:--->


<!---:- page css begin -:--->
@section('pageCss')

<style>
    .form-control[readonly] {
        background-color: #F5F5F1;
        opacity: 1;
        border: none;
    }

</style>
<link rel="stylesheet" type="text/css"
    href="{{ asset('public/admin') }}/app-assets/css/plugins/forms/validation/form-validation.css">
@endsection
<!---:- page css end -:--->


@section('breadCrumbs')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-left mb-0">User Feedback </h2>
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.user-feedback.index') }}">User Feedback
                            List</a>
                    </li>
                    <li class="breadcrumb-item active">{{ isset($data)?'Edit':'Add New' }}
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>
<div class="content-header-right text-md-right col-md-3 col-12 d-md-block d-none">
    <div class="form-group breadcrum-right">
        <a href="{{ route('admin.user-feedback.index') }}" data-toggle="tooltip" data-placement="top"
            data-original-title="Back To List" class="btn btn-outline-primary mr-1 mb-1 waves-effect waves-light">
            <i class="fa fa-undo "></i>
        </a>
    </div>
</div>
@endsection
<!---:- body content begin -:--->
@section('bodyContent')

<!-- Input Validation start -->
<section class="input-validation">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">User Feedback Info</h4>
                </div>
                <div class="card-content">
                    <div class="card-body">
                        {{-- <form class="form-horizontal" novalidate> --}}
                        @if(isset($data))
                        {!! Form::model($data, ['route' => ['admin.user-feedback.update',
                        $data->id],'method'=>'post','enctype'=>'multipart/form-data',"class"=>"form-horizontal",
                        'novalidate']) !!}
                        @method('PUT')
                        @else
                        {!! Form::open(['route'
                        =>['admin.user-feedback.store'],'method'=>'post','enctype'=>'multipart/form-data',"class"=>"form-horizontal",
                        'novalidate'])
                        !!}
                        @endif

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Name <strong data-toggle="tooltip" data-placement="top"
                                            data-original-title="This field is required"
                                            class="text-danger">*</strong></label>
                                    <div class="controls">
                                        {!! Form::text('name', null, [
                                        'class' =>'form-control',
                                        'required'=>true,
                                        'data-validation-required-message'=>'This field is required',
                                        'placeholder'=>'name','readonly'=>true,'diabled'=>true])
                                        !!}
                                    </div>
                                    @error('name')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Email <strong data-toggle="tooltip" data-placement="top"
                                            data-original-title="This field is required"
                                            class="text-danger">*</strong></label>
                                    <div class="controls">
                                        {!! Form::text('email', null, [
                                        'class' =>'form-control',
                                        'required'=>true,
                                        'data-validation-required-message'=>'This field is required',
                                        'placeholder'=>'Email','readonly'=>true,'diabled'=>true])
                                        !!}
                                    </div>
                                    @error('email')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                            </div>


                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="description"> Descriptions</label>
                                    <div class="controls">
                                        {!! Form::textarea('description', null, ['class' =>
                                        'form-control','rows'=>4,'id'=>'description',
                                        'placeholder'=>'descriptions','readonly'=>true,'diabled'=>true]) !!}
                                    </div>
                                </div>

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


</script>
@endsection
<!---:- page js end -:--->
