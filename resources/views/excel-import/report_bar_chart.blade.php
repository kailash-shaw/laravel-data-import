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
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>

@endsection
<!---:- page css end -:--->


@section('breadCrumbs')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-left mb-0">Reports</h2>
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a>
                    </li>

                    <li class="breadcrumb-item active">Bar Chart
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>
@if ($total>0)
<div class="content-header-right text-md-right col-md-6 col-12 d-md-block d-none">
    <div class="form-group breadcrum-right">
        <a target="_blank"
            href="{{ route('admin.downloadReportBarChart') }}{{ app('request')->has('date')?'?date='.app('request')->input('date'):'' }}"
            data-toggle="tooltip" data-placement="top" data-original-title="Download Report"
            class="btn btn-outline-primary mr-1 mb-1 waves-effect waves-light">
            Download Report
        </a>


    </div>
</div>
@endif


@endsection
<!---:- body content begin -:--->
@section('bodyContent')

<!-- Input Validation start -->
<section class="input-validation">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    {{-- <h4 class="card-title"></h4> --}}
                    <form class="form-inline" action="{{ route('admin.reportBarChart') }}" method="GET">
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
                    <div class="card-body">

                        @if ($total>0)
                        <div id="barchart_material" style="width: 100%; height: 500px;"></div>
                        @else
                        No Data Found.
                        @endif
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
@if ($total>0)


@section('pageJs')
<script type="text/javascript">
    google.charts.load( 'current', {
        'packages': [ 'bar' ]
    } );
    google.charts.setOnLoadCallback( drawChart );

    var dataa = @json( $report );


    function drawChart() {
        var data = google.visualization.arrayToDataTable( [ ...dataa ] );

        var options = {
            chart: {
                title: 'Customer Reports',
                subtitle: '',

            },
            bars: 'verticle', // Required for Material Bar Charts.

        };

        var chart = new google.charts.Bar( document.getElementById( 'barchart_material' ) );

        chart.draw( data, google.charts.Bar.convertOptions( options ) );
    }

</script>
@endsection
@endif
<!---:- page js end -:--->
