@extends('frontend.layouts.index')
@section('title')
Our Services
@endsection

@section('metaTag')
<meta name="keyword" content="">
<meta name="descriptions" content="">
@endsection

@section('headerTitle')
<header class="header-banner position-relative d-flex align-items-center"
    style="background-image: url('{{ asset('public/grow-more') }}/ui/images/banner-our-services.jpg');">
    <div class="container-fluid">
        <div class="row justify-content-lg-center">
            <div class="col-lg-10 text-center">
                <div class="d-flex justify-content-center align-items-center">
                    <div class="content position-absolute">
                        <p>Our</p>
                        <h1 class="heading">Service</h1>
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
                <div class="row">
                    <div class="col-lg-5 mb-4 text-center">
                        <img @if ($services->image!='')

                        src="{{asset('public/uploads/service/original')}}/{{ $services->image }}"
                        @else

                        src="{{asset('public/grow-more')}}/ui/images/handshake.jpg"
                        @endif

                        class="img-fluid" alt="Lorem ipsum" title="Lorem ipsum">
                    </div>
                    <div class="col-lg-7">
                        <div class="content">
                            <h5>{{ $services->title }}</h5>
                            <p><em>{{ $services->service_count }}</em></p>
                            {!! $services->description !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('frontend.layouts.aboutusContent')

@include('frontend.layouts.testimonialCommon')
@endsection
