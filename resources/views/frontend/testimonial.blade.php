@extends('frontend.layouts.index')
@section('title')
Testimonials
@endsection


@section('metaTag')
<meta name="keyword" content="">
<meta name="descriptions" content="">
@endsection

@section('pageCss')

@endsection


@section('headerTitle')
<header class="header-banner position-relative d-flex align-items-center"
    style="background-image: url('{{ asset('public/grow-more') }}/ui/images/banner-testimonial.jpg');">
    <div class="container-fluid">
        <div class="row justify-content-lg-center">
            <div class="col-lg-10 text-center">
                <div class="d-flex justify-content-center align-items-center">
                    <div class="content position-absolute">
                        <h1 class="heading">Testimonials</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
@endsection


@section('page-content')
@include('frontend.layouts.testimonialCommon')
@endsection



@section('pageJs')

@endsection
