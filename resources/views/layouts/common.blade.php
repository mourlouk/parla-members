<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', __('Parla Premium — members.parla.gr'))</title>

    {{-- SEO --}}
    <meta name="description" content="{{ __('Parla Premium — manage your membership and billing details.') }}">

    {{-- CSRF --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Favicon --}}
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700" rel="stylesheet" />

    {{-- Assets --}}    
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: Inter, ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, "Apple Color Emoji", "Segoe UI Emoji"; }
        /* Form fields need a visible edge: the framework reset removes it */
        input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]), select, textarea {
            border: 1px solid #cbd5e1; border-radius: .5rem; padding: .5rem .75rem; background: #fff;
        }
    </style>
    
</head>

<body class="min-h-screen bg-white font-sans antialiased text-gray-900">
       
    {{-- TOP NAV --}}
    <header class="sticky top-0 z-40 border-b border-gray-200 bg-white/80 backdrop-blur">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex h-16 items-center justify-between">
                                
                {{-- Brand --}}
                <a href="{{ url('/') }}" class="flex items-center gap-2 font-semibold text-gray-900">                    
                    <div class="h-9 w-9 rounded-xl bg-indigo-600 text-white grid place-items-center font-bold">M</div>
                    <div class="leading-tight whitespace-nowrap">
                        <div class="font-semibold">
                            <span>{!! App\Support\Languages::tags(__('members<1>.parla.gr</1>'), ['<span class="text-indigo-600">']) !!}</span>
                        </div>
                        <div class="hidden sm:block text-xs text-slate-500 -mt-0.5">{{ __('Go Premium') }}</div>
                    </div>
                </a>

                @auth
                <nav class="hidden lg:flex whitespace-nowrap items-center gap-1">
                    <a href="{{ route('membership.profile') }}"
                        class="text-sm font-medium text-gray-700 hover:text-gray-900">
                        {{ __('Membership') }}
                    </a>                    

                    {{-- Support dropdown --}}
                    <div class="relative" x-data="{ open:false }" @keydown.escape.window="open=false">
                        <button type="button"
                                class="px-3 py-2 rounded-lg text-sm font-medium hover:bg-slate-50 text-slate-700 inline-flex items-center gap-2"
                                @click="open=!open"
                                @click.outside="open=false">
                            {{ __('Support') }}
                            <svg class="h-4 w-4 text-slate-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.08 1.04l-4.24 4.5a.75.75 0 0 1-1.08 0l-4.24-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd" />
                            </svg>
                        </button>

                        <div x-show="open" x-transition
                            class="absolute right-0 mt-2 w-56 rounded-2xl border border-slate-200 bg-white shadow-lg overflow-hidden"
                            style="display:none">
                            <a href="{{ route('support.contact') }}" class="block px-4 py-3 text-sm hover:bg-slate-50">{{ __('Contact Us') }}</a>
                            <a href="{{ route('support.faq') }}" class="block px-4 py-3 text-sm hover:bg-slate-50">{{ __('FAQ') }}</a>                        
                            <a href="{{ route('support.guides') }}" class="block px-4 py-3 text-sm hover:bg-slate-50">{{ __('Guides') }}</a>
                        </div>
                    </div>
                </nav>                    

                @include('partials.language')

                {{-- Actions --}}
                <div class="hidden lg:flex whitespace-nowrap items-center gap-4">                                        

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center rounded-md bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-300 shadow-sm">
                            {{ __('Logout') }}
                        </button>
                    </form>                    
                </div>

                {{-- Mobile --}}
                <div class="lg:hidden" x-data="{ open:false }">
                    <button @click="open=!open" class="p-2 rounded-lg hover:bg-slate-50" aria-label="{{ __('Open menu') }}">
                        <svg class="h-6 w-6 text-slate-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <div x-show="open" x-transition style="display:none"
                        class="absolute left-0 right-0 top-16 border-b border-slate-100 bg-white">
                        <div class="mx-auto max-w-7xl px-4 py-4 space-y-1">
                            <a class="block rounded-lg px-3 py-2 text-sm hover:bg-slate-50" href="{{ route('membership.profile') }}">{{ __('Membership') }}</a>                            

                            <div class="pt-2 border-t border-slate-100">
                                <div class="text-xs font-semibold text-slate-500 px-3 py-2">{{ __('Support') }}</div>
                                <a class="block rounded-lg px-3 py-2 text-sm hover:bg-slate-50" href="{{ route('support.contact') }}">{{ __('Contact Us') }}</a>
                                <a class="block rounded-lg px-3 py-2 text-sm hover:bg-slate-50" href="{{ route('support.faq') }}">{{ __('FAQ') }}</a>                                
                                <a class="block rounded-lg px-3 py-2 text-sm hover:bg-slate-50" href="{{ route('support.guides') }}">{{ __('Guides') }}</a>
                            </div>                                                                     

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="inline-flex items-center rounded-md bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-300 shadow-sm">
                                    {{ __('Logout') }}
                                </button>
                            </form>

                        </div>
                    </div>
                </div>
                
                @else

                {{-- Desktop nav --}}
                <nav class="hidden lg:flex whitespace-nowrap items-center gap-2">
                    <a href="https://parla.gr"
                    class="px-3 py-2 rounded-lg text-sm font-medium hover:bg-slate-50 {{ request()->routeIs('marketing.home') ? 'text-[#6341CA]' : 'text-slate-700' }}">
                        {{ __('Home') }}
                    </a>

                    <a href="https://parla.gr/about"
                    class="px-3 py-2 rounded-lg text-sm font-medium hover:bg-slate-50 {{ request()->routeIs('marketing.about') ? 'text-[#6341CA]' : 'text-slate-700' }}">
                        {{ __('About') }}
                    </a>

                    {{-- Microsites --}}
                    <a href="https://members.parla.gr" class="px-3 py-2 rounded-lg text-sm font-medium bg-slate-100 hover:bg-slate-50 text-slate-700">
                        {{ __('Premium') }}
                    </a>
                    <a href="https://community.parla.gr" class="px-3 py-2 rounded-lg text-sm font-medium hover:bg-slate-50 text-slate-700">
                        {{ __('Communities') }}
                    </a>
                    <a href="https://ads.parla.gr" class="px-3 py-2 rounded-lg text-sm font-medium hover:bg-slate-50 text-slate-700">
                        {{ __('Ads') }}
                    </a>

                    {{-- Support dropdown --}}
                    <div class="relative" x-data="{ open:false }" @keydown.escape.window="open=false">
                        <button type="button"
                                class="px-3 py-2 rounded-lg text-sm font-medium hover:bg-slate-50 text-slate-700 inline-flex items-center gap-2"
                                @click="open=!open"
                                @click.outside="open=false">
                            {{ __('Support') }}
                            <svg class="h-4 w-4 text-slate-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.08 1.04l-4.24 4.5a.75.75 0 0 1-1.08 0l-4.24-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd" />
                            </svg>
                        </button>

                        <div x-show="open" x-transition
                            class="absolute right-0 mt-2 w-56 rounded-2xl border border-slate-200 bg-white shadow-lg overflow-hidden"
                            style="display:none">
                            <a href="{{ route('support.contact') }}" class="block px-4 py-3 text-sm hover:bg-slate-50">{{ __('Contact Us') }}</a>
                            <a href="{{ route('support.faq') }}" class="block px-4 py-3 text-sm hover:bg-slate-50">{{ __('FAQ') }}</a>                        
                            <a href="{{ route('support.guides') }}" class="block px-4 py-3 text-sm hover:bg-slate-50">{{ __('Guides') }}</a>
                        </div>
                    </div>
                </nav>       

                @include('partials.language')

                {{-- Actions --}}
                <div class="hidden lg:flex whitespace-nowrap items-center gap-4">
                    
                    <a href="{{ route('login') }}"
                        class="inline-flex items-center rounded-md bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700 shadow-sm">
                        {{ __('Log in') }}
                    </a>

                    <a href="{{ route('register') }}"
                        class="inline-flex items-center rounded-md bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700 shadow-sm">
                        {{ __('Sign up') }}
                    </a>
                    
                </div>

                {{-- Mobile --}}
                <div class="lg:hidden" x-data="{ open:false }">
                    <button @click="open=!open" class="p-2 rounded-lg hover:bg-slate-50" aria-label="{{ __('Open menu') }}">
                        <svg class="h-6 w-6 text-slate-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <div x-show="open" x-transition style="display:none"
                        class="absolute left-0 right-0 top-16 border-b border-slate-100 bg-white">
                        <div class="mx-auto max-w-7xl px-4 py-4 space-y-1">
                            <a class="block rounded-lg px-3 py-2 text-sm hover:bg-slate-50" href="https://parla.gr">{{ __('Home') }}</a>
                            <a class="block rounded-lg px-3 py-2 text-sm hover:bg-slate-50" href="https://parla.gr/about">{{ __('About') }}</a>
                            <a class="block rounded-lg px-3 py-2 text-sm hover:bg-slate-50" href="https://members.parla.gr">{{ __('Premium') }}</a>
                            <a class="block rounded-lg px-3 py-2 text-sm hover:bg-slate-50" href="https://community.parla.gr">{{ __('Communities') }}</a>
                            <a class="block rounded-lg px-3 py-2 text-sm hover:bg-slate-50" href="https://ads.parla.gr">{{ __('Ads') }}</a>

                            <div class="pt-2 border-t border-slate-100">
                                <div class="text-xs font-semibold text-slate-500 px-3 py-2">{{ __('Support') }}</div>
                                <a class="block rounded-lg px-3 py-2 text-sm hover:bg-slate-50" href="{{ route('support.contact') }}">{{ __('Contact Us') }}</a>
                                <a class="block rounded-lg px-3 py-2 text-sm hover:bg-slate-50" href="{{ route('support.faq') }}">{{ __('FAQ') }}</a>                                
                                <a class="block rounded-lg px-3 py-2 text-sm hover:bg-slate-50" href="{{ route('support.guides') }}">{{ __('Guides') }}</a>
                            </div>                                                                 

                            <a href="{{ route('login') }}"
                            class="mt-2 inline-flex w-full items-center justify-center rounded-xl bg-[#6341CA] px-4 py-2 text-sm font-semibold text-white">
                                {{ __('Log in') }}
                            </a>
                            
                            <a href="{{ route('register') }}"
                            class="mt-2 inline-flex w-full items-center justify-center rounded-xl bg-[#6341CA] px-4 py-2 text-sm font-semibold text-white">
                                {{ __('Sign up') }}
                            </a>

                        </div>
                    </div>
                </div>

                @endauth
            </div>
        </div>
    </header>

    {{-- PAGE WRAPPER --}}
    <main class="pt-6">
        {{-- Use the same soft background as guest --}}
        <div class="bg-gradient-to-b from-white to-emerald-300 min-h-[calc(100vh-4rem)]">
            <div class="max-w-7xl mx-auto px-6 py-6">
                @yield('content')
            </div>
        </div>
    </main>

    {{-- Footer --}}    
    <footer class="border-t border-slate-100 bg-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="text-sm text-slate-500">
                    {{ __('© :y Parla.gr. All rights reserved.', ['y' => date('Y')]) }}
                </div>

                <div class="flex flex-wrap items-center gap-x-5 gap-y-3 text-sm">
                    {{-- Cookie settings (withdraw / change preference) --}}
                    <button type="button"
                            onclick="window.ParlaConsent && window.ParlaConsent.openPreferences && window.ParlaConsent.openPreferences()"
                            class="text-slate-500 hover:text-slate-700">
                        {{ __('Cookie settings') }}
                    </button>

                    <a href="{{ route('legal.cookies') }}" class="text-slate-500 hover:text-slate-700">{{ __('Cookies') }}</a>
                    <a href="{{ route('legal.privacy') }}" class="text-slate-500 hover:text-slate-700">{{ __('Privacy') }}</a>
                    <a href="{{ route('legal.terms') }}" class="text-slate-500 hover:text-slate-700">{{ __('Terms') }}</a>
                    <a href="{{ route('support.contact') }}" class="text-slate-500 hover:text-slate-700">{{ __('Contact Us') }}</a>
                </div>
            </div>
        </div>
    </footer>

    {{-- Cookie Consent Banner (granular controls) --}}
    <div id="cookie-consent"
        class="fixed inset-x-0 bottom-0 z-50 hidden bg-white border-t border-slate-200 shadow-lg">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-5">
            <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">

                <div class="max-w-3xl text-sm text-slate-600">
                    {!! App\Support\Languages::tags(__('<1>Privacy & Cookies</1><br> Parla.gr uses essential cookies to ensure proper functionality. With your consent, we may also use analytics cookies (Google Analytics) to improve the service. We do not use cookies for advertising or data resale. <2> Learn more </2>'), ['<strong class="text-slate-900">', '<a href="'.e(route('legal.cookies')).'" class="text-[#6341CA] font-medium hover:underline">']) !!}
                </div>

                <div class="w-full md:w-auto md:min-w-[360px] space-y-3">
                    <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4">
                        <label class="flex items-start gap-3 text-sm">
                            <input type="checkbox" checked disabled class="mt-1 rounded border-slate-300">
                            <span>
                                <span class="font-semibold text-slate-900">{{ __('Essential cookies') }}</span><br>
                                <span class="text-slate-600">{{ __('Required for core functionality and security.') }}</span>
                            </span>
                        </label>

                        <div class="mt-3 border-t border-slate-200 pt-3">
                            <label class="flex items-start gap-3 text-sm">
                                <input id="consent-analytics" type="checkbox" class="mt-1 rounded border-slate-300">
                                <span>
                                    <span class="font-semibold text-slate-900">{{ __('Analytics cookies') }}</span><br>
                                    <span class="text-slate-600">{{ __('Help us understand usage and improve Parla (Google Analytics).') }}</span>
                                </span>
                            </label>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-2">
                        <button id="consent-save"
                                class="rounded-xl bg-[#6341CA] px-4 py-2 text-sm font-semibold text-white hover:opacity-95">
                            {{ __('Save preferences') }}
                        </button>

                        <button id="consent-accept-all"
                                class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            {{ __('Accept all') }}
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>    

    {{-- Consent + Analytics loader (no npm). Server-side sync supported for logged-in users. --}}
    <script>
    (function () {
        const CONSENT_KEY = 'parla_cookie_consent_v1';

        const banner = document.getElementById('cookie-consent');
        const analyticsToggle = document.getElementById('consent-analytics');
        const saveBtn = document.getElementById('consent-save');
        const acceptAllBtn = document.getElementById('consent-accept-all');

        // ✅ Put your real GA4 measurement id here when enabled (e.g. "G-XXXXXXXXXX")
        const GA_MEASUREMENT_ID = 'G-XXXXXXXXXX';

        function safeJsonParse(value) {
            try { return JSON.parse(value); } catch (e) { return null; }
        }

        function getStoredConsent() {
            return safeJsonParse(localStorage.getItem(CONSENT_KEY));
        }

        function setStoredConsent(consent) {
            localStorage.setItem(CONSENT_KEY, JSON.stringify(consent));
        }

        async function syncConsentServer(consent) {
            // Optional server-side persistence: only meaningful if user is logged-in
            // Endpoint should exist on your server; failing silently is fine for guests.
            try {
                const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

                await fetch('/cookie-consent', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        ...(csrf ? {'X-CSRF-TOKEN': csrf} : {})
                    },
                    body: JSON.stringify({
                        analytics: !!consent.analytics
                    })
                });
            } catch (e) {
                // ignore (guests, network errors, endpoint not present yet)
            }
        }

        // ---- Google Consent Mode v2 hooks (analytics only; ads denied by default) ----
        function gtag() { window.dataLayer.push(arguments); }

        function initConsentModeDefaults() {
            window.dataLayer = window.dataLayer || [];

            // Default: deny analytics until user opts-in.
            // ads_storage stays denied (Parla doesn't do ads tracking here).
            gtag('consent', 'default', {
                ad_storage: 'denied',
                ad_user_data: 'denied',
                ad_personalization: 'denied',
                analytics_storage: 'denied',
                functionality_storage: 'granted',
                security_storage: 'granted',
                personalization_storage: 'denied'
            });
        }

        function loadAnalytics() {
            if (window._parlaAnalyticsLoaded) return;
            if (!GA_MEASUREMENT_ID || GA_MEASUREMENT_ID === 'G-XXXXXXXXXX') {
                // GA not configured yet; keep consent stored, but don't load anything.
                return;
            }

            window._parlaAnalyticsLoaded = true;

            // Grant analytics storage now that user consented
            gtag('consent', 'update', { analytics_storage: 'granted' });

            const s = document.createElement('script');
            s.async = true;
            s.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(GA_MEASUREMENT_ID);
            document.head.appendChild(s);

            gtag('js', new Date());
            gtag('config', GA_MEASUREMENT_ID, { anonymize_ip: true });
        }

        function applyConsent(consent) {
            // Apply (or revoke) analytics consent
            if (consent.analytics) {
                loadAnalytics();
            } else {
                // If user declines analytics, keep it denied.
                gtag('consent', 'update', { analytics_storage: 'denied' });
            }
        }

        function openPreferences() {
            // Initialize toggle state based on stored consent
            const existing = getStoredConsent();
            analyticsToggle.checked = !!(existing && existing.analytics);
            banner.classList.remove('hidden');
        }

        function closePreferences() {
            banner.classList.add('hidden');
        }

        function saveConsent(consent) {
            setStoredConsent(consent);
            applyConsent(consent);
            syncConsentServer(consent);
            closePreferences();
        }

        // Expose helper so footer button can open the modal
        window.ParlaConsent = {
            openPreferences,
            getConsent: () => getStoredConsent()
        };

        // Init consent defaults before anything else
        initConsentModeDefaults();

        // First run
        const existing = getStoredConsent();
        if (!existing) {
            // No decision yet: show banner
            analyticsToggle.checked = false;
            banner.classList.remove('hidden');
        } else {
            // Apply stored decision
            analyticsToggle.checked = !!existing.analytics;
            applyConsent(existing);
        }

        // Handlers
        saveBtn?.addEventListener('click', () => {
            saveConsent({
                essential: true,
                analytics: !!analyticsToggle.checked
            });
        });

        acceptAllBtn?.addEventListener('click', () => {
            analyticsToggle.checked = true;
            saveConsent({
                essential: true,
                analytics: true
            });
        });

    })();
    </script>

    {{-- Alpine (needed for Support dropdown) --}}
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @stack('scripts')

</body>
</html>

