@extends('admin.layouts.index')

<!---:- page meta keyword begin -:--->
@section('metaKeyword')
Site Setting Management
@endsection
<!---:- page meta keyword end -:--->

<!---:- page meta description begin -:--->
@section('metaDescription')
Site Setting Management
@endsection
<!---:- page meta description end -:--->


<!---:- page title begin -:--->
@section('pageTitle')
Site Setting {{ isset($data)?'Edit':'Add New' }}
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
            <h2 class="content-header-title float-left mb-0">Site Setting Management</h2>
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a>
                    </li>

                    <li class="breadcrumb-item active">Site Setting Update
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>
{{-- <div class="content-header-right text-md-right col-md-3 col-12 d-md-block d-none">
    <div class="form-group breadcrum-right">
        <a href="{{ route('admin.site-setting.index') }}" data-toggle="tooltip" data-placement="top"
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
                    <h4 class="card-title">Site Setting Info</h4>
                </div>
                <div class="card-content">
                    <div class="card-body">
                        {{-- <form class="form-horizontal" novalidate> --}}
                        @if(isset($data))
                        {!! Form::model($data, ['route' => ['admin.site-setting.update',
                        $data->id],'method'=>'post','enctype'=>'multipart/form-data',"class"=>"form-horizontal",
                        'novalidate']) !!}
                        @method('PUT')
                        @else
                        {!! Form::open(['route'
                        =>['admin.site-setting.store'],'method'=>'post','enctype'=>'multipart/form-data',"class"=>"form-horizontal",
                        'novalidate'])
                        !!}
                        @endif

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="site_name">Site Name <strong data-toggle="tooltip" data-placement="top"
                                            data-original-title="This field is required"
                                            class="text-danger">*</strong></label>
                                    <div class="controls">
                                        {!! Form::text('site_name', null, [
                                        'class' =>'form-control',
                                        'required'=>true,
                                        'data-validation-required-message'=>'This field is required',
                                        'placeholder'=>'Site Name','id'=>'site_name'])
                                        !!}
                                    </div>
                                    @error('site_name')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="site_url">Site Url</label>
                                    <div class="controls">
                                        {!! Form::text('site_url', null, [
                                        'class' =>'form-control',
                                        'placeholder'=>'Site Url','id','site_url'])
                                        !!}
                                    </div>
                                    @error('site_url')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone1">First Phone Number</label>
                                    <div class="controls">
                                        {!! Form::text('phone1', null, [
                                        'class' =>'form-control',
                                        'placeholder'=>'First Phone Number','id','phone1'])
                                        !!}
                                    </div>
                                    @error('phone1')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone2">Second Phone Number</label>
                                    <div class="controls">
                                        {!! Form::text('phone2', null, [
                                        'class' =>'form-control',
                                        'placeholder'=>'Second Phone Number','id','phone2'])
                                        !!}
                                    </div>
                                    @error('phone1')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email1">First Email ID</label>
                                    <div class="controls">
                                        {!! Form::text('email1', null, [
                                        'class' =>'form-control',
                                        'placeholder'=>'First Email ID','id','email1'])
                                        !!}
                                    </div>
                                    @error('email1')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email2">Second Email ID</label>
                                    <div class="controls">
                                        {!! Form::text('email2', null, [
                                        'class' =>'form-control',
                                        'placeholder'=>'Second Email ID','id','email2'])
                                        !!}
                                    </div>
                                    @error('email2')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="address1">First Address</label>
                                    <div class="controls">
                                        {!! Form::textarea('address1', null, ['class' =>
                                        'form-control','rows'=>4,'id'=>'address1',
                                        'placeholder'=>'First Address']) !!}
                                    </div>
                                </div>

                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="address2">Second Address</label>
                                    <div class="controls">
                                        {!! Form::textarea('address2', null, ['class' =>
                                        'form-control','rows'=>4,'id'=>'address2',
                                        'placeholder'=>'Second Address']) !!}
                                    </div>
                                </div>

                            </div>


                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="indeed_link">Indeed Link</label>
                                    <div class="controls">
                                        {!! Form::text('indeed_link', null, [
                                        'class' =>'form-control',
                                        'placeholder'=>'Site Url','id','indeed_link'])
                                        !!}
                                    </div>
                                    @error('indeed_link')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="facebook_link">Facebook Link</label>
                                    <div class="controls">
                                        {!! Form::text('facebook_link', null, [
                                        'class' =>'form-control',
                                        'placeholder'=>'Facebook Link','id','facebook_link'])
                                        !!}
                                    </div>
                                    @error('facebook_link')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="twitter_link">Twitter Link</label>
                                    <div class="controls">
                                        {!! Form::text('twitter_link', null, [
                                        'class' =>'form-control',
                                        'placeholder'=>'Twitter Link','id','twitter_link'])
                                        !!}
                                    </div>
                                    @error('twitter_link')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="instagram_link">Instagram Link</label>
                                    <div class="controls">
                                        {!! Form::text('instagram_link', null, [
                                        'class' =>'form-control',
                                        'placeholder'=>'Instagram Link','id','instagram_link'])
                                        !!}
                                    </div>
                                    @error('instagram_link')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Logo <small> <b>(Image size : Less than 5mb) </b></small></label>
                                    <div class="controls">
                                        {!! Form::file('logo', ['class' => 'form-control','placeholder'=>'pic']) !!}


                                    </div>
                                </div>
                                @error('logo')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Footer Logo <small> <b>(Image size : Less than 5mb) </b></small></label>
                                    <div class="controls">
                                        {!! Form::file('footer_logo', ['class' => 'form-control','placeholder'=>'pic'])
                                        !!}


                                    </div>
                                </div>
                                @error('footer_logo')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="footer_text">Footer Text </label>
                                    <div class="controls">
                                        {!! Form::textarea('footer_text', null, ['class' =>
                                        'form-control','rows'=>3,'id'=>'footer_text',
                                        'placeholder'=>'footer text']) !!}
                                    </div>
                                </div>

                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="google_map">Google Map <small><strong>Embedded
                                                Code</strong></small></label>
                                    <div class="controls">
                                        {!! Form::textarea('google_map', null, ['class' =>
                                        'form-control','rows'=>3,'id'=>'google_map',
                                        'placeholder'=>'Google Map']) !!}
                                    </div>
                                </div>

                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Site Descriptions </label>
                                    <div class="controls">
                                        {!! Form::textarea('description', null, ['class' =>
                                        'form-control','placeholder'=>'','id'=>'description']) !!}
                                    </div>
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
