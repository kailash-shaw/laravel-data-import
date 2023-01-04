  <footer>
      <div class="container-fluid">
          <div class="row justify-content-lg-center">
              <div class="col-lg-10 col-xl-11">
                  <div class="row">
                      <div class="col-lg-4 col-sm-6 mb-3 mb-sm-0">
                          <img @if ($siteSetting->footer_logo!="")

                          src="{{ asset('public/uploads/siteSetting/original') }}/{{ $siteSetting->footer_logo }}"
                          @else

                          src="{{ asset('public/grow-more') }}/ui/images/logo-gnm.jpg"
                          @endif

                          alt="logo CEF"
                          class="mb-3 fooer-logo">
                          <p>{{$siteSetting->footer_text}}</p>
                      </div>
                      <div class="col-lg-4 col-sm-6 mb-3 mb-sm-0">
                          <div class="address-box">
                              <h5>Our Office</h5>
                              <address>
                                  {{ $siteSetting->address1 }}<br>
                                  {{ $siteSetting->phone1 }}<br>
                                  {{ $siteSetting->email1 }},<br>
                                  {{ $siteSetting->email2 }}<br>
                                  {{ $siteSetting->site_url }}
                              </address>
                          </div>
                      </div>
                      <div class="col-lg-4 col-sm-6">
                          <h5>Stay Informed</h5>
                          @if (Session::has('alt'))
                          <p class="text-{{ Session::get('alt.type') }}">{{ Session::get('alt.msg') }}</p>
                          @endif
                          <form action="{{ route('newsLetterPost') }}" method="post">
                              @csrf
                              @error('email')
                              <p class="text-danger">{{ $message }}</p>
                              @enderror
                              <div class="input-group subscribe mb-2">

                                  <input name="email" value="{{ old('email') }}" type="text"
                                      class="form-control border-0" placeholder="Your email" aria-label="Your email"
                                      aria-describedby="button-addon2">
                                  <button type="submmit" class="btn btn-sm btn-blue" id="button-addon2">
                                      <i class="fa-light fa-arrow-right"></i>
                                  </button>
                              </div>
                          </form>
                          <p class="subs-info">*Subscribe to receive our regular newsletter</p>
                      </div>
                  </div>
                  <hr>
                  <div class="row mt-3">
                      <div class="col-lg-12 text-center">
                          <p class="m-0">&copy; {{ date('Y') }} Grow &amp; More - Business Consultants</p>
                      </div>
                  </div>
              </div>
          </div>

      </div>
  </footer>
