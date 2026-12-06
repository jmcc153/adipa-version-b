<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1B4F8A">

    <title>@yield('title', 'Giunti Psychometrics Italia | Test psicometrici e formazione')</title>
    <meta name="description" content="@yield('description', 'Test psicometrici, corsi accreditati e risorse per clinici, scuole e organizzazioni. Valutazione psicologica e formazione per professionisti.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&display=swap">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="c-page">
    <a class="c-skip-link" href="#contenuto">Vai al contenuto</a>

    <div class="l-shell">
        @include('partials.header')

        <main id="contenuto" class="l-main">
            @yield('content')
        </main>

        @include('partials.footer')

        @include('partials.cart')
    </div>

    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
