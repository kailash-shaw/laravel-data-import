@extends('admin.layouts.index')

<!---:- page meta keyword begin -:--->
@section('metaKeyword')
Customer Management
@endsection
<!---:- page meta keyword end -:--->

<!---:- page meta description begin -:--->
@section('metaDescription')
Customer Management
@endsection
<!---:- page meta description end -:--->


<!---:- page title begin -:--->
@section('pageTitle')
Customer {{ isset($data)?'Edit':'Add New' }}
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
            <h2 class="content-header-title float-left mb-0">Customer Management</h2>
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a>
                    </li>

                    <li class="breadcrumb-item active">Customer Import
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
                    <h4 class="card-title">Customer Import</h4>
                    @if(Session::has('success'))
                    <div class="alert alert-success">
                        {{ Session::get('success') }}
                    </div>
                    @endif
                </div>
                <div class="card-content">
                    <div class="card-body">


                        <form action="{{ route('admin.customerImport') }}" enctype="multipart/form-data" method="post">
                            @csrf
                            <div class="mb-3 mt-3 col-4">
                                <label for="formFileLg" class="form-label">Select File</label>
                                <input required class="form-control form-control-lg" id="formFileLg" type="file"
                                    name="file"
                                    accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel">
                                @error('file')
                                <div class="alert alert-danger">
                                    {{ $message }}
                                </div>

                                @enderror
                            </div>

                            <div class="mb-3">
                                <button class="btn btn-success btn-sm" type="submit">Submit</button>


                            </div>
                            <label class="form-check-label">
                                <a class="btn btn-info btn-sm" href="{{ route('admin.eventImport') }}"
                                    rel="noopener noreferrer">Campaign
                                    Import</a>
                                <a class="btn btn-primary btn-sm" href="{{ route('admin.customerList') }}"
                                    rel="noopener noreferrer">Customer
                                    List</a>
                            </label>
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
    $( function () {
        $( "input,select,textarea" ).not( "[type=submit]" ).jqBootstrapValidation();
    } );

</script>
@endsection
<!---:- page js end -:--->
