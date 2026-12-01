@extends('layouts.common')
@section('title', __('FAQ — Parla.gr'))

@section('content')
<div class="bg-gradient-to-b from-white to-emerald-300">

    {{-- HERO --}}
    <section class="max-w-7xl mx-auto px-6 pt-4 pb-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-7">
                <div class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-sm text-emerald-800">
                    {{-- question icon --}}
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.09 9a3 3 0 115.82 1c0 2-3 2-3 4"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 17h.01"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z"/>
                    </svg>
                    {{ __('Premium FAQ') }}
                </div>

                <h1 class="mt-4 text-4xl md:text-5xl font-bold text-gray-900 leading-tight">
                    {!! App\Support\Languages::tags(__('Questions about <1>Parla Premium</1>.'), ['<span class="text-emerald-700">']) !!}
                </h1>

                <p class="mt-5 text-lg text-gray-700 max-w-2xl">
                    {{ __('Everything you need to know about benefits, pricing, and payments. If you don’t find what you’re looking for, contact us and we’ll help.') }}
                </p>

                <div class="mt-7 flex flex-wrap gap-3">
                    <a href="{{ route(auth()->check() ? 'membership.profile' : 'register') }}"
                       class="inline-flex items-center justify-center rounded-lg bg-emerald-700 px-6 py-3 text-base font-semibold text-white hover:bg-emerald-800 shadow">
                        {{ __('Go Premium') }}
                    </a>

                    @if (\Illuminate\Support\Facades\Route::has('login'))
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center justify-center rounded-lg border border-emerald-200 bg-white/70 px-6 py-3 text-base font-semibold text-emerald-800 hover:bg-white">
                            {{ __('Log in') }}
                        </a>
                    @endif

                    <a href="{{ route('support.contact') }}"
                       class="inline-flex items-center justify-center rounded-lg border border-emerald-200 bg-emerald-50 px-6 py-3 text-base font-semibold text-emerald-800 hover:bg-emerald-100">
                        {{ __('Contact support') }}
                    </a>
                </div>

                <div class="mt-6 flex flex-wrap gap-x-6 gap-y-2 text-sm text-gray-700">
                    <div class="inline-flex items-center gap-2">
                        {{-- check icon --}}
                        <svg class="h-5 w-5 text-emerald-700" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M16.704 5.29a1 1 0 010 1.42l-7.25 7.25a1 1 0 01-1.42 0l-3.25-3.25a1 1 0 011.42-1.42l2.54 2.54 6.54-6.54a1 1 0 011.42 0z" clip-rule="evenodd"/>
                        </svg>
                        {{ __('No advertising') }}
                    </div>

                    <div class="inline-flex items-center gap-2">
                        {{-- chat icon --}}
                        <svg class="h-5 w-5 text-emerald-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 15a4 4 0 01-4 4H8l-5 3V7a4 4 0 014-4h10a4 4 0 014 4z"/>
                        </svg>
                        {{ __('Longer conversations') }}
                    </div>

                    <div class="inline-flex items-center gap-2">
                        {{-- shield icon --}}
                        <svg class="h-5 w-5 text-emerald-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 22s8-4 8-10V6l-8-3-8 3v6c0 6 8 10 8 10z"/>
                        </svg>
                        {{ __('Privacy-first') }}
                    </div>
                </div>
            </div>

            {{-- HERO SIDE CARD --}}
            <div class="lg:col-span-5">
                <div class="rounded-2xl bg-white/80 backdrop-blur border border-emerald-100 shadow-sm p-6">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-xl bg-emerald-700 text-white inline-flex items-center justify-center font-bold">P</div>
                        <div>
                            <div class="font-semibold text-gray-900">{{ __('Parla Premium') }}</div>
                            <div class="text-sm text-gray-700">{{ Str::ucfirst(\App\Support\Premium::summary()) }}</div>
                        </div>
                    </div>

                    <div class="mt-6 space-y-4">
                        <div class="rounded-xl border border-emerald-100 bg-emerald-50 p-4">
                            <div class="text-xs font-semibold text-emerald-800">{{ __('MEMBERSHIP') }}</div>
                            <div class="mt-1 text-3xl font-bold text-emerald-900">{{ \App\Support\Premium::monthlyPrice() ?? __('See plans') }}</div>
                            <div class="mt-1 text-sm text-emerald-800">{{ __('for one month, paid once') }}</div>
                            <div class="mt-2 text-xs text-emerald-700">
                                {{ __('Payments are handled securely by our trusted payment processor (2Checkout).') }}
                            </div>
                        </div>

                        <div class="rounded-xl border border-gray-100 bg-white p-4">
                            <div class="text-sm font-semibold text-gray-900">{{ __('No automatic renewal') }}</div>
                            <div class="mt-1 text-sm text-gray-700">
                                {{ __('Nothing is charged again unless you buy again.') }}
                            </div>
                        </div>

                        <a href="{{ route(auth()->check() ? 'membership.profile' : 'register') }}"
                           class="inline-flex w-full items-center justify-center rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800 shadow">
                            {{ __('Upgrade now') }}
                        </a>

                        <div class="text-xs text-gray-600">
                            {{ __('Tip: try one month first.') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="max-w-7xl mx-auto px-6 pb-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            {{-- FAQ LIST --}}
            <div class="lg:col-span-8">
                <div class="rounded-2xl bg-white/85 backdrop-blur border border-gray-100 shadow-sm p-6 md:p-8">
                    <div class="flex items-center justify-between gap-4 flex-wrap">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">{{ __('FAQ') }}</h2>
                            <p class="mt-2 text-gray-700">
                                {{ __('Click a question to expand the answer.') }}
                            </p>
                        </div>

                        <span class="inline-flex items-center rounded-full bg-gray-50 border border-gray-200 px-3 py-1 text-xs font-semibold text-gray-700">
                            {{ __('Updated regularly') }}
                        </span>
                    </div>

                    <div class="mt-8 space-y-3">

                        {{-- Q1 --}}
                        <details class="group rounded-xl border border-gray-200 bg-white px-5 py-4">
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-4">
                                <span class="font-semibold text-gray-900">
                                    {{ __('What are the benefits of becoming a premium member?') }}
                                </span>
                                <span class="ml-auto inline-flex h-9 w-9 items-center justify-center rounded-lg border border-gray-200 bg-gray-50 text-gray-700 group-open:bg-emerald-50 group-open:border-emerald-200 group-open:text-emerald-700">
                                    <svg class="h-5 w-5 group-open:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/>
                                    </svg>
                                    <svg class="h-5 w-5 hidden group-open:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14"/>
                                    </svg>
                                </span>
                            </summary>

                            <div class="mt-3 text-sm text-gray-700 leading-relaxed">
                                {{ __('As a premium member you get:') }}
                            </div>

                            <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                                @foreach(\App\Support\Premium::benefits() as $benefit)
                                    <div class="rounded-xl border border-gray-100 bg-gray-50 p-4">
                                        <div class="font-semibold text-gray-900">{{ $benefit['title'] }}</div>
                                        <div class="mt-1 text-gray-700">{{ $benefit['text'] }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </details>

                        {{-- Q2 --}}
                        <details class="group rounded-xl border border-gray-200 bg-white px-5 py-4">
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-4">
                                <span class="font-semibold text-gray-900">
                                    {{ __('What is the cost of the membership?') }}
                                </span>
                                <span class="ml-auto inline-flex h-9 w-9 items-center justify-center rounded-lg border border-gray-200 bg-gray-50 text-gray-700 group-open:bg-emerald-50 group-open:border-emerald-200 group-open:text-emerald-700">
                                    <svg class="h-5 w-5 group-open:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/>
                                    </svg>
                                    <svg class="h-5 w-5 hidden group-open:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14"/>
                                    </svg>
                                </span>
                            </summary>

                            <div class="mt-3 text-sm text-gray-700 leading-relaxed">
                                @if($price = \App\Support\Premium::monthlyPrice()){!! App\Support\Languages::tags(__('One month costs <1>:price</1>, paid once.', ['price' => e($price)]), ['<span class="font-semibold text-gray-900">']) !!} @endif
                                {!! App\Support\Languages::tags(__('Payments are handled by our trusted payment processor <1>2Checkout</1>.'), ['<span class="font-semibold text-gray-900">']) !!}
                            </div>

                            <div class="mt-4 rounded-xl border border-emerald-100 bg-emerald-50 p-4">
                                <div class="text-sm font-semibold text-emerald-900">{{ __('Billing details') }}</div>
                                <ul class="mt-2 space-y-1 text-sm text-emerald-800 list-disc list-inside">
                                    <li>{{ __('Paid once for each period; nothing renews by itself.') }}</li>
                                    <li>{{ __('Secure checkout handled by 2Checkout.') }}</li>
                                    <li>{{ __('The membership page shows the date you are paid until.') }}</li>
                                </ul>
                            </div>
                        </details>

                        {{-- Q3 --}}
                        <details class="group rounded-xl border border-gray-200 bg-white px-5 py-4">
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-4">
                                <span class="font-semibold text-gray-900">
                                    {{ __('Does Premium renew by itself?') }}
                                </span>
                                <span class="ml-auto inline-flex h-9 w-9 items-center justify-center rounded-lg border border-gray-200 bg-gray-50 text-gray-700 group-open:bg-emerald-50 group-open:border-emerald-200 group-open:text-emerald-700">
                                    <svg class="h-5 w-5 group-open:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/>
                                    </svg>
                                    <svg class="h-5 w-5 hidden group-open:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14"/>
                                    </svg>
                                </span>
                            </summary>

                            <div class="mt-3 text-sm text-gray-700 leading-relaxed">
                                {{ __('No. Each payment buys one period, and nothing is charged again unless you buy again.') }}</div>

                            <div class="mt-4 rounded-xl border border-gray-100 bg-gray-50 p-4 text-sm text-gray-700">
                                <div class="font-semibold text-gray-900">{{ __('What happens when the period ends?') }}</div>
                                <ul class="mt-2 space-y-1 list-disc list-inside text-gray-700">
                                    <li>{{ __('You keep Premium until the date on your membership page.') }}</li>
                                    <li>{{ __('After that, your account continues as a free member.') }}</li>
                                    <li>{{ __('Buy again at any time. If you do so early, the time is added.') }}</li>
                                </ul>
                            </div>
                        </details>

                        {{-- Q4 (extra) --}}
                        <details class="group rounded-xl border border-gray-200 bg-white px-5 py-4">
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-4">
                                <span class="font-semibold text-gray-900">
                                    {{ __('Is Parla Premium still anonymous?') }}
                                </span>
                                <span class="ml-auto inline-flex h-9 w-9 items-center justify-center rounded-lg border border-gray-200 bg-gray-50 text-gray-700 group-open:bg-emerald-50 group-open:border-emerald-200 group-open:text-emerald-700">
                                    <svg class="h-5 w-5 group-open:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/>
                                    </svg>
                                    <svg class="h-5 w-5 hidden group-open:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14"/>
                                    </svg>
                                </span>
                            </summary>

                            <div class="mt-3 text-sm text-gray-700 leading-relaxed">
                                {{ __('Yes. Premium enhances your experience, but Parla remains privacy-first and anonymous by design. There are no public profiles and no public conversation history.') }}
                            </div>

                            <div class="mt-4 rounded-xl border border-emerald-100 bg-emerald-50 p-4">
                                <div class="text-sm font-semibold text-emerald-900">{{ __('Privacy-first') }}</div>
                                <div class="mt-1 text-sm text-emerald-800">
                                    {{ __('Payment processing is handled by 2Checkout. Parla does not expose your identity to other users.') }}
                                </div>
                            </div>
                        </details>

                        {{-- Q5 (extra) --}}
                        <details class="group rounded-xl border border-gray-200 bg-white px-5 py-4">
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-4">
                                <span class="font-semibold text-gray-900">
                                    {{ __('How do premium-only communities work?') }}
                                </span>
                                <span class="ml-auto inline-flex h-9 w-9 items-center justify-center rounded-lg border border-gray-200 bg-gray-50 text-gray-700 group-open:bg-emerald-50 group-open:border-emerald-200 group-open:text-emerald-700">
                                    <svg class="h-5 w-5 group-open:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/>
                                    </svg>
                                    <svg class="h-5 w-5 hidden group-open:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14"/>
                                    </svg>
                                </span>
                            </summary>

                            <div class="mt-3 text-sm text-gray-700 leading-relaxed">
                                {{ __('Premium-only communities are curated spaces where only Premium members can participate. You may receive invitations based on availability, topic interest, and community rules.') }}
                            </div>

                            <div class="mt-4 text-xs text-gray-600">
                                {{ __('Community availability may vary by region and may change over time as we expand.') }}
                            </div>
                        </details>

                    </div>
                </div>
            </div>

            {{-- SIDEBAR --}}
            <div class="lg:col-span-4 space-y-6">
                {{-- Quick links --}}
                <div class="rounded-2xl bg-white/85 backdrop-blur border border-gray-100 shadow-sm p-6">
                    <h3 class="text-lg font-bold text-gray-900">{{ __('Quick links') }}</h3>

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
                                    <div class="font-semibold text-gray-900">{{ __('Upgrade to Premium') }}</div>
                                    <div class="text-sm text-gray-700">{{ \App\Support\Premium::monthlyPrice() }}</div>
                                </div>
                            </div>
                            <span class="text-emerald-700 font-semibold">→</span>
                        </a>

                        <a href="{{ route('support.guides') }}"
                           class="flex items-center justify-between rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 hover:bg-white">
                            <div class="flex items-center gap-3">
                                <div class="h-9 w-9 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-center">
                                    {{-- play icon --}}
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 5v14l11-7-11-7z"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="font-semibold text-gray-900">{{ __('Guides') }}</div>
                                    <div class="text-sm text-gray-700">{{ __('Short walkthroughs') }}</div>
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
                                    <div class="font-semibold text-gray-900">{{ __('Contact support') }}</div>
                                    <div class="text-sm text-gray-700">{{ __('We’ll help you') }}</div>
                                </div>
                            </div>
                            <span class="text-emerald-700 font-semibold">→</span>
                        </a>
                    </div>
                </div>

                {{-- Mini summary --}}
                <div class="rounded-2xl border border-emerald-100 bg-emerald-50 p-6">
                    <div class="text-sm font-semibold text-emerald-900">{{ __('Premium in one line') }}</div>
                    <div class="mt-1 text-sm text-emerald-800">
                        {{ Str::ucfirst(\App\Support\Premium::summary()) }}{{ ($price = \App\Support\Premium::monthlyPrice()) ? __(' — for :price a month', ['price' => $price]) : '' }}.
                    </div>
                </div>

                {{-- Fine print --}}
                <div class="rounded-2xl bg-white/85 backdrop-blur border border-gray-100 shadow-sm p-6">
                    <div class="text-sm font-semibold text-gray-900">{{ __('Billing note') }}</div>
                    <p class="mt-2 text-sm text-gray-700">
                        {{ __('Your payment is processed securely via 2Checkout. If you experience any billing issues, please contact support and include your billing email (if applicable).') }}
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="max-w-7xl mx-auto px-6 pb-20">
        <div class="rounded-2xl bg-white/85 backdrop-blur border border-gray-100 shadow-sm p-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">{{ __('Ready to upgrade?') }}</h2>
                    <p class="mt-2 text-gray-700 max-w-2xl">
                        {{ __('Go Premium for :value.', ['value' => \App\Support\Premium::summary()]) }}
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
