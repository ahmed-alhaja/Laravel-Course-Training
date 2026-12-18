<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Splide & Bootstrap 5.3 CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/splidejs/4.1.4/css/themes/splide-default.min.css"
        integrity="sha512-KhFXpe+VJEu5HYbJyKQs9VvwGB+jQepqb4ZnlhUF/jQGxYJcjdxOTf6cr445hOc791FFLs18DKVpfrQnONOB1g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/css/bootstrap.min.css"
        integrity="sha512-Z/def5z5u2aR89OuzYcxmDJ0Bnd5V1cKqBEbvLOiUNWdg9PQeXVvXLI90SE4QOHGlfLqUnDNVAYyZi8UwUTmWQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('assets/styles/pages/main.css') }}">

    <title>@yield('title', 'VCare')</title>
</head>

<body class="d-flex flex-column min-vh-100 bg-light text-dark">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-md navbar-dark bg-dark sticky-top shadow-sm py-2">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4 m-0" href="{{ url('/') }}">
                V<span class="text-info">Care</span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarSupportedContent">
                <div class="d-flex gap-2 flex-wrap justify-content-center mt-2 mt-md-0">
                    <a class="btn btn-outline-light btn-sm px-3" href="{{ route('dashboard') }}">Home</a>
                    <a class="btn btn-outline-light btn-sm px-3" href="{{ route('posts.index') }}">Posts</a>
                    <a class="btn btn-outline-light btn-sm px-3" href="{{ route('categories.index') }}">Categories</a>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline ms-md-2">
                        @csrf
                        <button type="submit" class="btn btn-danger fw-semibold btn-sm px-3">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content Area (flex-grow-1 بيزق الفوتر لتحت دايماً) -->
    <main class="container py-4 flex-grow-1">
        @yield('content')
    </main>

    <!-- Ultra-Compact Footer -->
    <footer class="bg-dark text-white py-2 mt-auto small">
        <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
            <div class="text-secondary">
                <strong class="text-white">VCare</strong> &copy; {{ date('Y') }} — All rights reserved.
            </div>
            <div class="d-flex gap-3">
                <a href="{{ url('/') }}" class="link-secondary text-decoration-none">Home</a>
                <a href="#" class="link-secondary text-decoration-none">Posts</a>
                <a href="#" class="link-secondary text-decoration-none">Categories</a>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/splidejs/4.1.4/js/splide.min.js"
        integrity="sha512-4TcjHXQMLM7Y6eqfiasrsnRCc8D/unDeY1UGKGgfwyLUCTsHYMxF7/UHayjItKQKIoP6TTQ6AMamb9w2GMAvNg=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/js/bootstrap.bundle.min.js"
        integrity="sha512-ToL6UYWePxjhDQKNioSi4AyJ5KkRxY+F1+Fi7Jgh0Hp5Kk2/s8FD7zusJDdonfe5B00Qw+B8taXxF6CFLnqNCw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</body>

</html>
