@extends('admin.layouts.index')

<!---:- page meta keyword begin -:--->
@section('metaKeyword')
Product Management
@endsection
<!---:- page meta keyword end -:--->

<!---:- page meta description begin -:--->
@section('metaDescription')
Product Management
@endsection
<!---:- page meta description end -:--->


<!---:- page title begin -:--->
@section('pageTitle')
Product {{ isset($data)?'Edit':'Add New' }}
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
            <h2 class="content-header-title float-left mb-0">Product Management</h2>
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.product.index') }}">Product
                            list</a>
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
        <a href="{{ route('admin.product.index') }}" data-toggle="tooltip" data-placement="top"
            data-original-title="Back To List" class="btn btn-outline-primary mr-1 mb-1 waves-effect waves-light"><i
                class="fa fa-undo "></i></a>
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
                    <h4 class="card-title">Product Info</h4>
                </div>
                <div class="card-content">
                    <div class="card-body">
                        {{-- <form class="form-horizontal" novalidate> --}}
                        @if(isset($data))
                        {!! Form::model($data, ['route' => ['admin.product.update',
                        encodeC($data->id)],'method'=>'post','enctype'=>'multipart/form-data',"class"=>"form-horizontal",
                        'novalidate']) !!}
                        @method('PUT')
                        @else
                        {!! Form::open(['route'
                        =>['admin.product.store'],'method'=>'post','enctype'=>'multipart/form-data',"class"=>"form-horizontal",
                        'novalidate'])
                        !!}
                        @endif

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Select Category <strong data-toggle="tooltip" data-placement="top"
                                            data-original-title="This field is required"
                                            class="text-danger">*</strong></label>
                                    <div class="controls">


                                        {!! Form::select('category_id', $categoryList, null, [
                                        'class' =>'form-control',
                                        'required'=>true,
                                        'data-validation-required-message'=>'This field is required',
                                        'placeholder'=>'select']) !!}
                                    </div>
                                    @error('category_id')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Product Name <strong data-toggle="tooltip" data-placement="top"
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
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Sub Heading <strong data-toggle="tooltip" data-placement="top"
                                            data-original-title="This field is required"
                                            class="text-danger">*</strong></label>
                                    <div class="controls">
                                        {!! Form::text('heading', null, [
                                        'class' =>'form-control',
                                        'required'=>true,
                                        'data-validation-required-message'=>'This field is required',
                                        'placeholder'=>'Heading'])
                                        !!}
                                    </div>
                                    @error('heading')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                            </div>


                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Price (RS) <strong data-toggle="tooltip" data-placement="top"
                                            data-original-title="This field is required"
                                            class="text-danger">*</strong></label>
                                    <div class="controls">
                                        {!! Form::number('price', null, [
                                        'min'=>'0.00',
                                        'pattern'=>"[0-9]+([\.,][0-9]+)?", 'step'=>"0.01",
                                        'class' =>'form-control',
                                        'required'=>true,
                                        'data-validation-required-message'=>'This field is required',
                                        'placeholder'=>'price'])
                                        !!}
                                    </div>
                                    @error('price')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Weight <strong data-toggle="tooltip" data-placement="top"
                                            data-original-title="This field is required"
                                            class="text-danger">*</strong></label>
                                    <div class="controls">
                                        {!! Form::text('weight', null, [
                                        'class' =>'form-control',
                                        'required'=>true,
                                        'data-validation-required-message'=>'This field is required',
                                        'placeholder'=>'weight'])
                                        !!}
                                    </div>
                                    @error('weight')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                            </div>




                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Is featured product?</label>
                                    <div class="controls">
                                        <ul class="list-unstyled mb-0">
                                            <li class="d-inline-block mr-2">
                                                <fieldset>
                                                    <div class="vs-radio-con vs-radio-success">
                                                        {!! Form::radio('is_featured', '1', null,['id'=>'yes']); !!}
                                                        <span class="vs-radio">
                                                            <span class="vs-radio--border"></span>
                                                            <span class="vs-radio--circle"></span>
                                                        </span>
                                                        <span class="">Yes</span>
                                                    </div>
                                                </fieldset>
                                            </li>
                                            <li class="d-inline-block mr-2">
                                                <fieldset>
                                                    <div class="vs-radio-con vs-radio-danger">
                                                        {!! Form::radio('is_featured', '2', true,['id'=>'no']);
                                                        !!}
                                                        <span class="vs-radio">
                                                            <span class="vs-radio--border"></span>
                                                            <span class="vs-radio--circle"></span>
                                                        </span>
                                                        <span class="">No</span>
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


                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Company Name <strong data-toggle="tooltip" data-placement="top"
                                            data-original-title="This field is required"
                                            class="text-danger">*</strong></label>
                                    <div class="controls">
                                        {!! Form::text('company_name', null, [
                                        'class' =>'form-control',
                                        'required'=>true,
                                        'data-validation-required-message'=>'This field is required',
                                        'placeholder'=>'company_name'])
                                        !!}
                                    </div>
                                    @error('company_name')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Company Logo<small> <b>(Image size : Less than 5mb) </b></small></label>
                                    <div class="controls">
                                        {!! Form::file('company_logo', ['class' =>
                                        'form-control','placeholder'=>'pic','accept'=>'image/*']) !!}


                                    </div>
                                </div>
                                @error('company_logo')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Product Video </label>
                                    <div class="controls">
                                        {!! Form::file('video', ['class' =>
                                        'form-control','placeholder'=>'video','accept'=>'video/mp4,video/x-m4v,video/*'])
                                        !!}
                                    </div>
                                </div>
                                @error('video')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Product Image 1<small> <b>(Image size : Less than 5mb) </b></small></label>
                                    <div class="controls">
                                        {!! Form::file('image', ['class' =>
                                        'form-control','placeholder'=>'pic','accept'=>'image/*']) !!}


                                    </div>
                                </div>
                                @error('image')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Product Image 2 <small> <b>(Image size : Less than 5mb) </b></small></label>
                                    <div class="controls">
                                        {!! Form::file('image2', ['class' => 'form-control','placeholder'=>'pic' ,
                                        'accept'=>'image/*']) !!}


                                    </div>
                                </div>
                                @error('image2')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Product Image 3<small> <b>(Image size : Less than 5mb) </b></small></label>
                                    <div class="controls">
                                        {!! Form::file('image3', ['class' => 'form-control','placeholder'=>'pic' ,
                                        'accept'=>'image/*']) !!}


                                    </div>
                                </div>
                                @error('image3')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>





                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="how_to_use">How To Use</label>
                                    <div class="controls">
                                        {!! Form::textarea('how_to_use', null, ['class' =>
                                        'form-control','placeholder'=>'how to use', 'rows'=>4,'id'=>'how_to_use'])
                                        !!}
                                    </div>
                                </div>

                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="ingredients">Ingredients</label>
                                    <div class="controls">
                                        {!! Form::textarea('ingredients', null, ['class' =>
                                        'form-control','placeholder'=>'ingredients', 'rows'=>4,'id'=>'ingredients'])
                                        !!}
                                    </div>
                                </div>

                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="shipping">Shipping</label>
                                    <div class="controls">
                                        {!! Form::textarea('shipping', null, ['class' =>
                                        'form-control','placeholder'=>'shipping', 'rows'=>4,'id'=>'shipping'])
                                        !!}
                                    </div>
                                </div>

                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="meta_keyword">Meta Keyword</label>
                                    <div class="controls">
                                        {!! Form::textarea('meta_keyword', null, ['class' =>
                                        'form-control','placeholder'=>'meta key word', 'rows'=>4,'id'=>'meta_keyword'])
                                        !!}
                                    </div>
                                </div>

                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="meta_description">Meta Descriptions</label>
                                    <div class="controls">
                                        {!! Form::textarea('meta_description', null, ['class' =>
                                        'form-control','rows'=>4,'id'=>'meta_description',
                                        'placeholder'=>'meta keyboard']) !!}
                                    </div>
                                </div>

                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="short_description">Short Page Descriptions</label>
                                    <div class="controls">
                                        {!! Form::textarea('short_description', null, ['class' =>
                                        'form-control','rows'=>4,'id'=>'short_description',
                                        'placeholder'=>'short descriptions'])
                                        !!}
                                    </div>
                                </div>

                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Benefits </label>
                                    <div class="controls">
                                        {!! Form::textarea('description', null, ['class' =>
                                        'form-control','placeholder'=>'','id'=>'description']) !!}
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
