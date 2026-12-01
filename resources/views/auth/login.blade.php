@extends('layouts.common')

@section('content')
<div class="bg-gradient-to-b from-white to-emerald-300">
    <section class="max-w-7xl mx-auto px-6 pt-24 pb-20">
        <div class="max-w-md mx-auto">
            <div class="text-center">
                <h1 class="text-3xl font-bold text-gray-900">{{ __('Welcome back') }}</h1>
                <p class="mt-2 text-sm text-gray-600">
                    {{ __('Log in to manage your Premium membership and billing details.') }}
                </p>
            </div>

            {{-- Card --}}
            <div class="mt-8 rounded-2xl bg-white p-6 shadow-sm border border-gray-100">
                @if ($errors->any())
                    <div class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">
                        <div class="font-semibold">{{ __('Please fix the following:') }}</div>
                        <ul class="mt-2 list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('status'))
                    <p class="mb-3 rounded-lg bg-green-50 p-3 text-sm text-green-800">{{ session('status') }}</p>
                @endif
                <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700">{{ __('Email') }}</label>
                        <input type="email"
                               name="email"
                               value="{{ old('email') }}"
                               autocomplete="email"
                               required
                               class="mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">{{ __('Password') }}</label>
                        <input type="password"
                               name="password"
                               autocomplete="current-password"
                               required
                               class="mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="inline-flex items-center gap-2 text-sm text-gray-600">
                            <input type="checkbox"
                                   name="remember"
                                   value="1"
                                   class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            {{ __('Remember me') }}
                        </label>

                        <a href="{{ route('password.request') }}" class="text-sm text-indigo-700 hover:underline">{{ __('Forgot password?') }}</a>
                    </div>

                    <button type="submit"
                            class="w-full inline-flex justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 shadow">
                        {{ __('Log in') }}
                    </button>
                </form>

                <div class="mt-6 text-center text-sm text-gray-600">
                    {!! App\Support\Languages::tags(__('Not a member yet? <1> Sign up for Premium </1>'), ['<a href="'.e(route('register')).'" class="font-semibold text-indigo-600 hover:text-indigo-700">']) !!}
                </div>
            </div>

            <div class="mt-6 text-center text-xs text-gray-500">
                {{ __('Anonymous by design · Voice only · Secure payments') }}
            </div>
        </div>
    </section>
</div>
@endsection
