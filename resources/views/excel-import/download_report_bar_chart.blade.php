<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
<!-- BEGIN: Head-->

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="description" content="@yield('metaDescription')">
    <meta name="keywords" content="@yield('metaKeyword')">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="author" content="Grow&More">
    <title>@yield('pageTitle') - {{ env('APP_NAME') }}</title>
    <link rel="apple-touch-icon" href="{{asset('public/admin')}}/app-assets/images/ico/apple-icon-120.png">
    <link rel="shortcut icon" type="image/x-icon" href="{{asset('public/admin')}}/app-assets/images/ico/favicon.ico">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">

    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="{{asset('public/admin')}}/app-assets/vendors/css/vendors.min.css">

    <!-- END: Vendor CSS-->

    <!-- BEGIN: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="{{asset('public/admin')}}/app-assets/css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="{{asset('public/admin')}}/app-assets/css/bootstrap-extended.css">
    <link rel="stylesheet" type="text/css" href="{{asset('public/admin')}}/app-assets/css/colors.css">
    <link rel="stylesheet" type="text/css" href="{{asset('public/admin')}}/app-assets/css/components.css">
    <link rel="stylesheet" type="text/css" href="{{asset('public/admin')}}/app-assets/css/themes/dark-layout.css">
    <link rel="stylesheet" type="text/css" href="{{asset('public/admin')}}/app-assets/css/themes/semi-dark-layout.css">

    <!-- BEGIN: Page CSS-->
    <link rel="stylesheet" type="text/css"
        href="{{asset('public/admin')}}/app-assets/css/core/menu/menu-types/vertical-menu.css">
    <link rel="stylesheet" type="text/css"
        href="{{asset('public/admin')}}/app-assets/css/core/colors/palette-gradient.css">
    <!-- END: Page CSS-->

    <!-- BEGIN: Custom CSS-->
    <link rel="stylesheet" type="text/css" href="{{asset('public/admin')}}/assets/css/style.css">
    <!-- END: Custom CSS-->
    <link rel="stylesheet" type="text/css"
        href="{{asset('public/admin')}}/app-assets/vendors/css/extensions/toastr.css">





    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"
        integrity="sha512-qZvrmS2ekKPF2mSznTQsxqPgnpkI4DNTlrdUmTzrDgektczlKNRRhy5X5AAOnx5S09ydFYWWNSfcEqDTTHgtNA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"
        integrity="sha512-BNaRQnYJYiPSqHHDb58B0yaPfCu+Wgds8Gp/gU33kqBtgNS4tSPHuGibyoeqMV/TJlSKda6FXzoEyYGjTe+vXA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</head>
<!-- END: Head-->

<!-- BEGIN: Body-->

<body class="" id="barChartReport">

    <!-- BEGIN: Content-->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h2 class="content-header-title float-left mb-0">Reports Bar Chart Of Year
                        {{ $date }}

                    </h2>

                </div>
                <div class="card-content">
                    <div class="card-body">
                        @if ($total>0)
                        <div id="barchart_material" style="width: 50%; height: 500px;"></div>
                        @else
                        No Data Found.
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END: Content-->

    <div class="sidenav-overlay"></div>
    <div class="drag-target"></div>

    <footer class="footer footer-static footer-light text-center">
        <p class="clearfix blue-grey lighten-2 mb-0"><span class=" d-block d-md-inline-block mt-25">COPYRIGHT
                &copy; {{ date('Y') }}<a class="text-bold-800 grey darken-2" href="{{ $siteSetting->site_url }}"
                    target="_blank">{{ env('APP_NAME') }},</a>All rights Reserved</span>

            <button class="btn btn-primary btn-icon scroll-top" type="button"><i
                    class="feather icon-arrow-up"></i></button>
        </p>
    </footer>

    <!-- END: Page JS-->
    @if ($total>0)



    <script type="text/javascript">
        google.charts.load( 'current', {
            'packages': [ 'corechart' ]
        } );
        google.charts.setOnLoadCallback( drawChart );

        var dataa = @json( $report );


        function drawChart() {
            var data = google.visualization.arrayToDataTable( [ ...dataa ] );

            var options = {
                title: 'Customer Reports',



            };


            let chart_div = document.getElementById( 'barchart_material' );
            var chart = new google.visualization.ColumnChart( chart_div );

            // Wait for the chart to finish drawing before calling the getImageURI() method.
            google.visualization.events.addListener( chart, 'ready', function () {
                chart_div.innerHTML = '<img style="position:absolute; top:100px; right:10px;" src="' + chart
                    .getImageURI() + '">';
                // console.log( chart_div.innerHTML );


                window.jsPDF = window.jspdf.jsPDF;
                var doc = new jsPDF();
                var elementHTML = document.querySelector( "#barChartReport" );
                setTimeout( () => {
                    doc.html( elementHTML, {
                        callback: function ( doc ) {
                            // Save the PDF
                            doc.save( `Reports Year {{ $date }}` );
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

    @endif

</body>
<!-- END: Body-->

</html>
