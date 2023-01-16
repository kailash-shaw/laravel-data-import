@extends('admin.layouts.index')

@section('metaDescription')
Customer List
@endsection

@section('metaKeyword')
Customer List
@endsection

@section('pageTitle')
Customer List
@endsection


<!---:- page css begin -:--->
@section('pageCss')
<link rel="stylesheet" type="text/css"
    href="{{asset('public/admin')}}/app-assets/vendors/css/tables/datatable/datatables.min.css">
@endsection
<!---:- page css end -:--->

@section('breadCrumbs')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-left mb-0">Carrier Route</h2>
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">List
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>
<div class="content-header-right text-md-right col-md-6 col-12 d-md-block d-none">
    <div class="form-group breadcrum-right">
        <a href="{{ route('admin.carrierRoute') }}{{ app('request')->has('date')?'?update=true&date='.app('request')->input('date'):'?update=true' }}"
            data-toggle="tooltip" data-placement="top" data-original-title="Download Report"
            class="btn btn-outline-primary mr-1 mb-1 waves-effect waves-light">
            Update Report
        </a>
    </div>
</div>

@endsection

@section('bodyContent')

<!-- Scroll - horizontal and vertical table -->
<section id="horizontal-vertical">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <form class="form-inline" action="{{ route('admin.carrierRoute') }}" method="GET">
                        <div class="form-group">
                            <label for="email">Select Date: </label>
                            <select name="date" id="date" class="form-control m-1">
                                @for ($i = 2020; $i <=date('Y')+1; $i++) <option value="{{ $i }}" @if (app('request')->
                                    has('date'))
                                    {{( app('request')->input('date')==$i)?'selected':'' }}
                                    @else
                                    {{ (date('Y')==$i)?'selected':''}}
                                    @endif
                                    >{{ $i }}</option>
                                    @endfor
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary btn-md">Submit</button>
                    </form>
                </div>
                <div class="card-content">
                    <div class="card-body card-dashboard">
                        <p class="card-text"></p>
                        <div class="table-responsive">
                            <table class="table nowrap " id="cmsList">
                                <thead>
                                    <tr>
                                        <th>SL#</th>
                                        <th>Carrier Route</th>
                                        <th>Month</th>
                                        <th>Total</th>


                                    </tr>
                                </thead>

                                @forelse ($report as $key=>$item)
                                <tr>
                                    <td> {{ $key+1}}</td>
                                    <td> {{ $item->carrier_route }}</td>
                                    <td>
                                        {{ $item->month_name }}
                                    </td>
                                    <td>
                                        {{ $item->total }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td> No data found.</td>
                                </tr>
                                @endforelse

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--/ Scroll - horizontal and vertical table -->

@endsection
<!---:- page js begin -:--->
@section('pageJs')

<!-- BEGIN: Page Vendor JS-->

<script src="{{asset('public/admin')}}/app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
<script src="{{asset('public/admin')}}/app-assets/vendors/js/tables/datatable/datatables.buttons.min.js"></script>
{{-- <script src="{{asset('public/admin')}}/app-assets/vendors/js/tables/datatable/buttons.html5.min.js"></script>
<script src="{{asset('public/admin')}}/app-assets/vendors/js/tables/datatable/buttons.print.min.js"></script> --}}
<script src="{{asset('public/admin')}}/app-assets/vendors/js/tables/datatable/buttons.bootstrap.min.js"></script>
<script src="{{asset('public/admin')}}/app-assets/vendors/js/tables/datatable/datatables.bootstrap4.min.js"></script>

<script src="{{asset('public/admin')}}/app-assets/vendors/js/extensions/sweetalert2.all.min.js"></script>
<script src="{{asset('public/admin')}}/app-assets/vendors/js/extensions/polyfill.min.js"></script>
<!-- END: Page Vendor JS-->

<script>
    $( function () {

        $( '#cmsList' ).DataTable( {

            "pageLength": 25,


        } );
    } );

</script>
@endsection
<!---:- page js end -:--->
