@extends('admin.auth.layouts.index')
@section('pageCss')

@endsection

@section('pageJs')

@endsection

@section('pageTitle')
Register
@endsection

@section('content-body')
<section class="row flexbox-container">
    <div class="col-xl-8 col-10 d-flex justify-content-center">
        <div class="card bg-authentication rounded-0 mb-0">
            <div class="row m-0">
                <div class="col-lg-6 d-lg-block d-none text-center align-self-center pl-0 pr-3 py-0">
                    <img src="{{asset('public/admin')}}/app-assets/images/pages/register.jpg" alt="branding logo">
                </div>
                <div class="col-lg-6 col-12 p-0">
                    <div class="card rounded-0 mb-0 p-2">
                        <div class="card-header pt-50 pb-1">
                            <div class="card-title">
                                <h4 class="mb-0">Create Account</h4>
                            </div>
                        </div>
                        <p class="px-2">Fill the below form to create a new account.</p>
                        <div class="card-content">
                            <div class="card-body pt-0">
                                <form action="{{ route('admin.register') }}" method="POST">
                                    @csrf
                                    <div class="form-label-group">
                                        <input type="text" id="first_name" class="form-control" placeholder="First Name"
                                            required value="{{ old('first_name') }}" name="first_name">
                                        <label for="first_name">First Name</label>
                                        @error('first_name')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-label-group">
                                        <input type="text" id="last_name" class="form-control" placeholder="Last Name"
                                            required value="{{ old('last_name') }}" name="last_name">
                                        <label for="last_name">Last Name</label>
                                        @error('last_name')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-label-group">
                                        <input type="email" id="email" class="form-control" placeholder="Email" required
                                            name="email" value="{{ old('email') }}">
                                        <label for="email">Email</label>
                                        @error('email')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-label-group">
                                        <input type="password" id="password" class="form-control" placeholder="Password"
                                            required name="password">
                                        <label for="password">Password</label>
                                        @error('password')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-label-group">
                                        <input type="password" id="cpassword" class="form-control"
                                            placeholder="Confirm Password" required name="cpassword">
                                        <label for="cpassword">Confirm Password</label>
                                        @error('cpassword')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-12">
                                            <fieldset class="checkbox">
                                                <div class="vs-checkbox-con vs-checkbox-primary">
                                                    <input type="checkbox" checked>
                                                    <span class="vs-checkbox">
                                                        <span class="vs-checkbox--check">
                                                            <i class="vs-icon feather icon-check"></i>
                                                        </span>
                                                    </span>
                                                    <span class=""> I accept the terms &
                                                        conditions.</span>
                                                </div>
                                            </fieldset>
                                        </div>
                                    </div>
                                    <a href="{{ route('admin.login') }}"
                                        class="btn btn-outline-primary float-left btn-inline mb-50">Login</a>
                                    <button type="submit"
                                        class="btn btn-primary float-right btn-inline mb-50">Register</a>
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
