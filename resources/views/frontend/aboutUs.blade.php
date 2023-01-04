@extends('frontend.layouts.index')
@section('title')
About Us
@endsection


@section('metaTag')
<meta name="keyword" content="">
<meta name="descriptions" content="">
@endsection

@section('pageCss')

@endsection


@section('headerTitle')
<header class="header-banner position-relative d-flex align-items-center"
    style="background-image: url('{{ asset('public/grow-more') }}/ui/images/banner-au.jpg');">
    <div class="container-fluid">
        <div class="row justify-content-lg-center">
            <div class="col-lg-10 text-center">
                <div class="d-flex justify-content-center align-items-center">
                    <div class="content position-absolute">
                        <h1 class="heading">{{ $aboutUs->title }}</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
@endsection


@section('page-content')
<section class="welcome mt-5 mb-5 content-box">
    <div class="container-fluid">
        <div class="row justify-content-lg-center">
            <div class="col-lg-11 col-xl-11">
                {{-- {{ asset('public/grow-more') }} --}}

                {!! $aboutUs->description !!}
            </div>
        </div>
    </div>
</section>

@include('frontend.layouts.aboutusContent')

@include('frontend.layouts.testimonialCommon')

@endsection



@section('pageJs')

@endsection
