@extends('layouts.common')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-start justify-between gap-6">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">{{ __('Membership') }}</h1>
            <p class="mt-1 text-sm text-gray-500">{{ __('Manage your plan, billing info, and subscription status.') }}</p>
        </div>

        @if (session('status'))
            <div class="rounded-md bg-green-50 px-4 py-2 text-sm text-green-800">
                {{ session('status') }}
            </div>
        @endif
    </div>

    @php($payment = [
        'success' => __('Thank you. Premium appears below as soon as the payment is confirmed; reload in a moment if it does not.'),
        'cancelled' => __('The payment was cancelled. You have not been charged.'),
        'failed' => __('The payment did not go through. You can try again.'),
    ][is_string(request('payment')) ? request('payment') : ''] ?? null)
    @if($payment)
        <div class="mb-4 rounded-lg border border-indigo-200 bg-indigo-50 p-4 text-sm text-indigo-900">{{ $payment }}</div>
    @endif
    @if(session('error'))
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">{{ session('error') }}</div>
    @endif

    @include('membership._member')


    <div class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Current status --}}
        <div class="lg:col-span-1 rounded-lg border border-gray-200 bg-white p-5">
            <div class="text-sm font-medium text-gray-900">{{ __('Current status') }}</div>

            <div class="mt-3">
                @if($activeSubscription)
                    <div class="text-lg font-semibold text-gray-900">
                        {{ $activeSubscription->provider === \App\Models\Subscription::DONATION ? __('Premium, paid by a donor') : __($activeSubscription->plan->name) }}
                    </div>
                    <div class="mt-1 text-sm text-gray-600">
                        {!! App\Support\Languages::tags(__('Status: <1>Active</1>'), ['<span class="font-medium text-green-700">']) !!}
                    </div>
                    @if($activeSubscription->ends_at)
                        <div class="mt-1 text-sm text-gray-600">
                            {!! App\Support\Languages::tags(__('Paid until: <1>:format</1>', ['format' => e($activeSubscription->ends_at->format('Y-m-d H:i'))]), ['<span class="font-medium">']) !!}
                        </div>
                    @endif

                    <p class="mt-3 text-sm text-gray-500">
                        {{ __('Premium does not renew by itself. Buy again whenever you like: the time is added to what you have.') }}
                        @if(config('members.expiry_reminder_days') > 0)
                            {{ __('We email you :expiry_reminder_days days before it ends.', ['expiry_reminder_days' => config('members.expiry_reminder_days')]) }}
                        @endif
                    </p>
                @else
                    <div class="text-lg font-semibold text-gray-900">{{ __('Free plan') }}</div>
                    <div class="mt-1 text-sm text-gray-600">
                        {!! App\Support\Languages::tags(__('Status: <1>Free</1>'), ['<span class="font-medium text-gray-700">']) !!}
                    </div>
                    <p class="mt-3 text-sm text-gray-500">
                        {{ __('Upgrade to Premium for :value.', ['value' => \App\Support\Premium::summary()]) }}
                    </p>
                @endif
                @if(\App\Support\Donations::enabled() && (!$activeSubscription || $activeSubscription->provider === \App\Models\Subscription::DONATION))
                    <p class="mt-3 text-sm"><a class="font-semibold text-indigo-700 underline" href="{{ route('membership.place') }}">{{ $activeSubscription ? __('My place, paid by a donor') : __('Can’t spare it? Ask for a place paid by a donor') }}</a></p>
                @endif
            </div>
        </div>

        {{-- Plans --}}
        <div class="lg:col-span-2 rounded-lg border border-gray-200 bg-white p-5">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-sm font-medium text-gray-900">{{ __('Upgrade') }}</div>
                    <div class="text-sm text-gray-500">{{ __('Choose a premium plan.') }}</div>
                </div>
            </div>

            <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($plans as $plan)
                    <div class="rounded-lg border border-gray-200 p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="text-base font-semibold text-gray-900">{{ __($plan->name) }}</div>
                                <div class="mt-1 text-sm text-gray-600">{{ $plan->price_human }}</div>
                            </div>
                            @if($activeSubscription && $activeSubscription->membership_plan_id === $plan->id && $activeSubscription->provider !== \App\Models\Subscription::DONATION)
                                <span class="rounded-full bg-green-50 px-2 py-1 text-xs font-medium text-green-700">{{ __('Current') }}</span>
                            @endif
                        </div>

                        @if($plan->description)
                            <p class="mt-2 text-sm text-gray-600">{{ __($plan->description) }}</p>
                        @endif

                        <ul class="mt-3 space-y-1 text-sm text-gray-600">
                            @foreach(\App\Support\Premium::benefits() as $benefit)
                                <li>• {{ $benefit['text'] }}</li>
                            @endforeach
                        </ul>

                        <form method="POST" action="{{ route('membership.upgrade') }}" class="mt-4">
                            @csrf
                            <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                            <button type="submit"
                                    class="w-full inline-flex justify-center items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                                {{ __('Upgrade via payments.parla.gr') }}
                            </button>
                            <p class="mt-2 text-xs text-gray-500">
                                {{ __('You’ll be redirected to our secure payment portal, then to 2Checkout.') }}
                            </p>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Billing --}}
        <div class="lg:col-span-3 rounded-lg border border-gray-200 bg-white p-5">
            <div class="text-sm font-medium text-gray-900">{{ __('Billing info') }}</div>
            <div class="text-sm text-gray-500">{{ __('Used for invoices/receipts (editable anytime).') }}</div>

            <form method="POST" action="{{ route('membership.billing.update') }}" class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700">{{ __('Full name') }}</label>
                    <input name="full_name" value="{{ old('full_name', $billing->full_name ?? '') }}"
                           class="mt-1 w-full rounded-md border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">{{ __('Billing email') }}</label>
                    <input name="billing_email" value="{{ old('billing_email', $billing->billing_email ?? $user->email) }}"
                           class="mt-1 w-full rounded-md border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">{{ __('Company') }}</label>
                    <input name="company" value="{{ old('company', $billing->company ?? '') }}"
                           class="mt-1 w-full rounded-md border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">{{ __('VAT number') }}</label>
                    <input name="vat_number" value="{{ old('vat_number', $billing->vat_number ?? '') }}"
                           class="mt-1 w-full rounded-md border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">{{ __('Address line 1') }}</label>
                    <input name="address_line1" value="{{ old('address_line1', $billing->address_line1 ?? '') }}"
                           class="mt-1 w-full rounded-md border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">{{ __('Address line 2') }}</label>
                    <input name="address_line2" value="{{ old('address_line2', $billing->address_line2 ?? '') }}"
                           class="mt-1 w-full rounded-md border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">{{ __('City') }}</label>
                    <input name="city" value="{{ old('city', $billing->city ?? '') }}"
                           class="mt-1 w-full rounded-md border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">{{ __('Postal code') }}</label>
                    <input name="postal_code" value="{{ old('postal_code', $billing->postal_code ?? '') }}"
                           class="mt-1 w-full rounded-md border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">{{ __('Country code (e.g. GR)') }}</label>
                    <input name="country_code" value="{{ old('country_code', $billing->country_code ?? '') }}"
                           class="mt-1 w-full rounded-md border-gray-300">
                </div>

                <div class="md:col-span-2">
                    <button class="inline-flex items-center rounded-md bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-black">
                        {{ __('Save billing info') }}
                    </button>
                </div>
            </form>
        </div>

        {{-- History --}}
        <div class="lg:col-span-3 rounded-lg border border-gray-200 bg-white p-5">
            <div class="text-sm font-medium text-gray-900">{{ __('Recent activity') }}</div>

            <div class="mt-3 overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="text-left text-gray-500">
                        <tr>
                            <th class="py-2 pr-4">{{ __('Date') }}</th>
                            <th class="py-2 pr-4">{{ __('Plan') }}</th>
                            <th class="py-2 pr-4">{{ __('Status') }}</th>
                            <th class="py-2 pr-4">{{ __('Ends') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($recentSubscriptions as $s)
                            <tr>
                                <td class="py-2 pr-4 text-gray-700">{{ $s->created_at->format('Y-m-d H:i') }}</td>
                                <td class="py-2 pr-4 text-gray-700">{{ $s->provider === \App\Models\Subscription::DONATION ? __('Paid by a donor') : __($s->plan->name ?? '-') }}</td>
                                <td class="py-2 pr-4 text-gray-700">{{ App\Support\Languages::word($s->status) }}</td>
                                <td class="py-2 pr-4 text-gray-700">{{ $s->ends_at ? $s->ends_at->format('Y-m-d H:i') : '-' }}</td>
                            </tr>
                        @endforeach
                        @if($recentSubscriptions->isEmpty())
                            <tr><td colspan="4" class="py-3 text-gray-500">{{ __('No subscription history yet.') }}</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

    {{-- Password --}}
    <div class="mx-auto mt-6 max-w-5xl rounded-xl bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-gray-900">{{ __('Change password') }}</h2>
        <p class="text-sm text-gray-500">{{ __('Changing it signs your phone out of the app.') }}</p>
        @if($errors->hasAny(['current_password', 'password']))
            <p class="mt-2 text-sm text-red-700">{{ $errors->first('current_password') ?: $errors->first('password') }}</p>
        @endif
        <form method="POST" action="{{ route('membership.password') }}" class="mt-3 grid gap-3 sm:grid-cols-3">
            @csrf
            <label class="text-sm">{{ __('Current password') }}
                <input type="password" name="current_password" required autocomplete="current-password" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2">
            </label>
            <label class="text-sm">{{ __('New password') }}
                <input type="password" name="password" required minlength="8" autocomplete="new-password" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2">
            </label>
            <label class="text-sm">{{ __('New password again') }}
                <input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password" class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2">
            </label>
            <button type="submit" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold sm:col-span-3 sm:justify-self-start">{{ __('Change password') }}</button>
        </form>
    </div>

    {{-- Delete the account --}}
    <div class="mx-auto mt-6 max-w-5xl rounded-xl border border-red-200 bg-white p-6">
        <h2 class="text-lg font-semibold text-red-800">{{ __('Delete account') }}</h2>
        <p class="mt-1 text-sm text-gray-600">
            {{ __('Your name, email, profile, billing details and app sign-in are erased at once, and you leave your communities. This cannot be undone.') }}
            @if($activeSubscription)
                <strong>{{ __('You have Premium until :format: it is lost, with no refund.', ['format' => $activeSubscription->ends_at->format('Y-m-d')]) }}</strong>
            @endif
        </p>
        <p class="mt-1 text-sm text-gray-500">
            {{ __('We keep a record of payments (plan, amount, date and order number, without your name or email) for :payment_record_years years, and any reports and bans needed to keep others safe.', ['payment_record_years' => config('members.payment_record_years')]) }}
        </p>
        @if($errors->deletion->any())
            <p class="mt-2 text-sm text-red-700">{{ $errors->deletion->first() }}</p>
        @endif
        <form method="POST" action="{{ route('membership.delete') }}" class="mt-3 space-y-3">
            @csrf
            <label class="block text-sm">{{ __('Your password') }}
                <input type="password" name="delete_password" required autocomplete="current-password" class="mt-1 block w-full max-w-xs rounded-lg border border-gray-300 px-3 py-2">
            </label>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="understood" value="1" required> {{ __('I understand this cannot be undone') }}
            </label>
            <button type="submit" class="rounded-lg bg-red-700 px-4 py-2 text-sm font-semibold text-white">{{ __('Delete my account') }}</button>
        </form>
    </div>
@endsection
