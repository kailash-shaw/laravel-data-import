<nav class="navbar navbar-expand-lg sanpc-navbar" id="mainNav">
    <div class="container-fluid top-info-bar">
        <div class="row w-100 ms-0 me-0">
            <div class="col-lg-12">
                <div class="top-info d-block d-sm-flex justify-content-between">
                    <div class="ti-left d-block d-sm-flex align-items-center justify-content-center">
                        <div class="ti-phone">
                            {{$siteSetting->phone1}}
                        </div>
                        <div class="ti-email ms-3">
                            {{$siteSetting->email1}}
                        </div>
                    </div>
                    <div class="ti-right">
                        <div class="social-links">
                            <ul class="list-unstyled">
                                <li>
                                    <a href="{{$siteSetting->indeed_link}}" target="_blank" title="Linkedin"
                                        class="linkd">
                                        <i class="fa-brands fa-linkedin-in"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{$siteSetting->facebook_link}}" target="_blank" title="Facebook"
                                        class="fb">
                                        <i class="fa-brands fa-facebook-f"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{$siteSetting->twitter_link}}" target="_blank" title="Twitter"
                                        class="twtr">
                                        <i class="fa-brands fa-twitter"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{$siteSetting->instagram_link}}" target="_blank" title="Instagram"
                                        class="insta">
                                        <i class="fa-brands fa-instagram"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid ps-0 ps-lg-0 ps-sm-3">
        <a class="navbar-brand" href="{{ url('/') }}">
            <img src="
            @if ($siteSetting->logo!='')
            {{ asset('public/uploads/siteSetting/original') }}/{{ $siteSetting->logo }}" alt="Logo sanpc"
                class="main-logo">
            @else
            {{ asset('public/grow-more') }}/ui/images/logo-gnm.jpg" alt="Logo sanpc" class="main-logo">
            @endif
        </a>
        <button class="navbar-toggler navbar-toggler-right" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon">
                <i class="fa-light fa-bars"></i>
            </span>
        </button>
        <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link {{ mainMenuActive('/') }} {{ mainMenuActive('home') }}"
                        href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item ">
                    <a class="nav-link {{ mainMenuActive('about-us') }}" href="{{ route('aboutUs') }}">About Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ mainMenuActive('management') }}"
                        href="{{ route('management') }}">Management</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ mainMenuActive('services') }}" aria-current="page"
                        href="{{ route('services') }}">Our Services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ mainMenuActive('testimonial') }}"
                        href="{{ route('testimonial') }}">Testimonials</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ mainMenuActive('contact-us') }}" href="{{ route('contactUs') }}">Contact
                        Us</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
