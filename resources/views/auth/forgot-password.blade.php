@extends('layouts.common')

@section('title', __('Forgot your password? — Parla.gr'))

@section('content')
<div class="mx-auto max-w-md px-6 py-12">
    <div class="rounded-xl bg-white p-6 shadow-sm space-y-4">
        <h1 class="text-2xl font-bold text-gray-900">{{ __('Forgot your password?') }}</h1>
        @if(session('status'))
            <p class="rounded-lg bg-green-50 p-3 text-sm text-green-800">{{ session('status') }}</p>
        @endif
        @if($errors->any())
            <p class="rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ $errors->first() }}</p>
        @endif
        <p class="text-sm text-gray-600">{{ __('Type your email address and we will send you a link to set a new password.') }}</p>
        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf
            <label class="block text-sm">{{ __('Email') }}
                <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2">
            </label>
            <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white hover:bg-indigo-700">{{ __('Send the link') }}</button>
        </form>
    </div>
</div>
@endsection
