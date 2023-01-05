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
Customer Import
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
            <h2 class="content-header-title float-left mb-0">Customaer Management</h2>
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a>
                    </li>

                    <li class="breadcrumb-item active">Campaign Import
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
                    <h4 class="card-title">Campaign Import</h4>
                    @if(Session::has('success'))
                    <div class="alert alert-success">
                        {{ Session::get('success') }}
                    </div>
                    @endif
                </div>
                <div class="card-content">
                    <div class="card-body">
                        <form class="form-horizontal" action="{{ route('admin.eventImport') }}"
                            enctype="multipart/form-data" method="post">

                            @csrf




                            <div class="mb-3 mt-3 col-4">
                                <label for="formFileLg" class="form-label">Select File</label>
                                <input class="form-control form-control-lg" id="formFileLg" type="file" name="file"
                                    required data-validation-required-message='This field is required'>
                                @error('file')
                                <div class="alert alert-danger">
                                    {{ $message }}
                                </div>

                                @enderror
                            </div>

                            <div class="mb-3 col-4">
                                <label for="event_name"> Event Name</label>
                                <input value="{{ old('event_name') }}" type="text" name="event_name" id="event_name"
                                    class="form-control" required
                                    data-validation-required-message='This field is required'>
                                @error('event_name')
                                <div class="alert alert-danger">
                                    {{ $message }}
                                </div>

                                @enderror
                            </div>
                            <div class="mb-3 col-4">
                                <label for="event_type">Select Event Type</label>
                                <select class="form-control form-select" aria-label="Default select example"
                                    id="event_type" name="event_type">
                                    <option value="Market Mail">Market Mail</option>
                                    <option value="Reminder Mail">Reminder Mail</option>
                                </select>

                                @error('event_type')
                                <div class="alert alert-danger">
                                    {{ $message }}
                                </div>

                                @enderror

                            </div>

                            <div class="mb-3 col-4">
                                <label for="eventMonth">Select Month</label>
                                <select class="form-control form-select" aria-label="Default select example"
                                    name="event_month" id="eventMonth">
                                    @foreach (getMonth() as $month)
                                    <option value="{{  $month }}">
                                        {{  $month }}
                                    </option>
                                    @endforeach
                                </select>

                                @error('event_month')
                                <div class="alert alert-danger">
                                    {{ $message }}
                                </div>

                                @enderror
                            </div>

                            <div class="mb-3 col-4">
                                <label for="eventYear">Select Year</label>
                                <select class="form-control form-select" aria-label="Default select example"
                                    name="event_year" id="eventYear">
                                    @for ($i = 2020; $i <=date('Y')+1; $i++) <option value="{{ $i }}"
                                        {{ (date('Y')==$i)?'selected':''}}>{{ $i }}</option>
                                        @endfor

                                </select>
                                @error('event_year')
                                <div class="alert alert-danger">
                                    {{ $message }}
                                </div>

                                @enderror

                            </div>
                            <div class="mb-3">
                                <button type="submit" class="btn btn-success" id="sub">Submit</button>

                            </div>

                        </form>
                        <a class="btn btn-info btn-sm" href="{{ route('admin.customerImport') }}"
                            rel="noopener noreferrer">Customer
                            Import</a>
                        <a class="btn btn-primary btn-sm" href="{{ route('admin.customerList') }}"
                            rel="noopener noreferrer">Customer
                            List</a>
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
