@extends('frontend.layouts.index')
@section('title')
Management
@endsection


@section('metaTag')
<meta name="keyword" content="{{ $bod->meta_keyword }}">
<meta name="descriptions" content="{{ $bod->meta_description }}">
@endsection

@section('pageCss')

@endsection


@section('headerTitle')
<header class="header-banner position-relative d-flex align-items-center"
    style="background-image: url('{{ asset('public/grow-more') }}/ui/images/banner-management.jpg');">
    <div class="container-fluid">
        <div class="row justify-content-lg-center">
            <div class="col-lg-10 text-center">
                <div class="d-flex justify-content-center align-items-center">
                    <div class="content position-absolute">
                        <h1 class="heading">Management</h1>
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
                        <img @if ($bod->image!='')

                        src="{{ asset('public/uploads/bod/original') }}/{{ $bod->image }}"
                        @else
                        src="{{ asset('public/grow-more/ui/images/owner.jpg') }}"
                        @endif

                        class="img-fluid" alt="Lorem ipsum" title="Lorem ipsum">
                    </div>
                    <div class="col-lg-7">
                        <div class="content">
                            <h5>{{ $bod->title }}</h5>
                            <p><em>{{ $bod->designation }}</em></p>
                            {!! $bod->description !!}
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



@section('pageJs')

@endsection
