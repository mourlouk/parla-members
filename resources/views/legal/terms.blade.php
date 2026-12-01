@extends('layouts.common')

@section('title', __('Terms of Use — Parla.gr'))
@section('meta_description', __('Read the Terms of Use governing access to and use of the Parla.gr anonymous voice chat service.'))

@section('content')
<section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-14">
    <div class="max-w-3xl">
        <h1 class="text-3xl sm:text-4xl font-semibold text-slate-900">
            {{ __('Terms of Use') }}
        </h1>

        <p class="mt-4 text-slate-600">
            {{ __('These Terms of Use (“Terms”) govern your access to and use of the Parla.gr website and services (“Parla”, “Service”, “we”, “us”). By accessing or using Parla.gr, you agree to be bound by these Terms.') }}
        </p>
    </div>

    <div class="mt-10 space-y-10 max-w-3xl">

        {{-- Eligibility --}}
        <div>
            <h2 class="text-xl font-semibold text-slate-900">{{ __('1. Eligibility') }}</h2>
            <p class="mt-2 text-slate-600">
                {!! App\Support\Languages::tags(__('Parla.gr is intended for users who are <1>18 years of age or older</1>. By using the Service, you confirm that you meet this requirement.'), ['<strong>']) !!}
            </p>
        </div>

        {{-- Description of service --}}
        <div>
            <h2 class="text-xl font-semibold text-slate-900">{{ __('2. Description of the Service') }}</h2>
            <p class="mt-2 text-slate-600">
                {{ __('Parla.gr provides an anonymous, voice-only communication platform that allows users to connect with others based on shared interests.') }}
            </p>
            <p class="mt-2 text-slate-600">
                {{ __('Conversations are not monitored, recorded or stored by Parla.gr, and no public user profiles are displayed.') }}
            </p>
        </div>

        {{-- User responsibilities --}}
        <div>
            <h2 class="text-xl font-semibold text-slate-900">{{ __('3. User responsibilities') }}</h2>
            <p class="mt-2 text-slate-600">
                {{ __('By using Parla.gr, you agree to:') }}
            </p>
            <ul class="mt-3 space-y-2 text-slate-600 list-disc list-inside">
                <li>{{ __('Use the Service in a respectful and lawful manner.') }}</li>
                <li>{{ __('Not engage in harassment, hate speech, threats, or abusive behavior.') }}</li>
                <li>{{ __('Not share illegal, harmful, or inappropriate content.') }}</li>
                <li>{{ __('Not attempt to identify, track, or deanonymize other users.') }}</li>
                <li>{{ __('Not misuse the Service for spam, scams, or fraudulent activity.') }}</li>
            </ul>
        </div>

        {{-- Prohibited conduct --}}
        <div>
            <h2 class="text-xl font-semibold text-slate-900">{{ __('4. Prohibited conduct') }}</h2>
            <p class="mt-2 text-slate-600">
                {{ __('You must not:') }}
            </p>
            <ul class="mt-3 space-y-2 text-slate-600 list-disc list-inside">
                <li>{{ __('Use the Service for any illegal purpose.') }}</li>
                <li>{{ __('Record, distribute, or publish conversations without the consent of all parties.') }}</li>
                <li>{{ __('Impersonate another person or provide misleading information.') }}</li>
                <li>{{ __('Attempt to interfere with the security or integrity of the Service.') }}</li>
                <li>{{ __('Reverse engineer or attempt to access Parla’s systems without authorization.') }}</li>
            </ul>
        </div>

        {{-- Moderation --}}
        <div>
            <h2 class="text-xl font-semibold text-slate-900">{{ __('5. Moderation and enforcement') }}</h2>
            <p class="mt-2 text-slate-600">
                {{ __('Parla.gr reserves the right to monitor usage patterns and take appropriate action in response to violations of these Terms.') }}
            </p>
            <p class="mt-2 text-slate-600">
                {{ __('This may include restricting access, suspending features, or permanently banning users, without prior notice, where necessary to protect the Service and its users.') }}
            </p>
        </div>

        {{-- Premium --}}
        <div>
            <h2 class="text-xl font-semibold text-slate-900">{{ __('6. Premium features and payments') }}</h2>
            <p class="mt-2 text-slate-600">
                {{ __('Certain features of Parla.gr may be available only to Premium users. Premium access is optional and subject to payment.') }}
            </p>
            <p class="mt-2 text-slate-600">
                {!! App\Support\Languages::tags(__('All payments are processed securely by our payment provider <1>2Checkout</1>. Parla.gr does not store or process payment card details.'), ['<strong>']) !!}
            </p>
            <p class="mt-2 text-slate-600">
                {{ __('Billing terms, refunds, and invoicing are governed by 2Checkout’s policies.') }}
            </p>
        </div>

        {{-- Availability --}}
        <div>
            <h2 class="text-xl font-semibold text-slate-900">{{ __('7. Availability and changes') }}</h2>
            <p class="mt-2 text-slate-600">
                {{ __('We aim to provide reliable access to the Service, but we do not guarantee uninterrupted availability.') }}
            </p>
            <p class="mt-2 text-slate-600">
                {{ __('Parla.gr may modify, suspend, or discontinue parts of the Service at any time, with or without notice.') }}
            </p>
        </div>

        {{-- Disclaimer --}}
        <div>
            <h2 class="text-xl font-semibold text-slate-900">{{ __('8. Disclaimer') }}</h2>
            <p class="mt-2 text-slate-600">
                {{ __('The Service is provided on an “as is” and “as available” basis. Parla.gr makes no warranties regarding the accuracy, reliability, or suitability of conversations or user interactions.') }}
            </p>
        </div>

        {{-- Limitation of liability --}}
        <div>
            <h2 class="text-xl font-semibold text-slate-900">{{ __('9. Limitation of liability') }}</h2>
            <p class="mt-2 text-slate-600">
                {{ __('To the maximum extent permitted by law, Parla.gr shall not be liable for any indirect, incidental, or consequential damages arising from your use of the Service.') }}
            </p>
        </div>

        {{-- Privacy --}}
        <div>
            <h2 class="text-xl font-semibold text-slate-900">{{ __('10. Privacy') }}</h2>
            <p class="mt-2 text-slate-600">
                {!! App\Support\Languages::tags(__('Your privacy is important to us. Please review our <1>Privacy Policy</1> and <2>Cookies Policy</2> to understand how we handle personal data.'), ['<a href="'.e(route('legal.privacy')).'" class="text-[#6341CA] font-medium hover:underline">', '<a href="'.e(route('legal.cookies')).'" class="text-[#6341CA] font-medium hover:underline">']) !!}
            </p>
        </div>

        {{-- Governing law --}}
        <div>
            <h2 class="text-xl font-semibold text-slate-900">{{ __('11. Governing law') }}</h2>
            <p class="mt-2 text-slate-600">
                {{ __('These Terms are governed by and interpreted in accordance with applicable laws, without regard to conflict of law principles.') }}
            </p>
        </div>

        {{-- Changes --}}
        <div>
            <h2 class="text-xl font-semibold text-slate-900">{{ __('12. Changes to these Terms') }}</h2>
            <p class="mt-2 text-slate-600">
                {{ __('We may update these Terms from time to time. Any changes will be published on this page and will take effect upon publication.') }}
            </p>
        </div>

        {{-- Contact --}}
        <div class="rounded-2xl border border-slate-100 bg-slate-50 p-6">
            <h2 class="text-lg font-semibold text-slate-900">{{ __('Contact') }}</h2>
            <p class="mt-2 text-slate-600 text-sm">
                {!! App\Support\Languages::tags(__('If you have any questions about these Terms of Use, please contact us via the <1>Contact Us</1> page.'), ['<a href="'.e(route('support.contact')).'" class="text-[#6341CA] font-medium hover:underline">']) !!}
            </p>
        </div>

    </div>
</section>
@endsection
