@extends('layouts.common')

@section('content')
<div class="bg-gradient-to-b from-white to-emerald-300">
    <section class="max-w-7xl mx-auto px-6 pt-24 pb-20">
        <div class="max-w-xl mx-auto">
            <div class="text-center">
                <h1 class="text-3xl font-bold text-gray-900">{{ __('Create your Premium account') }}</h1>
                <p class="mt-2 text-sm text-gray-600">
                    {{ __('Sign up in seconds, then you’ll be redirected to our secure payment portal to activate Premium.') }}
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

                <form method="POST" action="{{ route('register.submit') }}" class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('Display name') }}</label>
                            <input type="text"
                                   name="name"
                                   value="{{ old('name') }}"
                                   autocomplete="name"
                                   required
                                   class="mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                            <p class="mt-1 text-xs text-gray-500">{{ __('Used internally — your chats are still anonymous.') }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('Email') }}</label>
                            <input type="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   autocomplete="email"
                                   required
                                   class="mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('Password') }}</label>
                            <input type="password"
                                   name="password"
                                   autocomplete="new-password"
                                   required
                                   class="mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                            <p class="mt-1 text-xs text-gray-500">{{ __('Minimum 8 characters.') }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">{{ __('Confirm password') }}</label>
                            <input type="password"
                                   name="password_confirmation"
                                   autocomplete="new-password"
                                   required
                                   class="mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                    </div>

                    {{-- Plan selector --}}
                    <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <div class="text-sm font-semibold text-gray-900">{{ __('Choose your plan') }}</div>
                                <p class="mt-1 text-sm text-gray-600">
                                    {{ __('You can change or cancel later from your Membership page.') }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-3">
                            @php
                                $selectedPlanId = old('plan_id');
                            @endphp

                            @forelse($plans ?? [] as $plan)
                                <label class="cursor-pointer rounded-lg border bg-white p-4 hover:border-indigo-300">
                                    <div class="flex items-start gap-3">
                                        <input type="radio"
                                               name="plan_id"
                                               value="{{ $plan->id }}"
                                               class="mt-1 text-indigo-600 focus:ring-indigo-500"
                                               @checked($selectedPlanId == $plan->id || (!$selectedPlanId && $loop->first))>

                                        <div class="flex-1">
                                            <div class="flex items-center justify-between gap-3">
                                                <div class="font-semibold text-gray-900">{{ __($plan->name) }}</div>
                                                <div class="text-sm font-semibold text-gray-800">{{ $plan->price_human }}</div>
                                            </div>

                                            @if($plan->description)
                                                <div class="mt-1 text-sm text-gray-600">{{ __($plan->description) }}</div>
                                            @endif

                                            <div class="mt-2 text-xs text-gray-500 space-y-1">
                                                @foreach(\App\Support\Premium::benefits() as $benefit)
                                                    <div>• {{ $benefit['text'] }}</div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </label>
                            @empty
                                <div class="text-sm text-gray-600">
                                    {!! App\Support\Languages::tags(__('No plans are configured yet. Please seed <1>membership_plans</1>.'), ['<code class="text-xs">']) !!}
                                </div>
                            @endforelse
                        </div>

                        <label class="flex items-center gap-2 text-sm text-slate-700">

                            <input type="checkbox" name="adult" value="1" required> {{ __('I am 18 or over') }}

                        </label>

                        @error('adult') <p class="text-sm text-red-600">{{ $message }}</p> @enderror


                        {{-- optional: allow free signup --}}
                        <div class="mt-4 flex items-start gap-2">
                            <input type="checkbox"
                                   name="skip_payment"
                                   value="1"
                                   class="mt-1 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                   @checked(old('skip_payment'))>
                            <div class="text-sm text-gray-700">
                                <div class="font-medium">{{ __('Create account first') }}</div>
                                <div class="text-xs text-gray-500">
                                    {{ __('If checked, you’ll create a free account now and can upgrade later.') }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full inline-flex justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 shadow">
                        {{ __('Sign up & continue') }}
                    </button>

                    <div class="text-xs text-gray-500 text-center">
                        {{ __('By continuing, you agree to our Terms and Privacy policy. Payment is processed securely via our payment portal and 2Checkout.') }}
                    </div>
                </form>

                <div class="mt-6 text-center text-sm text-gray-600">
                    {!! App\Support\Languages::tags(__('Already a member? <1> Log in </1>'), ['<a href="'.e(route('login')).'" class="font-semibold text-indigo-600 hover:text-indigo-700">']) !!}
                </div>
            </div>

            {{-- Small trust bar --}}
            <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4 text-center text-xs text-gray-600">
                <div class="rounded-lg bg-white border border-gray-100 py-3">{{ __('🔒 Anonymous by design') }}</div>
                <div class="rounded-lg bg-white border border-gray-100 py-3">{{ __('🎧 Voice-only chats') }}</div>
                <div class="rounded-lg bg-white border border-gray-100 py-3">{{ __('💳 Secure payments') }}</div>
            </div>
        </div>
    </section>
</div>
@endsection
