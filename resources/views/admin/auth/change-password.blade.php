@extends('admin.layouts.index')

<!---:- page meta keyword begin -:--->
@section('metaKeyword')
Change Password
@endsection
<!---:- page meta keyword end -:--->

<!---:- page meta description begin -:--->
@section('metaDescription')
Change Password
@endsection
<!---:- page meta description end -:--->


<!---:- page title begin -:--->
@section('pageTitle')
Change Password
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
            <h2 class="content-header-title float-left mb-0">Change Password </h2>
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">Change
                        Password

                    </li>

                </ol>
            </div>
        </div>
    </div>
</div>
{{-- <div class="content-header-right text-md-right col-md-3 col-12 d-md-block d-none">
    <div class="form-group breadcrum-right">
        <a href="{{ route('admin.user-feedback.index') }}" data-toggle="tooltip" data-placement="top"
data-original-title="Back To List" class="btn btn-outline-primary mr-1 mb-1 waves-effect waves-light">
<i class="fa fa-undo "></i>
</a>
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
                    {{-- <h4 class="card-title">Change Password Info</h4> --}}
                </div>
                <div class="card-content">
                    <div class="card-body">

                        {!!
                        Form::open(['route'=>['admin.changePassword'],'method'=>'post','enctype'=>'multipart/form-data',"class"=>"form-horizontal",
                        'novalidate'])
                        !!}


                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="current_pwd">Current Password <strong data-toggle="tooltip"
                                            data-placement="top" data-original-title="This field is required"
                                            class="text-danger">*</strong></label>
                                    <div class="controls">
                                        <input type="password" name="current_pwd" class="form-control"
                                            placeholder="Your Current Password" required
                                            data-validation-required-message="This field is required" value="">

                                    </div>
                                    @error('current_pwd')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                            </div>

                        </div>
                        <div class="row">
                            <div class="col-md-6">


                                <div class="form-group">


                                    <label for="current_pwd">New Password <strong data-toggle="tooltip"
                                            data-placement="top" data-original-title="The password field is required"
                                            class="text-danger">*</strong></label>
                                    <div class="controls">

                                        <input type="password" name="password" class="form-control"
                                            placeholder="Your Password" required
                                            data-validation-required-message="The password field is required"
                                            minlength="8" value="">
                                    </div>
                                    @error('password')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                            </div>

                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="confirm_password">Confirm Password <strong data-toggle="tooltip"
                                            data-placement="top" data-original-title="This field is required"
                                            class="text-danger">*</strong></label>
                                    <div class="controls">


                                        <input type="password" name="cpassword" class="form-control"
                                            placeholder="Confirm Password" required
                                            data-validation-match-match="password"
                                            data-validation-required-message="The Confirm password field is required"
                                            minlength="8">
                                    </div>
                                    @error('cpassword')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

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


<script>


</script>
@endsection
<!---:- page js end -:--->
