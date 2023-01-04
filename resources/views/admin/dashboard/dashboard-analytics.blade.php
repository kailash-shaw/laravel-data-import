@extends('admin.layouts.index')

<!---:- page meta keyword begin -:--->
@section('metaKeyword')

@endsection
<!---:- page meta keyword end -:--->

<!---:- page meta description begin -:--->
@section('metaDescription')

@endsection
<!---:- page meta description end -:--->


<!---:- page title begin -:--->
@section('pageTitle')
Dashboard
@endsection
<!---:- page title end -:--->


<!---:- page css begin -:--->
@section('pageCss')
<link rel="stylesheet" type="text/css" href="{{ asset('public/admin') }}/app-assets/vendors/css/charts/apexcharts.css">
<link rel="stylesheet" type="text/css"
    href="{{ asset('public/admin') }}/app-assets/vendors/css/extensions/tether-theme-arrows.css">
<link rel="stylesheet" type="text/css"
    href="{{ asset('public/admin') }}/app-assets/vendors/css/extensions/tether.min.css">
<link rel="stylesheet" type="text/css"
    href="{{ asset('public/admin') }}/app-assets/vendors/css/extensions/shepherd-theme-default.css">
<link rel="stylesheet" type="text/css"
    href="{{ asset('public/admin') }}/app-assets/css/core/menu/menu-types/vertical-menu.css">
<link rel="stylesheet" type="text/css"
    href="{{ asset('public/admin') }}/app-assets/css/core/colors/palette-gradient.css">
<link rel="stylesheet" type="text/css" href="{{ asset('public/admin') }}/app-assets/css/pages/dashboard-analytics.css">
<link rel="stylesheet" type="text/css" href="{{ asset('public/admin') }}/app-assets/css/pages/card-analytics.css">
<link rel="stylesheet" type="text/css" href="{{ asset('public/admin') }}/app-assets/css/plugins/tour/tour.css">
@endsection
<!---:- page css end -:--->


<!---:- bread crums  begin -:--->
@section('breadCrumbs')

@endsection
<!---:- bread crumbs end -:--->

<!---:- body content begin -:--->
@section('bodyContent')
<!-- Dashboard Analytics Start -->
<section id="dashboard-analytics">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12">
            <div class="card bg-analytics text-white">
                <div class="card-content">
                    <div class="card-body text-center">
                        <img src="{{ asset('public/admin') }}/app-assets/images/elements/decore-left.png"
                            class="img-left" alt="
            card-img-left">
                        <img src="{{ asset('public/admin') }}/app-assets/images/elements/decore-right.png"
                            class="img-right" alt="
            card-img-right">
                        <div class="avatar avatar-xl bg-primary shadow mt-0">
                            <div class="avatar-content">
                                <i class="feather icon-award white font-large-1"></i>
                            </div>
                        </div>
                        <div class="text-center">
                            <h1 class="mb-2 text-white">Welcome {{ Auth()->guard('admin')->user()->first_name }}
                                {{ Auth()->guard('admin')->user()->last_name }}</h1>
                            {{-- <p class="m-auto w-75">You have done <strong>57.6%</strong> more sales
                                today. Check your new badge in your profile.</p> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</section>
<!-- Dashboard Analytics end -->
@endsection
<!---:- body content end -:--->




<!---:- page js begin -:--->
@section('pageJs')
<script src="{{ asset('public/admin') }}/app-assets/vendors/js/charts/apexcharts.min.js"></script>
<script src="{{ asset('public/admin') }}/app-assets/vendors/js/extensions/tether.min.js"></script>
<script src="{{ asset('public/admin') }}/app-assets/vendors/js/extensions/shepherd.min.js"></script>
{{-- <script src="{{ asset('public/admin') }}/app-assets/js/scripts/pages/dashboard-analytics.js"></script> --}}
@endsection
<!---:- page js end -:--->
