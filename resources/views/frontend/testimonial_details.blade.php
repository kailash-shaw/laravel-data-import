@extends('frontend.layouts.index')
@section('title')
Testimonials
@endsection


@section('metaTag')
<meta name="keyword" content="{{ $testimonials->meta_keyword }}">
<meta name="descriptions" content="{{ $testimonials->meta_description }}">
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
<section class="welcome mt-5 mb-5 content-box">
    <div class="container-fluid">
        <div class="row justify-content-lg-center">
            <div class="col-lg-11 col-xl-11">
                <div class="row">
                    <div class="col-lg-5 mb-4 text-center">
                        <img @if ($testimonials->image!='')
                        src="{{ asset('public/uploads/testimonial/original') }}/{{ $testimonials->image }}"
                        @else
                        src="{{ asset('public/grow-more') }}/ui/images/cust-2.png"
                        @endif

                        class="img-fluid" alt="Lorem ipsum" title="Lorem ipsum">
                    </div>
                    <div class="col-lg-7">
                        <div class="content">
                            <h5><a
                                    href="{{ route('testimonial',['id'=>$testimonials->id]) }}">{{ $testimonials->title }}</a>
                            </h5>
                            {!! $testimonials->description !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection



@section('pageJs')

@endsection
