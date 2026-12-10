@extends('layouts.common')
@section('full', true)
@section('card', true)

@section('title', __('Set a new password — Parla.gr'))

@section('door')
    <h1>{{ __('Set a new password') }}</h1>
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
            <form method="POST" action="{{ route('password.update') }}" class="form">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <label>{{ __('Email') }}
                    <input type="email" name="email" value="{{ old('email', $email) }}" required autocomplete="email">
                </label>
                <label>{{ __('New password (8 characters or more)') }}
                    <input type="password" name="password" required minlength="8" autocomplete="new-password">
                </label>
                <label>{{ __('New password again') }}
                    <input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password">
                </label>
                <button type="submit" class="button">{{ __('Save') }}</button>
            </form>
        </div>
    </div>
</section>
@endsection
