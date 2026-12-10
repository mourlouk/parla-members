@php
    $main = rtrim(config('parla.sites.main'), '/').'/'.app()->getLocale();
    $talk = config('parla.sites.app');
    $version = fn (string $file) => asset($file).'?v='.(@filemtime(public_path($file)) ?: 1);
    $help = [
        ['support.guides', __('How to')],
        ['support.faq', __('Questions')],
        ['support.contact', __('Contact')],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', __('Parla Premium — members.parla.gr'))</title>
    <meta name="description" content="{{ __('Parla Premium — manage your membership and billing details.') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    @include('partials.theme')
</head>
<body>
{{-- After Tailwind's own styles, so the evening look wins where both speak --}}
<link rel="stylesheet" href="{{ $version('css/parla.css') }}">
<link rel="stylesheet" href="{{ $version('css/microsite.css') }}">
<a class="skip" href="#content">{{ __('Skip to the content') }}</a>

<header class="top">
    <div class="wrap">
        <a class="brand" href="{{ url('/') }}"><img src="{{ asset('favicon.png') }}" alt="" width="38" height="38">Parla <span class="site">{{ __('Premium') }}</span></a>

        <nav class="wide" aria-label="{{ __('Menu') }}">
            <ul>
                @auth
                    <li><a href="{{ route('membership.profile') }}" @if(request()->routeIs('membership.*')) aria-current="page" @endif>{{ __('Your membership') }}</a></li>
                @else
                    <li><a href="{{ $main }}">Parla.gr</a></li>
                @endauth
                @foreach ($help as [$route, $label])
                    <li><a href="{{ route($route) }}" @if(request()->routeIs($route)) aria-current="page" @endif>{{ $label }}</a></li>
                @endforeach
            </ul>
        </nav>

        @include('partials.language')

        @auth
            <form method="POST" action="{{ route('logout') }}" class="wide">
                @csrf
                <button type="submit" class="button quiet wide">{{ __('Logout') }}</button>
            </form>
        @else
            <a class="button quiet wide" href="{{ route('login') }}">{{ __('Log in') }}</a>
            <a class="button lamp wide" href="{{ route('register') }}">{{ __('Become premium') }}</a>
        @endauth

        <details class="menu">
            <summary>{{ __('Menu') }}</summary>
            <nav aria-label="{{ __('Menu') }}">
                <ul>
                    @auth
                        <li><a href="{{ route('membership.profile') }}">{{ __('Your membership') }}</a></li>
                    @endauth
                    <li><a href="{{ $main }}">Parla.gr</a></li>
                    @foreach ($help as [$route, $label])
                        <li><a href="{{ route($route) }}">{{ $label }}</a></li>
                    @endforeach
                </ul>
                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="button quiet">{{ __('Logout') }}</button>
                    </form>
                @else
                    <a class="button lamp" href="{{ route('register') }}">{{ __('Become premium') }}</a>
                    <a class="button quiet" href="{{ route('login') }}">{{ __('Log in') }}</a>
                @endauth
            </nav>
        </details>
    </div>
</header>

<main id="content">
    @hasSection('door')
        <div class="door @hasSection('card') with-card @endif">
            <div class="wrap">@yield('door')</div>
        </div>
    @endif
    @hasSection('full')
        @yield('content')
    @else
        <div class="inner">
            <div class="max-w-7xl mx-auto px-6 py-8">
                @yield('content')
            </div>
        </div>
    @endif
</main>

@include('partials.footer')
@include('partials.consent')

{{-- Alpine, for the menus some pages still use --}}
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
@stack('scripts')
</body>
</html>
