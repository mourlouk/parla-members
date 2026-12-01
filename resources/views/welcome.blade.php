@extends('layouts.common')

@section('content')
<div class="bg-gradient-to-b from-white to-emerald-300">

    {{-- HERO --}}
    <section class="max-w-7xl mx-auto px-6 pt-24 pb-20 text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-900">
            {{ __('Talk Freely. Be Heard. Go Premium.') }}
        </h1>

        <p class="mt-6 text-lg text-gray-600 max-w-2xl mx-auto">
            {{ __('Parla is an anonymous voice-chat experience. Premium gives you :value.', ['value' => \App\Support\Premium::summary()]) }}
        </p>

        <div class="mt-10 flex justify-center gap-4">
            <a href="{{ route('register') }}"
               class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-6 py-3 text-base font-semibold text-white hover:bg-indigo-700 shadow">
                {{ __('Sign up for Premium') }}
            </a>

            <a href="{{ route('login') }}"
               class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-6 py-3 text-base font-semibold text-gray-700 hover:bg-gray-50">
                {{ __('Log in') }}
            </a>
        </div>
    </section>

    {{-- BENEFITS --}}
    <section class="max-w-7xl mx-auto px-6 pb-20">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach(\App\Support\Premium::benefits() as $benefit)
                <div class="rounded-xl bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900">{{ $benefit['title'] }}</h3>
                    <p class="mt-2 text-sm text-gray-600">{{ $benefit['text'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- HOW IT WORKS --}}
    <section class="max-w-7xl mx-auto px-6 pb-20">
        <h2 class="text-2xl font-bold text-center text-gray-900">
            {{ __('How Parla Premium Works') }}
        </h2>

        <div class="mt-10 grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
            <div>
                <div class="inline-flex items-center justify-center
                    bg-[#DDF7EC] text-[#1F7A5A]
                    font-bold text-xl
                    rounded-xl
                    px-4 py-2">1</div>
                <h4 class="mt-2 font-semibold text-gray-900">{{ __('Create an account') }}</h4>
                <p class="mt-1 text-sm text-gray-600">
                    {{ __('Sign up in seconds. No public profile required.') }}
                </p>
            </div>

            <div>
                <div class="inline-flex items-center justify-center
                    bg-[#DDF7EC] text-[#1F7A5A]
                    font-bold text-xl
                    rounded-xl
                    px-4 py-2">2</div>
                <h4 class="mt-2 font-semibold text-gray-900">{{ __('Upgrade to Premium') }}</h4>
                <p class="mt-1 text-sm text-gray-600">
                    {{ __('Choose a plan and pay securely via our trusted provider.') }}
                </p>
            </div>

            <div>
                <div class="inline-flex items-center justify-center
                    bg-[#DDF7EC] text-[#1F7A5A]
                    font-bold text-xl
                    rounded-xl
                    px-4 py-2">3</div>
                <h4 class="mt-2 font-semibold text-gray-900">{{ __('Start talking') }}</h4>
                <p class="mt-1 text-sm text-gray-600">
                    {{ __('Enjoy anonymous, voice-only conversations instantly.') }}
                </p>
            </div>
        </div>
    </section>

    {{-- TRUST --}}
    <section class="rounded-xl bg-indigo-600 py-16">
        <div class="max-w-4xl mx-auto px-6 text-center">
            <h2 class="text-xl font-semibold text-white">
                {{ __('Privacy-first. Anonymous by design.') }}
            </h2>
            <p class="mt-4 text-gray-50">
                {{ __('No public profiles. No conversation history. Secure payments handled via our trusted payment partner.') }}
            </p>
        </div>
    </section>

    {{-- FINAL CTA --}}
    <section class="max-w-7xl mx-auto px-6 py-20 text-center">
        <h2 class="text-3xl font-bold text-gray-900">
            {{ __('Ready to upgrade your conversations?') }}
        </h2>

        <div class="mt-8 flex justify-center gap-4">
            <a href="{{ route('register') }}"
               class="rounded-lg bg-indigo-600 px-6 py-3 text-base font-semibold text-white hover:bg-indigo-700 shadow">
                {{ __('Sign up now') }}
            </a>

            <a href="{{ route('login') }}"
               class="rounded-lg border border-gray-300 bg-white px-6 py-3 text-base font-semibold text-gray-700 hover:bg-gray-50">
                {{ __('Log in') }}
            </a>
        </div>
    </section>

</div>
@endsection

