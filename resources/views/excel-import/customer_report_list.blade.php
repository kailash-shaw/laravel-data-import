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

<style>
    tr.total-tr {
        background-color: lightgoldenrodyellow;
        font-size: 25px;
        font-weight: 900;
    }

</style>
@endsection
<!---:- page css end -:--->

@section('breadCrumbs')
<div class="content-header-left col-md-6 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-left mb-0">Report Data</h2>
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">Customer List
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>
@if (count($report)>0)

<div class="content-header-right text-md-right col-md-6 col-12 d-md-block d-none">
    <div class="form-group breadcrum-right">
        <a href="{{ route('admin.downloadReportList') }}{{ app('request')->has('date')?'?date='.app('request')->input('date'):'' }}"
            data-toggle="tooltip" data-placement="top" data-original-title="Download Report"
            class="btn btn-outline-primary mr-1 mb-1 waves-effect waves-light">
            Download Report
        </a>

        <a href="{{ route('admin.reportBarChart') }}" data-toggle="tooltip" data-placement="top"
            data-original-title=" View Report Graph" class="btn btn-outline-primary mr-1 mb-1 waves-effect waves-light">
            View Report Graph
        </a>
    </div>
</div>
@endif

@endsection

@section('bodyContent')

<!-- Scroll - horizontal and vertical table -->
<section id="horizontal-vertical">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    {{-- <h4 class="card-title">Scroll - horizontal and vertical</h4> --}}

                    <form class="form-inline" action="{{ route('admin.customerReportList') }}" method="GET">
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
                                        <th>Month</th>
                                        <th>Total Customers</th>
                                        <th>BrainSell Campaign Customers</th>
                                        <th>Other Channels</th>


                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                    $totalCount=0;
                                    $camUser=0;
                                    $orther=0;
                                    @endphp
                                    @forelse ($report as $key=>$item)
                                    <tr>
                                        <td> {{ $key+1}}</td>
                                        <td> {{ $item->month_name }}</td>
                                        <td>
                                            {{ $item->total }}

                                            @php
                                            $totalCount+=floatval($item->total);
                                            @endphp
                                        </td>
                                        <td>
                                            {{ $item->campaign_users }}
                                            ( {{ round((($item->campaign_users)/$item->total) *100,2)}}%)
                                            @php
                                            $camUser+=floatval($item->campaign_users);
                                            @endphp
                                        </td>
                                        <td>
                                            {{ $item->other_users }}
                                            (
                                            {{ round((($item->other_users)/$item->total) *100,2)}}%)
                                            @php
                                            $orther+=floatval($item->other_users);
                                            @endphp
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td> No data found.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                                @if (count($report))
                                <tfoot>
                                    <tr class="total-tr">
                                        <td></td>
                                        <td>Total</td>
                                        <td>{{ $totalCount }}</td>
                                        <td>
                                            {{ $camUser }} ( {{ round((($camUser)/$totalCount) *100,2)}}%)
                                        </td>
                                        <td>{{ $orther }} ( {{ round((($orther)/$totalCount) *100,2)}}%)</td>

                                    </tr>
                                </tfoot>
                                @endif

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
