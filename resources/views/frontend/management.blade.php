@extends('frontend.layouts.index')
@section('title')
Management
@endsection


@section('metaTag')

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
<section class="mt-5 mb-5 content-box">
    <div class="container-fluid">
        <div class="row justify-content-lg-center">
            <div class="col-lg-11 col-xl-11">
                <div class="row content">
                    <div class="col-md-12 text-center mb-5">
                        <h3>Board of Directors</h3>
                    </div>

                    @forelse ($bod as $key=>$item)
                    <div class="col-md-4 mb-4 mb-md-0">
                        <div class="card border-0 info-card text-center">
                            <div class="img-holder">
                                <img @if ($item->image!='')

                                src="{{ asset('public/uploads/bod/original') }}/{{ $item->image }}"
                                @else
                                src="{{ asset('public/grow-more/ui/images/owner.jpg') }}"
                                @endif
                                class="img-fluid" alt="Lorem ipsum" title="Lorem ipsum">
                            </div>
                            <div class="card-body">
                                <h5><a href="{{ route('management',['id'=>$item->id]) }}">{{ $item->title }}</a></h5>
                                <p><em>{{ $item->designation }}</em></p>
                                <p class="card-text">{{$item->short_description}}</p>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-md-4 mb-4 mb-md-0">
                        <div class="card border-0 info-card text-center">
                            <div class="img-holder">
                                <img src="https://img.freepik.com/free-photo/bohemian-man-with-his-arms-crossed_1368-3542.jpg?w=740&t=st=1669371060~exp=1669371660~hmac=978b7eb8c46e56f52974db937847cf01a420531465629a408411e0c5b1e67cef"
                                    class="img-fluid" alt="Lorem ipsum" title="Lorem ipsum">
                            </div>
                            <div class="card-body">
                                <h5>Lorem ipsum</h5>
                                <p><em>Founder and Executive Chairman</em></p>
                                <p class="card-text">Some quick example text to build on the card title and make up the
                                    bulk
                                    of the card's content.</p>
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



@section('pageJs')

@endsection
