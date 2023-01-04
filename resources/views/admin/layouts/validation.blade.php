
    <script>
        $( function () {
            toastr.{{ Session::get('toast.type') }}( '{{ Str::title( Session::get("toast.msg")) }}',
            '{{ Session::get('toast.title') }}',
            {
                "closeButton": true,
                "progressBar": true,
                "hideDuration": 3000
            } );
        } )
    </script>

