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


<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"
    integrity="sha512-qZvrmS2ekKPF2mSznTQsxqPgnpkI4DNTlrdUmTzrDgektczlKNRRhy5X5AAOnx5S09ydFYWWNSfcEqDTTHgtNA=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"
    integrity="sha512-BNaRQnYJYiPSqHHDb58B0yaPfCu+Wgds8Gp/gU33kqBtgNS4tSPHuGibyoeqMV/TJlSKda6FXzoEyYGjTe+vXA=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>



@endsection
<!---:- page css end -:--->
<!---:- body content begin -:--->
@section('bodyContent')

<!-- Input Validation start -->
<section class="input-validation" id="pieChartReport">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h2 class="content-header-title float-left mb-0">Pie Chart Reports Of Year
                        {{ $month }}, {{ $year }}

                    </h2>
                </div>
                <div class="card-content">
                    <div class="card-body">

                        @if ($total>0)
                        {{-- <div id="barchart_material" style="width: 100%; height: 500px;"></div> --}}
                        <div id="pieChart" style="width: 900px; height: 500px;"></div>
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
    google.charts.load( "current", {
        packages: [ "corechart" ]
    } );
    google.charts.setOnLoadCallback( drawChart );

    function drawChart() {

        var dataa = @json( $report );
        var data = google.visualization.arrayToDataTable( [ ...dataa ] );

        var options = {
            title: 'Users chart of {{app("request")->input("month")}}, {{app("request")->input("year")}}',
            pieHole: 0.4,
        };



        // var chart = new google.visualization.PieChart( document.getElementById( 'donutchart' ) );


        let chart_div = document.getElementById( 'pieChart' );
        var chart = new google.visualization.PieChart( chart_div );

        // Wait for the chart to finish drawing before calling the getImageURI() method.
        google.visualization.events.addListener( chart, 'ready', function () {
            chart_div.innerHTML = '<img style="position:absolute; top:100px; left:-100px;" src="' + chart
                .getImageURI() + '">';
            // console.log( chart_div.innerHTML );


            window.jsPDF = window.jspdf.jsPDF;
            var doc = new jsPDF();
            var elementHTML = document.querySelector( "#pieChartReport" );
            setTimeout( () => {
                doc.html( elementHTML, {
                    callback: function ( doc ) {
                        // Save the PDF
                        doc.save( `Reports Year {{ $year }}` );
                        window.close();
                    },
                    x: 15,
                    y: 15,
                    width: 170, //target width in the PDF document
                    windowWidth: 650 //window width in CSS pixels
                } );
            }, 100 );
        } );




        chart.draw( data, options );
    }

</script>
@endsection
@endif
<!---:- page js end -:--->
