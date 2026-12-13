<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'ThinkPas')</title>

    {{-- Bootstrap 5 --}}
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    {{-- Bootstrap Icons --}}
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    {{-- CSS ThinkPas --}}
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>

<body>

    @auth

        {{-- LAYOUT UTAMA THINKPAS --}}
        <div class="thinkpas-dashboard">

            {{-- SIDEBAR BERSAMA --}}
            @include('partials.sidebar')

            {{-- KONTEN UTAMA --}}
            <main class="dashboard-main">

                {{-- HEADER BERSAMA --}}
                @include('partials.header')

                {{-- ISI HALAMAN --}}
                @yield('content')

            </main>

        </div>

    @else

        {{-- HALAMAN LOGIN --}}
        @yield('content')

    @endauth


    {{-- Bootstrap JavaScript --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    {{-- JavaScript ThinkPas --}}
    <script src="{{ asset('js/script.js') }}"></script>

    @stack('scripts')

</body>
</html>
