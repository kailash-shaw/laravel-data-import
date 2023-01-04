@extends('admin.layouts.index')

<!---:- page meta keyword begin -:--->
@section('metaKeyword')
Update Profile
@endsection
<!---:- page meta keyword end -:--->

<!---:- page meta description begin -:--->
@section('metaDescription')
Update Profile
@endsection
<!---:- page meta description end -:--->


<!---:- page title begin -:--->
@section('pageTitle')
Profile {{ isset($data)?'Edit':'Add New' }}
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
            <h2 class="content-header-title float-left mb-0">User Profile</h2>
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a>
                    </li>

                    <li class="breadcrumb-item active">{{ isset($data)?'Update':'Add New' }}
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>
{{-- <div class="content-header-right text-md-right col-md-3 col-12 d-md-block d-none">
    <div class="form-group breadcrum-right">
        <a href="{{ route('admin.testimonial.index') }}" data-toggle="tooltip" data-placement="top"
data-original-title="Back To List" class="btn btn-outline-primary mr-1 mb-1 waves-effect waves-light"><i
    class="fa fa-undo "></i></a>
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
                    <h4 class="card-title">User Info</h4>
                </div>
                <div class="card-content">
                    <div class="card-body">
                        {{-- <form class="form-horizontal" novalidate> --}}
                        @if(isset($data))
                        {!! Form::model($data, ['route' =>
                        ['admin.updateProfile'],'method'=>'post','enctype'=>'multipart/form-data',"class"=>"form-horizontal",
                        'novalidate']) !!}

                        @else
                        {!! Form::open(['route'
                        =>['admin.updateProfile'],'method'=>'post','enctype'=>'multipart/form-data',"class"=>"form-horizontal",
                        'novalidate'])
                        !!}
                        @endif

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="first_name">First Name <strong data-toggle="tooltip"
                                            data-placement="top" data-original-title="This field is required"
                                            class="text-danger">*</strong></label>
                                    <div class="controls">
                                        {!! Form::text('first_name', null, [
                                        'class' =>'form-control',
                                        'id'=>'first_name',
                                        'placeholder'=>'First Name'])
                                        !!}
                                    </div>

                                </div>

                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Last Name </label>
                                    <div class="controls">
                                        {!! Form::text('last_name', null, [
                                        'class' =>'form-control',
                                        'id'=>'first_name',
                                        'placeholder'=>'Last Name'])
                                        !!}
                                    </div>

                                </div>

                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone">Phone</label>
                                    <div class="controls">
                                        {!! Form::text('phone', null, [
                                        'class' =>'form-control',
                                        'id'=>'phone',
                                        'placeholder'=>'Phone Numnber'])
                                        !!}
                                    </div>

                                </div>

                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email</label>

                                    {!! Form::email('email', null, [ "id"=>"email", "class"=>"form-control",
                                    "placeholder"=>"Email",
                                    "data-validation-required-message"=>"The email field is required",
                                    "required"=>true]) !!}

                                    @error('email')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror

                                </div>

                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="address">Address</label>
                                    <div class="controls">
                                        {!! Form::textarea('address', null, ['class' =>
                                        'form-control','rows'=>1,'id'=>'address',
                                        'placeholder'=>'address']) !!}
                                    </div>
                                </div>

                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Profile Image <small> <b>(Image size : Less than 5mb) </b></small></label>
                                    <div class="controls">
                                        {!! Form::file('profile_image', ['class' =>
                                        'form-control','placeholder'=>'profile image']) !!}
                                    </div>
                                </div>
                                @error('image')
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
    CKEDITOR.replace( 'description', {
        filebrowserBrowseUrl: '../../../public/admin/ckfinder/ckfinder.html',
        filebrowserImageBrowseUrl: '../../../public/admin/ckfinder/ckfinder.html?Type=Images',
        filebrowserFlashBrowseUrl: '../../../public/admin/ckfinder/ckfinder.html?Type=Flash',
        filebrowserUploadUrl: '../../../public/admin/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files',
        filebrowserImageUploadUrl: '../../../public/admin/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images',
        filebrowserFlashUploadUrl: '../../../admin/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Flash'
    } );

</script>
@endsection
<!---:- page js end -:--->
