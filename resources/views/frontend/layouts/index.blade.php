<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @yield('metaTag')

    <title>@yield('title') - {{ env('APP_NAME') }}</title>
    @include('frontend.layouts.headerCss')

    @yield('pageCss')
</head>

<body>

    @include('frontend.layouts.navbar')

    @yield('headerTitle')

    @yield('page-content')

    @include('frontend.layouts.footer')
    @include('frontend.layouts.footerJs')

    @yield('pageJs')
</body>

</html>
