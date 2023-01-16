@extends('admin.layouts.downloadLayout')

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
            <h2 class="content-header-title float-left mb-0">Customer Report Data Of Year {{ $date }}</h2>
        </div>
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
                </div>
                <div class="card-content">
                    <div class="card-body card-dashboard">
                        <p class="card-text"></p>
                        <div class="table-responsive">
                            <table class="table table-bordered nowrap " id="cmsList">
                                <thead>
                                    <tr>
                                        <th>SL#</th>
                                        <th>Month</th>
                                        <th>Total <br>Customers</th>
                                        <th>BrainSell <br>Campaign Customers</th>
                                        <th>Other <br>Channels</th>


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

                                            ({{ round((($item->campaign_users)/$item->total) *100,2)}}%)

                                            @php
                                            $camUser+=floatval($item->campaign_users);
                                            @endphp
                                        </td>
                                        <td>
                                            {{ $item->other_users }}
                                            ( {{ round((($item->other_users)/$item->total) *100,2)}}%)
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
                                    <tr class="font-medium-4 font-bold">
                                        <td></td>
                                        <td>Total</td>
                                        <td>{{ $totalCount }}</td>
                                        <td>
                                            {{ $camUser }} ( {{ round((($camUser)/$totalCount) *100,2)}}%)
                                        </td>
                                        <td>{{ $orther }} ( {{ round((($orther)/$totalCount) *100,2)}}%)
                                        </td>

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

        // $( '#cmsList' ).DataTable( {
        //     "pageLength": 25,
        // } );
    } );

</script>
@endsection
<!---:- page js end -:--->
