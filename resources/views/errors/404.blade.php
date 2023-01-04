{{-- <section class="banner pd-page-bnr">
        <div class="banner-content">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="alert alert-danger text-center">
                            <h2 class="display-3">404</h2>
                            <p class="display-5"> {{ $exception->getMessage() }}</p>
</div>
</div>
</div>
</div>
</div>
</section> --}}
<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Bootstrap 5 404 Error Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>


<body>
    <div class="d-flex align-items-center justify-content-center vh-100">
        <div class="text-center">
            <h1 class="display-1 fw-bold">404</h1>
            <p class="fs-3"> <span class="text-danger">Opps!</span> Page not found.</p>
            <p class="lead">
                The page you’re looking for doesn’t exist.
            </p>
            <a href="{{ url('/') }}" class="btn btn-primary">Go Home</a>
        </div>
    </div>
</body>


</html>
