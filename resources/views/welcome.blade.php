@extends('layouts.common')
@section('full', true)

@php
    use App\Support\Premium;
    $price = Premium::monthlyPrice();
@endphp

@section('content')
<section class="hero">
    <div class="wrap">
        <h1>{{ __('For when you’d like to stay a little longer.') }}</h1>
        <p>{{ __('Talking on Parla is free. Premium gives you :value, and it keeps Parla going for everyone else.', ['value' => Premium::summary()]) }}</p>
        <div class="buttons">
            @auth
                <a class="button lamp" href="{{ route('membership.profile') }}">{{ __('Your membership') }}</a>
            @else
                <a class="button lamp" href="{{ route('register') }}">{{ __('Become premium') }}</a>
                <a class="button quiet" href="{{ route('login') }}">{{ __('I already have an account') }}</a>
            @endauth
        </div>
        <p class="note">{{ __('You pay once. Nothing renews by itself. For adults, 18 and over.') }}</p>
    </div>
    @include('partials.scene')
</section>

<section class="section">
    <div class="wrap two top-aligned">
        <div class="stack">
            <h2>{{ __('What premium adds') }}</h2>
            <ul class="points">
                @foreach (Premium::benefits() as $benefit)
                    <li><h3>{{ $benefit['title'] }}</h3><p>{{ $benefit['text'] }}</p></li>
                @endforeach
            </ul>
        </div>
        <div class="plan lit">
            <h2>{{ __('What it costs') }}</h2>
            <p class="price">
                @if ($price){{ $price }} <small>{{ __('for a month') }}</small>@else<small>{{ __('You see the plans and their prices when you sign up.') }}</small>@endif
            </p>
            <p>{{ __('You pay once for the time you want. Nothing renews by itself, so there is nothing to cancel. Payment is made through 2Checkout; we never see your card.') }}</p>
            @guest<a class="button" href="{{ route('register') }}">{{ __('Become premium') }}</a>@endguest
        </div>
    </div>
</section>

<section class="section tint">
    <div class="wrap">
        <div class="section-head"><h2>{{ __('How to get it') }}</h2></div>
        <ol class="steps">
            <li><h3>{{ __('Make an account') }}</h3><p>{{ __('Here, with your email. It takes a minute.') }}</p></li>
            <li><h3>{{ __('Choose how long') }}</h3><p>{{ __('Pick a plan and pay.') }}</p></li>
            <li><h3>{{ __('Link your phone') }}</h3><p>{{ __('Ask for an app code on your membership page and type it in the app, under Membership.') }}</p></li>
        </ol>
    </div>
</section>

<section class="section night">
    <div class="wrap stack narrow">
        <h2>{{ __('Your account stays apart from your calls.') }}</h2>
        <p>{{ __('The person you talk with never sees your email or payment details. There is no public profile and no conversation history.') }}</p>
    </div>
</section>

<section class="section end">
    <div class="wrap">
        <h2>{{ __('Somebody is still up, and would like to talk.') }}</h2>
        <p>{{ __('Make your account, and the next conversation can last a little longer.') }}</p>
        @auth
            <a class="button" href="{{ config('parla.sites.app') }}">{{ __('Find someone to talk to') }}</a>
        @else
            <a class="button" href="{{ route('register') }}">{{ __('Become premium') }}</a>
        @endauth
    </div>
</section>
@endsection
