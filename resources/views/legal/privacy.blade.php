@extends('layouts.common')

@section('title', __('Privacy Policy — Parla.gr'))
@section('meta_description', __('Learn how Parla.gr protects your privacy and processes personal data in an anonymous, privacy-first voice chat service.'))

@section('content')
<section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-14">
    <div class="max-w-3xl">
        <h1 class="text-3xl sm:text-4xl font-semibold text-slate-900">
            {{ __('Privacy Policy') }}
        </h1>

        <p class="mt-4 text-slate-600">
            {{ __('This Privacy Policy explains how Parla.gr (“Parla”, “we”, “our”) collects, uses, and protects personal data when you use our website and services.') }}
        </p>
    </div>

    <div class="mt-10 space-y-10 max-w-3xl">

        {{-- Core principle --}}
        <div class="rounded-2xl border border-slate-100 bg-slate-50 p-6">
            <h2 class="text-lg font-semibold text-slate-900">
                {{ __('Privacy-first by design') }}
            </h2>
            <p class="mt-2 text-slate-600 text-sm">
                {{ __('Parla.gr is built around anonymity. Our goal is to enable meaningful voice conversations without requiring users to reveal their real-world identity. We collect only the minimum data necessary to operate and improve the service.') }}
            </p>
        </div>

        {{-- Data controller --}}
        <div>
            <h2 class="text-xl font-semibold text-slate-900">{{ __('1. Data Controller') }}</h2>
            <p class="mt-2 text-slate-600">
                {!! App\Support\Languages::tags(__('The data controller responsible for processing your personal data is Parla.gr. For any privacy-related questions, you may contact us through the <1>Contact Us</1> page.'), ['<a href="'.e(route('support.contact')).'" class="text-[#6341CA] font-medium hover:underline">']) !!}
            </p>
        </div>

        {{-- Data we collect --}}
        <div>
            <h2 class="text-xl font-semibold text-slate-900">{{ __('2. Data we collect') }}</h2>

            <div class="mt-4 space-y-5">

                <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                    <h3 class="font-semibold text-slate-900">{{ __('Account and matching data') }}</h3>
                    <p class="mt-1 text-slate-600 text-sm">
                        {{ __('When using Parla, you may voluntarily provide limited information such as a nickname, age range, gender, preferred language, location (country or region), and conversation topics.') }}
                    </p>
                    <p class="mt-2 text-slate-600 text-sm">
                        {{ __('This data is used solely for anonymous matching purposes and is not publicly visible.') }}
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                    <h3 class="font-semibold text-slate-900">{{ __('Voice communication data') }}</h3>
                    <p class="mt-1 text-slate-600 text-sm">
                        {{ __('We do not monitor conversations. Voice conversations are not recorded or stored, and we do not keep conversation histories or audio recordings.') }}
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                    <h3 class="font-semibold text-slate-900">{{ __('Technical and usage data') }}</h3>
                    <p class="mt-1 text-slate-600 text-sm">
                        {{ __('We may collect limited technical information such as IP address, device type, browser, and operating system for security, abuse prevention, and system stability.') }}
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                    <h3 class="font-semibold text-slate-900">{{ __('Payment-related data') }}</h3>
                    <p class="mt-1 text-slate-600 text-sm">
                        {!! App\Support\Languages::tags(__('If you choose to purchase a Premium subscription, all payments are processed exclusively by our payment provider <1>2Checkout</1>.'), ['<strong>']) !!}
                    </p>
                    <p class="mt-2 text-slate-600 text-sm">
                        {{ __('Parla.gr does not store or process your credit card details. 2Checkout is responsible for payment processing, invoicing, and compliance.') }}
                    </p>
                </div>

            </div>
        </div>

        {{-- How we use data --}}
        <div>
            <h2 class="text-xl font-semibold text-slate-900">{{ __('3. How we use your data') }}</h2>
            <ul class="mt-3 space-y-2 text-slate-600 list-disc list-inside">
                <li>{{ __('To provide and operate the Parla service.') }}</li>
                <li>{{ __('To match users anonymously based on shared interests and preferences.') }}</li>
                <li>{{ __('To maintain platform security and prevent abuse.') }}</li>
                <li>{{ __('To improve performance, reliability, and user experience.') }}</li>
                <li>{{ __('To comply with legal obligations.') }}</li>
            </ul>
        </div>

        {{-- Analytics --}}
        <div>
            <h2 class="text-xl font-semibold text-slate-900">{{ __('4. Analytics') }}</h2>
            <p class="mt-2 text-slate-600">
                {!! App\Support\Languages::tags(__('Parla.gr may use <1>Google Analytics</1> in the future to understand how visitors use the website and to improve the service.'), ['<strong>']) !!}
            </p>
            <p class="mt-2 text-slate-600">
                {{ __('Analytics data is collected in aggregated and anonymized form and is not used to identify individual users.') }}
            </p>
        </div>

        {{-- Data sharing --}}
        <div>
            <h2 class="text-xl font-semibold text-slate-900">{{ __('5. Data sharing') }}</h2>
            <p class="mt-2 text-slate-600">
                {{ __('We do not sell, rent, or trade your personal data.') }}
            </p>
            <p class="mt-2 text-slate-600">
                {{ __('Your data may only be shared with:') }}
            </p>
            <ul class="mt-3 space-y-2 text-slate-600 list-disc list-inside">
                <li>{!! App\Support\Languages::tags(__('<1>2Checkout</1>, solely for payment processing and invoicing.'), ['<strong>']) !!}</li>
                <li>{{ __('Service providers strictly necessary for operating the platform (e.g. hosting).') }}</li>
                <li>{{ __('Authorities, if required by applicable law.') }}</li>
            </ul>
        </div>

        {{-- Retention --}}
        <div>
            <h2 class="text-xl font-semibold text-slate-900">{{ __('6. Data retention') }}</h2>
            <p class="mt-2 text-slate-600">
                {{ __('We retain personal data only for as long as necessary to fulfill the purposes described in this Privacy Policy, unless a longer retention period is required by law.') }}
            </p>
        </div>

        {{-- User rights --}}
        <div>
            <h2 class="text-xl font-semibold text-slate-900">{{ __('7. Your rights') }}</h2>
            <p class="mt-2 text-slate-600">
                {{ __('Depending on your location, you may have the following rights regarding your personal data:') }}
            </p>
            <ul class="mt-3 space-y-2 text-slate-600 list-disc list-inside">
                <li>{{ __('The right to access your data.') }}</li>
                <li>{{ __('The right to correct inaccurate data.') }}</li>
                <li>{{ __('The right to request deletion of your data.') }}</li>
                <li>{{ __('The right to restrict or object to certain processing.') }}</li>
                <li>{{ __('The right to data portability, where applicable.') }}</li>
            </ul>
        </div>

        {{-- Security --}}
        <div>
            <h2 class="text-xl font-semibold text-slate-900">{{ __('8. Data security') }}</h2>
            <p class="mt-2 text-slate-600">
                {{ __('We implement appropriate technical and organizational measures to protect personal data against unauthorized access, loss, misuse, or disclosure.') }}
            </p>
        </div>

        {{-- Age --}}
        <div>
            <h2 class="text-xl font-semibold text-slate-900">{{ __('9. Age restriction') }}</h2>
            <p class="mt-2 text-slate-600">
                {!! App\Support\Languages::tags(__('Parla.gr is intended for users aged <1>18 years and older</1>. We do not knowingly collect personal data from minors.'), ['<strong>']) !!}
            </p>
        </div>

        {{-- Changes --}}
        <div>
            <h2 class="text-xl font-semibold text-slate-900">{{ __('10. Changes to this Privacy Policy') }}</h2>
            <p class="mt-2 text-slate-600">
                {{ __('We may update this Privacy Policy from time to time to reflect changes in our practices, technology, or legal requirements. Updates will be published on this page.') }}
            </p>
        </div>

        {{-- Contact --}}
        <div class="rounded-2xl border border-slate-100 bg-slate-50 p-6">
            <h2 class="text-lg font-semibold text-slate-900">{{ __('Contact') }}</h2>
            <p class="mt-2 text-slate-600 text-sm">
                {!! App\Support\Languages::tags(__('If you have any questions or requests regarding this Privacy Policy or your personal data, please contact us via the <1>Contact Us</1> page.'), ['<a href="'.e(route('support.contact')).'" class="text-[#6341CA] font-medium hover:underline">']) !!}
            </p>
        </div>

    </div>
</section>
@endsection

