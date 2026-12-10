@extends('layouts.common')
@section('full', true)
@section('card', true)

@section('door')
    <h1>{{ __('Welcome back') }}</h1>
    <p>{{ __('Log in to manage your Premium membership and billing details.') }}</p>
@endsection

@section('content')
<section class="section" style="padding-top: 0">
    <div class="wrap" style="max-width: 32rem">
        <div class="card-form lifted">
            @if ($errors->any())
                <div class="notice bad" style="margin-bottom: 1.2rem">
                    <strong>{{ __('Please fix the following:') }}</strong>
                    <ul class="list-disc pl-5 mt-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @if(session('status'))
                <p class="notice" style="margin-bottom: 1.2rem">{{ session('status') }}</p>
            @endif

            <form method="POST" action="{{ route('login.submit') }}" class="form">
                @csrf
                <label>{{ __('Email') }}
                    <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
                </label>
                <label>{{ __('Password') }}
                    <input type="password" name="password" autocomplete="current-password" required>
                </label>
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <label class="check">
                        <input type="checkbox" name="remember" value="1"> {{ __('Remember me') }}
                    </label>
                    <a href="{{ route('password.request') }}">{{ __('Forgot password?') }}</a>
                </div>
                <button type="submit" class="button">{{ __('Log in') }}</button>
            </form>

            <p class="fine" style="margin-top: 1.4rem; text-align: center">
                {!! App\Support\Languages::tags(__('Not a member yet? <1> Sign up for Premium </1>'), ['<a href="'.e(route('register')).'" class="font-semibold">']) !!}
            </p>
        </div>
        <p class="below"><span>{{ __('No real name') }}</span><span>{{ __('Voice only') }}</span><span>{{ __('Payment through 2Checkout') }}</span></p>
    </div>
</section>
@endsection
