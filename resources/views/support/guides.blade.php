@extends('layouts.common')
@section('title', __('Guides — Parla.gr'))

@section('content')
<div class="bg-gradient-to-b from-white to-emerald-300">

    {{-- HERO --}}
    <section class="max-w-7xl mx-auto px-6 pt-4 pb-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-7">
                <div class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-sm text-emerald-800">
                    {{-- play icon --}}
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 5v14l11-7-11-7z"/>
                    </svg>
                    {{ __('Premium Guides') }}
                </div>

                <h1 class="mt-4 text-4xl md:text-5xl font-bold text-gray-900 leading-tight">
                    {!! App\Support\Languages::tags(__('Learn how to unlock <1>Parla Premium</1>.'), ['<span class="text-emerald-700">']) !!}
                </h1>

                <p class="mt-5 text-lg text-gray-700 max-w-2xl">
                    {{ __('Short video walkthroughs that show you exactly how to upgrade your membership and start enjoying all Premium benefits.') }}
                </p>

                <div class="mt-7 flex flex-wrap gap-3">
                    <a href="{{ route(auth()->check() ? 'membership.profile' : 'register') }}"
                       class="inline-flex items-center justify-center rounded-lg bg-emerald-700 px-6 py-3 text-base font-semibold text-white hover:bg-emerald-800 shadow">
                        {{ __('Go Premium') }}
                    </a>

                    <a href="{{ route('support.faq') }}"
                       class="inline-flex items-center justify-center rounded-lg border border-emerald-200 bg-emerald-50 px-6 py-3 text-base font-semibold text-emerald-800 hover:bg-emerald-100">
                        {{ __('Read the FAQ') }}
                    </a>
                </div>

                <div class="mt-6 flex flex-wrap gap-x-6 gap-y-2 text-sm text-gray-700">
                    <div class="inline-flex items-center gap-2">
                        {{-- check icon --}}
                        <svg class="h-5 w-5 text-emerald-700" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M16.704 5.29a1 1 0 010 1.42l-7.25 7.25a1 1 0 01-1.42 0l-3.25-3.25a1 1 0 011.42-1.42l2.54 2.54 6.54-6.54a1 1 0 011.42 0z" clip-rule="evenodd"/>
                        </svg>
                        {{ __('Step-by-step') }}
                    </div>

                    <div class="inline-flex items-center gap-2">
                        {{-- lightning icon --}}
                        <svg class="h-5 w-5 text-emerald-700" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path d="M11.3 1.046a.75.75 0 01.62.831l-.7 6.123h4.12a.75.75 0 01.57 1.237l-7.2 8.4a.75.75 0 01-1.31-.624l.7-6.123H3.98a.75.75 0 01-.57-1.237l7.2-8.4a.75.75 0 01.69-.267z"/>
                        </svg>
                        {{ __('2–3 minutes') }}
                    </div>

                    <div class="inline-flex items-center gap-2">
                        {{-- shield icon --}}
                        <svg class="h-5 w-5 text-emerald-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 22s8-4 8-10V6l-8-3-8 3v6c0 6 8 10 8 10z"/>
                        </svg>
                        {{ __('Secure checkout') }}
                    </div>
                </div>
            </div>

            {{-- HERO SIDE CARD --}}
            <div class="lg:col-span-5">
                <div class="rounded-2xl bg-white/80 backdrop-blur border border-emerald-100 shadow-sm p-6">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-xl bg-emerald-700 text-white inline-flex items-center justify-center font-bold">📱</div>
                        <div>
                            <div class="font-semibold text-gray-900">{{ __('Connect the app') }}</div>
                            <div class="text-sm text-gray-700">{{ __('After you upgrade') }}</div>
                        </div>
                    </div>

                    <div class="mt-6 space-y-4">
                        <div class="rounded-xl border border-emerald-100 bg-emerald-50 p-4">
                            <div class="text-xs font-semibold text-emerald-800">{{ __('THREE STEPS') }}</div>
                            <ul class="mt-2 space-y-2 text-sm text-emerald-900">
                                <li class="flex gap-2">
                                    {!! App\Support\Languages::tags(__('<1></1> Save your profile on the membership page'), ['<span class="mt-1 h-2 w-2 rounded-full bg-emerald-700">']) !!}
                                </li>
                                <li class="flex gap-2">
                                    {!! App\Support\Languages::tags(__('<1></1> Press “Get a code” there'), ['<span class="mt-1 h-2 w-2 rounded-full bg-emerald-700">']) !!}
                                </li>
                                <li class="flex gap-2">
                                    {!! App\Support\Languages::tags(__('<1></1> In the app, open Membership and type the code'), ['<span class="mt-1 h-2 w-2 rounded-full bg-emerald-700">']) !!}
                                </li>
                            </ul>
                        </div>

                        <div class="rounded-xl border border-gray-100 bg-white p-4">
                            <div class="text-sm font-semibold text-gray-900">{{ __('Tip') }}</div>
                            <div class="mt-1 text-sm text-gray-700">
                                {{ __('A code works once and only for a few minutes. Get a new one if it has expired.') }}
                            </div>
                        </div>

                        <div class="rounded-xl border border-gray-100 bg-white p-4">
                            <div class="text-sm font-semibold text-gray-900">{{ __('Need help?') }}</div>
                            <div class="mt-1 text-sm text-gray-700">
                                {!! App\Support\Languages::tags(__('Visit <1>contact</1> and our team will assist you.'), ['<a href="'.e(route('support.contact')).'" class="text-emerald-700 font-semibold hover:underline">']) !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CONTENT --}}
    <section class="max-w-7xl mx-auto px-6 pb-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            {{-- MAIN --}}
            <div class="lg:col-span-8 space-y-6">

                {{-- GUIDE 1 --}}
                <article class="rounded-2xl bg-white/85 backdrop-blur border border-gray-100 shadow-sm p-6 md:p-8">
                    <div class="flex items-start justify-between gap-4 flex-wrap">
                        <div class="flex items-start gap-3">
                            <div class="h-10 w-10 rounded-2xl bg-[#EAFBF3] grid place-items-center text-[#065f46] font-semibold">1</div>
                            <div>
                                <h2 class="text-xl md:text-2xl font-bold text-gray-900">
                                    {{ __('How to upgrade your membership to Premium') }}
                                </h2>
                                <p class="mt-2 text-gray-700">
                                    {{ __('A simple walkthrough that shows exactly how to become a Premium member and get :value.', ['value' => \App\Support\Premium::summary()]) }}
                                </p>
                            </div>
                        </div>

                        <span class="inline-flex items-center rounded-full bg-emerald-50 border border-emerald-200 px-3 py-1 text-xs font-semibold text-emerald-800">
                            {{ __('Beginner') }}
                        </span>
                    </div>

                    {{-- Responsive video placeholder (16:9) --}}
                    <div class="mt-6 overflow-hidden rounded-2xl border border-gray-200 bg-gray-50">
                        <div class="relative w-full" style="padding-top: 56.25%;">
                            {{-- Replace the src with your YouTube embed URL --}}
                            <iframe
                                class="absolute inset-0 h-full w-full"
                                src=""
                                title="{{ __('YouTube video player') }}"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                allowfullscreen>
                            </iframe>

                            {{-- Soft overlay hint if src is empty --}}
                            <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                <div class="text-center px-6">
                                    <div class="inline-flex items-center gap-2 rounded-full bg-white/80 border border-gray-200 px-3 py-1 text-sm text-gray-700">
                                        <svg class="h-4 w-4 text-emerald-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 5v14l11-7-11-7z"/>
                                        </svg>
                                        {{ __('YouTube placeholder') }}
                                    </div>
                                    <div class="mt-2 text-xs text-gray-500">
                                        {!! App\Support\Languages::tags(__('Set the <1>iframe src</1> to your YouTube embed URL.'), ['<span class="font-semibold">']) !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 grid grid-cols-1 sm:grid-cols-3 gap-3 text-sm">
                        <div class="rounded-xl border border-gray-100 bg-gray-50 p-4">
                            <div class="text-xs font-semibold text-gray-500">{{ __('STEP 1') }}</div>
                            <div class="mt-1 font-semibold text-gray-900">{{ __('Open Premium page') }}</div>
                            <div class="mt-1 text-gray-700">{{ __('Click “Go Premium”.') }}</div>
                        </div>
                        <div class="rounded-xl border border-gray-100 bg-gray-50 p-4">
                            <div class="text-xs font-semibold text-gray-500">{{ __('STEP 2') }}</div>
                            <div class="mt-1 font-semibold text-gray-900">{{ __('Complete checkout') }}</div>
                            <div class="mt-1 text-gray-700">{{ __('Secure payment via 2Checkout.') }}</div>
                        </div>
                        <div class="rounded-xl border border-gray-100 bg-gray-50 p-4">
                            <div class="text-xs font-semibold text-gray-500">{{ __('STEP 3') }}</div>
                            <div class="mt-1 font-semibold text-gray-900">{{ __('Enjoy benefits') }}</div>
                            <div class="mt-1 text-gray-700">{{ __('Instant Premium access.') }}</div>
                        </div>
                    </div>
                </article>

            </div>

            {{-- SIDEBAR --}}
            <div class="lg:col-span-4 space-y-6">

                {{-- Quick actions --}}
                <div class="rounded-2xl bg-white/85 backdrop-blur border border-gray-100 shadow-sm p-6">
                    <h3 class="text-lg font-bold text-gray-900">{{ __('Quick actions') }}</h3>

                    <div class="mt-4 space-y-3">
                        <a href="{{ route(auth()->check() ? 'membership.profile' : 'register') }}"
                           class="flex items-center justify-between rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 hover:bg-white">
                            <div class="flex items-center gap-3">
                                <div class="h-9 w-9 rounded-lg bg-emerald-700 text-white flex items-center justify-center">
                                    {{-- star icon --}}
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l2.1 6.47a1 1 0 00.95.69h6.804c.969 0 1.371 1.24.588 1.81l-5.504 4a1 1 0 00-.364 1.118l2.1 6.47c.3.921-.755 1.688-1.54 1.118l-5.504-4a1 1 0 00-1.176 0l-5.504 4c-.784.57-1.838-.197-1.54-1.118l2.1-6.47a1 1 0 00-.364-1.118l-5.504-4c-.783-.57-.38-1.81.588-1.81h6.804a1 1 0 00.95-.69l2.1-6.47z"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="font-semibold text-gray-900">{{ __('Upgrade now') }}</div>
                                    <div class="text-sm text-gray-700">{{ \App\Support\Premium::monthlyPrice() }}</div>
                                </div>
                            </div>
                            <span class="text-emerald-700 font-semibold">→</span>
                        </a>

                        <a href="{{ route('support.faq') }}"
                           class="flex items-center justify-between rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 hover:bg-white">
                            <div class="flex items-center gap-3">
                                <div class="h-9 w-9 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-center">
                                    {{-- question icon --}}
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.09 9a3 3 0 115.82 1c0 2-3 2-3 4"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 17h.01"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="font-semibold text-gray-900">{{ __('FAQ') }}</div>
                                    <div class="text-sm text-gray-700">{{ __('Common questions') }}</div>
                                </div>
                            </div>
                            <span class="text-emerald-700 font-semibold">→</span>
                        </a>

                        <a href="{{ route('support.contact') }}"
                           class="flex items-center justify-between rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 hover:bg-white">
                            <div class="flex items-center gap-3">
                                <div class="h-9 w-9 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-center">
                                    {{-- mail icon --}}
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16v12H4z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M22 6l-10 7L2 6"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="font-semibold text-gray-900">{{ __('Contact') }}</div>
                                    <div class="text-sm text-gray-700">{{ __('Get help') }}</div>
                                </div>
                            </div>
                            <span class="text-emerald-700 font-semibold">→</span>
                        </a>
                    </div>
                </div>

                {{-- Future guides note --}}
                <div class="rounded-2xl border border-emerald-100 bg-emerald-50 p-6">
                    <div class="text-sm font-semibold text-emerald-900">{{ __('More guides coming soon') }}</div>
                    <div class="mt-1 text-sm text-emerald-800">
                        {{ __('We’re planning guides like:') }}
                        <ul class="mt-2 list-disc list-inside">
                            <li>{{ __('Joining your first community') }}</li>
                            <li>{{ __('Getting the most out of premium communities') }}</li>
                        </ul>
                    </div>
                </div>

            </div>

        </div>
    </section>

    {{-- CTA --}}
    <section class="max-w-7xl mx-auto px-6 pb-20">
        <div class="rounded-2xl bg-white/85 backdrop-blur border border-gray-100 shadow-sm p-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">{{ __('Ready to become Premium?') }}</h2>
                    <p class="mt-2 text-gray-700 max-w-2xl">
                        {{ __('Upgrade in minutes and get :value.', ['value' => \App\Support\Premium::summary()]) }}
                    </p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route(auth()->check() ? 'membership.profile' : 'register') }}"
                       class="inline-flex items-center justify-center rounded-lg bg-emerald-700 px-6 py-3 text-base font-semibold text-white hover:bg-emerald-800 shadow">
                        {{ __('Go Premium') }}
                    </a>
                    <a href="{{ url('/') }}"
                       class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-gray-50 px-6 py-3 text-base font-semibold text-gray-800 hover:bg-white">
                        {{ __('Back to home') }}
                    </a>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection
