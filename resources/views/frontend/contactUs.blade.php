@extends('frontend.layouts.index')
@section('title')
Contact Us
@endsection


@section('metaTag')

@endsection

@section('pageCss')

@endsection


@section('headerTitle')
<header class="header-banner position-relative d-flex align-items-center"
    style="background-image: url('{{ asset('public/grow-more') }}/ui/images/banner-cu.jpg');">
    <div class="container-fluid">
        <div class="row justify-content-lg-center">
            <div class="col-lg-10 text-center">
                <div class="d-flex justify-content-center align-items-center">
                    <div class="content position-absolute">
                        <h1 class="heading">{{ $contactUs->title }}</h1>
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
                    {!! $contactUs->description !!}

                </div>
                <div class="row content">
                    <div class="col-md-3 mb-4 mb-md-0">
                        <div class="card border-0">
                            <div class="card-body">
                                <div class="address-box">
                                    <h5>Our Office:</h5>
                                    <address>
                                        {{ $siteSetting->address1 }}
                                    </address>
                                    <address>
                                        <i class="fa-light fa-phone"></i> {{ $siteSetting->phone1 }}<br>
                                        <i class="fa-light fa-envelope"></i> {{ $siteSetting->email1 }}<br>
                                        <i class="fa-light fa-envelope"></i> {{ $siteSetting->email2 }}
                                    </address>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5 mb-4 mb-md-0">
                        <div class="card border-0">
                            <div class="card-body">
                                {!! $siteSetting->google_map !!}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4 mb-md-0">
                        <div class="card border-0">
                            <div class="card-body contact-form-card">

                                @if (Session::has('alt'))
                                <p class="text-{{ Session::get('alt.type') }}">{{ Session::get('alt.msg') }}</p>
                                @endif
                                <form method="post" action="{{ route('userFeedback') }}">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label" for="name">Name <span>*</span></label>


                                        {!! Form::text('name', null, ["class"=>"form-control", "id"=>"name",
                                        "required"=>true]) !!}

                                        @error('name')
                                        <span class="text-danger">{{ $message  }}</span>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label" for="email">Email <span>*</span></label>
                                        {!! Form::email('email', null, ["class"=>"form-control", "id"=>"email",
                                        "required"=>true]) !!}

                                        @error('email')
                                        <span class="text-danger">{{ $message  }}</span>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label" for="description">Message <span>*</span></label>

                                        {!! Form::textarea('description', null, ['class' =>
                                        'form-control','rows'=>3,'id'=>'description',
                                        'placeholder'=>'message',"required"=>true])
                                        !!}
                                        @error('description')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror

                                    </div>
                                    <button type="submit" class="btn btn-black">Submit</button>
                                </form>
                            </div>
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
