<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home :: Welcome to Grow &amp; More - Powering Your Tomorrow :: {{ env('APP_NAME') }}</title>
    @include('frontend.layouts.headerCss')
</head>

<body>
    @include('frontend.layouts.navbar')

    <header class="masthead">
        <div id="carouselExampleIndicators" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-inner">

                {{-- {{ dd($banner) }} --}}

                @forelse ($banners as $key=>$banner)
                <div class="carousel-item {{ $key==0?'active':'' }}"
                    style="background-image: url({{ asset('public/uploads/banner/original') }}/{{ $banner->image }});">
                    <div class="carousel-caption">
                        {!! $banner->description !!}
                    </div>
                </div>
                @empty
                <div class="carousel-item active" style="background-image: url(ui/images/slider-1.jpg);">
                    <div class="carousel-caption">
                        <p>Welcome To</p>
                        <h1>Grow &amp; More</h1>
                        <p>A new-age advisory firm</p>
                    </div>
                </div>
                @endforelse

            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators"
                data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </header>

    <div class="container-fluid content-box">
        <div class="row justify-content-lg-center">
            <div class="col-lg-11 col-xl-11">
                <div class="card-group comp-info">
                    <div class="card text-center rounded-0 shadow">
                        <div class="card-body">
                            <p><img src="{{ asset('public/grow-more') }}/ui/images/development.png" alt="refinery"
                                    width="50">
                            </p>
                            <h4 class="card-title">Organizational Development</h4>
                            <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras laoreet
                                mauris sed semper efficitur.</p>
                        </div>
                        <div class="card-overlay">
                            <div class="overlay-button">
                                <button type="button" class="btn btn-black">Read More</button>
                            </div>
                        </div>
                    </div>
                    <div class="card text-center shadow">
                        <div class="card-body">
                            <p><img src="{{ asset('public/grow-more') }}/ui/images/management.png" alt="infrastructure"
                                    width="50"></p>
                            <h4 class="card-title">H.R. Management</h4>
                            <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras laoreet
                                mauris sed semper efficitur.</p>
                        </div>
                        <div class="card-overlay">
                            <div class="overlay-button">
                                <button type="button" class="btn btn-black">Read More</button>
                            </div>
                        </div>
                    </div>
                    <div class="card text-center shadow">
                        <div class="card-body">
                            <p><img src="{{ asset('public/grow-more') }}/ui/images/consultation.png" alt="oil and gas"
                                    width="50"></p>
                            <h4 class="card-title">Business Consultancy</h4>
                            <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras laoreet
                                mauris sed semper efficitur.</p>
                        </div>
                        <div class="card-overlay">
                            <div class="overlay-button">
                                <button type="button" class="btn btn-black">Read More</button>
                            </div>
                        </div>
                    </div>
                    <div class="card text-center rounded-0 shadow">
                        <div class="card-body">
                            <p><img src="{{ asset('public/grow-more') }}/ui/images/fund-management.png" alt="chemicals"
                                    width="50"></p>
                            <h4 class="card-title">Fund Management</h4>
                            <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras laoreet
                                mauris sed semper efficitur.</p>
                        </div>
                        <div class="card-overlay">
                            <div class="overlay-button">
                                <button type="button" class="btn btn-black">Read More</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="welcome mb-5 content-box">
        <div class="container-fluid">
            <div class="row justify-content-lg-center">
                <div class="col-lg-11 col-xl-11">
                    <div class="row">
                        <div class="col-lg-5 mb-4 text-center">
                            <img src="{{ asset('public/grow-more') }}/ui/images/intro-au.jpg" alt="industry"
                                class="img-fluid img-welcome">
                        </div>
                        <div class="col-lg-7">
                            <div class="content">
                                <h3>Welcome To Grow &amp; More</h3>
                                <h2>We Are The Leading Business Consultants</h2>
                                <p class="common-text-justify">Lorem Ipsum is simply dummy text of the printing and
                                    typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever
                                    since the 1500s, when an unknown printer took a galley of type and scrambled it to
                                    make a type specimen book.</p>
                                <p class="common-text-justify">It has survived not only five centuries, but also the
                                    leap into electronic typesetting, remaining essentially unchanged. It was
                                    popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum
                                    passages, and more recently with desktop publishing software like Aldus PageMaker
                                    including versions of Lorem Ipsum.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('frontend.layouts.aboutusContent')

    @include('frontend.layouts.testimonialCommon')

    @include('frontend.layouts.footer')
    @include('frontend.layouts.footerJs')
</body>

</html>
