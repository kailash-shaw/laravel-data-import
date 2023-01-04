<footer class="footer footer-static footer-light text-center">
    <p class="clearfix blue-grey lighten-2 mb-0"><span class=" d-block d-md-inline-block mt-25">COPYRIGHT
            &copy; {{ date('Y') }}<a class="text-bold-800 grey darken-2" href="{{ $siteSetting->site_url }}"
                target="_blank">{{ env('APP_NAME') }},</a>All rights Reserved</span>
        {{-- <span
            class="float-md-right d-none d-md-block">Hand-crafted & Made with<i
                class="feather icon-heart pink"></i></span> --}}
        <button class="btn btn-primary btn-icon scroll-top" type="button"><i class="feather icon-arrow-up"></i></button>
    </p>
</footer>
