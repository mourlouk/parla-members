@extends('layouts.common')
@section('full', true)
@section('card', true)

@section('title', __('Forgot your password? — Parla.gr'))

@section('door')
    <h1>{{ __('Forgot your password?') }}</h1>
    <p>{{ __('Type your email address and we will send you a link to set a new password.') }}</p>
@endsection

@section('content')
<section class="section" style="padding-top: 0">
    <div class="wrap" style="max-width: 32rem">
        <div class="card-form lifted">
            @if(session('status'))
                <p class="notice" style="margin-bottom: 1.2rem">{{ session('status') }}</p>
            @endif
            @if($errors->any())
                <p class="notice bad" style="margin-bottom: 1.2rem">{{ $errors->first() }}</p>
            @endif
            <form method="POST" action="{{ route('password.email') }}" class="form">
                @csrf
                <label>{{ __('Email') }}
                    <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
                </label>
                <button type="submit" class="button">{{ __('Send the link') }}</button>
            </form>
        </div>
    </div>
</section>
@endsection
