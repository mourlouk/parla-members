@extends('layouts.common')
@section('full', true)
@section('card', true)

@section('door')
    <h1>{{ __('Create your Premium account') }}</h1>
    <p>{{ __('Sign up in seconds, then you’ll be redirected to our secure payment portal to activate Premium.') }}</p>
@endsection

@section('content')
<section class="section" style="padding-top: 0">
    <div class="wrap" style="max-width: 44rem">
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

            <form method="POST" action="{{ route('register.submit') }}" class="form">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <label>{{ __('Display name') }}
                        <input type="text" name="name" value="{{ old('name') }}" autocomplete="name" required>
                        <small class="fine" style="font-weight: 400">{{ __('Used internally — your chats are still anonymous.') }}</small>
                    </label>
                    <label>{{ __('Email') }}
                        <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
                    </label>
                    <label>{{ __('Password') }}
                        <input type="password" name="password" autocomplete="new-password" required>
                        <small class="fine" style="font-weight: 400">{{ __('Minimum 8 characters.') }}</small>
                    </label>
                    <label>{{ __('Confirm password') }}
                        <input type="password" name="password_confirmation" autocomplete="new-password" required>
                    </label>
                </div>

                <fieldset class="panel warm">
                    <legend class="sr-only">{{ __('Choose your plan') }}</legend>
                    <div>
                        <h2 style="font-size: 1.5rem">{{ __('Choose your plan') }}</h2>
                        <p class="fine">{{ __('You pay once for the time you want. Nothing renews by itself, so there is nothing to cancel.') }}</p>
                    </div>

                    @php $selectedPlanId = old('plan_id'); @endphp
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @forelse($plans ?? [] as $plan)
                            <label class="check rounded-2xl border border-gray-200 bg-white p-4 cursor-pointer hover:border-indigo-400" style="align-items: flex-start">
                                <input type="radio" name="plan_id" value="{{ $plan->id }}" style="margin-top: .3rem"
                                       @checked($selectedPlanId == $plan->id || (!$selectedPlanId && $loop->first))>
                                <span class="flex-1">
                                    <span class="flex items-baseline justify-between gap-3">
                                        <strong>{{ __($plan->name) }}</strong>
                                        <span class="font-display text-xl font-bold">{{ $plan->price_human }}</span>
                                    </span>
                                    @if($plan->description)
                                        <span class="block text-sm text-gray-600 mt-1">{{ __($plan->description) }}</span>
                                    @endif
                                </span>
                            </label>
                        @empty
                            <p class="fine">
                                {!! App\Support\Languages::tags(__('No plans are configured yet. Please seed <1>membership_plans</1>.'), ['<code class="text-xs">']) !!}
                            </p>
                        @endforelse
                    </div>

                    <ul class="ticks" style="font-size: .98rem">
                        @foreach(\App\Support\Premium::benefits() as $benefit)
                            <li>{{ $benefit['text'] }}</li>
                        @endforeach
                    </ul>
                </fieldset>

                <label class="check">
                    <input type="checkbox" name="adult" value="1" required> {{ __('I am 18 or over') }}
                </label>
                @error('adult') <p class="error">{{ $message }}</p> @enderror

                <label class="check" style="align-items: flex-start">
                    <input type="checkbox" name="skip_payment" value="1" style="margin-top: .3rem" @checked(old('skip_payment'))>
                    <span>{{ __('Create account first') }}
                        <small class="fine block" style="font-weight: 400">{{ __('If checked, you’ll create a free account now and can upgrade later.') }}</small>
                    </span>
                </label>

                <button type="submit" class="button lamp">{{ __('Sign up & continue') }}</button>

                <p class="fine" style="text-align: center">
                    {{ __('By continuing, you agree to our Terms and Privacy policy. Payment is processed securely via our payment portal and 2Checkout.') }}
                </p>
            </form>

            <p class="fine" style="margin-top: 1rem; text-align: center">
                {!! App\Support\Languages::tags(__('Already a member? <1> Log in </1>'), ['<a href="'.e(route('login')).'" class="font-semibold">']) !!}
            </p>
        </div>
        <p class="below"><span>{{ __('No real name') }}</span><span>{{ __('Voice only') }}</span><span>{{ __('Payment through 2Checkout') }}</span></p>
    </div>
</section>
@endsection
