<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'QuestBoard')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @unless (request()->routeIs('login', 'register'))
            @include('partials.navigation')
    @endunless

    @yield('content')

    @unless (request()->routeIs('login', 'register'))
        @include('partials.footer')
    @endunless
</body></html>
