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
                        <h1 class="heading">Services</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
@endsection


@section('page-content')
<section class="mt-5 mb-5 content-box">
    <div class="container-fluid">
        <div class="row justify-content-lg-center">
            <div class="col-lg-11 col-xl-11">
                <div class="row content">
                    <div class="col-md-12 mb-5">
                        <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Eligendi quo dolores minima
                            ullam, quos officia inventore consequatur saepe culpa, cupiditate delectus expedita enim
                            facere magni incidunt? Accusantium veniam corrupti soluta.</p>
                    </div>
                </div>
                <div class="row content mb-5">
                    @forelse ($services as $key=>$item)
                    <div class="col-md-4 mb-4 mb-md-0">
                        <div class="card border-0 info-card text-center">
                            <div class="img-holder">
                                <img @if ($item->image!='')

                                src="{{asset('public/uploads/service/original')}}/{{ $item->image }}"
                                @else

                                src="{{asset('public/grow-more')}}/ui/images/handshake.jpg"
                                @endif

                                class="img-fluid"
                                alt="Lorem ipsum" title="Lorem ipsum">
                            </div>
                            <div class="card-body">
                                <h5><a href="{{ route('services',['id'=>$item->id]) }}">{{ $item->title }}</a></h5>
                                <p><em>{{ $item->service_count }}</em></p>
                                <p class="card-text">{{ $item->short_description }}</p>
                                <a href="{{ route('services',['id'=>$item->id]) }}" class="btn btn-black">Read More</a>
                            </div>
                        </div>
                    </div>
                    @empty

                    <div class="col-md-4 mb-4 mb-md-0">
                        <div class="card border-0 info-card text-center">
                            <div class="img-holder">
                                <img src="{{asset('grow-more')}}/ui/images/handshake.jpg" class="img-fluid"
                                    alt="Lorem ipsum" title="Lorem ipsum">
                            </div>
                            <div class="card-body">
                                <h5>Lorem ipsum</h5>
                                <p><em>Service One</em></p>
                                <p class="card-text">Some quick example text to build on the card title and make up
                                    the bulk of the card's content.</p>
                                <a href="{{ route('services',['id'=>$item->id]) }}" class="btn btn-black">Read More</a>
                            </div>
                        </div>
                    </div>
                    @endforelse


                </div>

            </div>
        </div>
    </div>
</section>

@include('frontend.layouts.aboutusContent')

@include('frontend.layouts.testimonialCommon')
@endsection
