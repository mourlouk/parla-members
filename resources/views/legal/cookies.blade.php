@extends('layouts.common')

@section('title', __('Cookies Policy — Parla.gr'))
@section('meta_description', __('Learn how Parla.gr uses cookies to ensure proper functionality, improve the service, and respect your privacy.'))

@section('content')
<section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-14">
    <div class="max-w-3xl">
        <h1 class="text-3xl sm:text-4xl font-semibold text-slate-900">
            {{ __('Cookies Policy') }}
        </h1>

        <p class="mt-4 text-slate-600">
            {{ __('This Cookies Policy explains what cookies are, how Parla.gr uses them, and how you can control their use when visiting our website and services.') }}
        </p>
    </div>

    <div class="mt-10 space-y-8 max-w-3xl">

        {{-- What are cookies --}}
        <div>
            <h2 class="text-xl font-semibold text-slate-900">{{ __('1. What are cookies?') }}</h2>
            <p class="mt-2 text-slate-600">
                {{ __('Cookies are small text files stored on your device (computer, tablet, or mobile phone) when you visit a website. They are widely used to make websites work efficiently, improve user experience, and provide information to website owners.') }}
            </p>
        </div>

        {{-- How we use cookies --}}
        <div>
            <h2 class="text-xl font-semibold text-slate-900">{{ __('2. How Parla.gr uses cookies') }}</h2>
            <p class="mt-2 text-slate-600">
                {!! App\Support\Languages::tags(__('Parla.gr uses cookies only when necessary to operate the service properly, improve performance, and understand how visitors interact with the website. We do <1>not</1> use cookies for advertising networks or data resale.'), ['<strong>']) !!}
            </p>
        </div>

        {{-- Cookie categories --}}
        <div>
            <h2 class="text-xl font-semibold text-slate-900">{{ __('3. Types of cookies we use') }}</h2>

            <div class="mt-4 space-y-5">

                <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                    <h3 class="font-semibold text-slate-900">{{ __('Essential cookies') }}</h3>
                    <p class="mt-1 text-slate-600 text-sm">
                        {{ __('These cookies are strictly necessary for the website to function correctly. They enable core features such as page navigation, security, and access to protected areas of the service. Without these cookies, Parla.gr cannot operate properly.') }}
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                    <h3 class="font-semibold text-slate-900">{{ __('Analytics cookies') }}</h3>
                    <p class="mt-1 text-slate-600 text-sm">
                        {{ __('Analytics cookies help us understand how visitors use Parla.gr, such as which pages are visited and how long users stay on the site. This information is aggregated and anonymized and is used solely to improve the performance and usability of the service.') }}
                    </p>
                    <p class="mt-2 text-slate-600 text-sm">
                        {!! App\Support\Languages::tags(__('At some point, Parla.gr may use <1>Google Analytics</1> for this purpose. Google Analytics may set its own cookies in accordance with Google’s privacy policies.'), ['<strong>']) !!}
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                    <h3 class="font-semibold text-slate-900">{{ __('Payment-related cookies') }}</h3>
                    <p class="mt-1 text-slate-600 text-sm">
                        {!! App\Support\Languages::tags(__('If you choose to upgrade to a paid plan, payment processing is handled entirely by our trusted payment provider <1>2Checkout</1>. Any cookies set during the payment process are managed directly by 2Checkout and are required to securely complete transactions and issue invoices.'), ['<strong>']) !!}
                    </p>
                    <p class="mt-2 text-slate-600 text-sm">
                        {{ __('Parla.gr does not store or process your payment card details.') }}
                    </p>
                </div>

            </div>
        </div>

        {{-- What we do NOT use --}}
        <div>
            <h2 class="text-xl font-semibold text-slate-900">{{ __('4. What we do not use cookies for') }}</h2>
            <ul class="mt-3 space-y-2 text-slate-600 list-disc list-inside">
                <li>{{ __('We do not use cookies for third-party advertising networks.') }}</li>
                <li>{{ __('We do not sell or share cookie data with external marketing companies.') }}</li>
                <li>{{ __('We do not track users across unrelated websites or services.') }}</li>
            </ul>
        </div>

        {{-- Cookie control --}}
        <div>
            <h2 class="text-xl font-semibold text-slate-900">{{ __('5. Managing cookies') }}</h2>
            <p class="mt-2 text-slate-600">
                {{ __('You can control or delete cookies through your browser settings at any time. Please note that disabling certain cookies may affect the functionality and performance of Parla.gr.') }}
            </p>
        </div>

        {{-- Changes --}}
        <div>
            <h2 class="text-xl font-semibold text-slate-900">{{ __('6. Changes to this Cookies Policy') }}</h2>
            <p class="mt-2 text-slate-600">
                {{ __('We may update this Cookies Policy from time to time to reflect changes in technology, legal requirements, or how we operate the service. Any updates will be published on this page.') }}
            </p>
        </div>

        {{-- Contact --}}
        <div class="rounded-2xl border border-slate-100 bg-slate-50 p-6">
            <h2 class="text-lg font-semibold text-slate-900">{{ __('Contact') }}</h2>
            <p class="mt-2 text-slate-600 text-sm">
                {!! App\Support\Languages::tags(__('If you have any questions about this Cookies Policy or how Parla.gr uses cookies, please contact us via the <1>Contact Us</1> page.'), ['<a href="'.e(route('support.contact')).'" class="text-[#6341CA] font-medium hover:underline">']) !!}
            </p>
        </div>

    </div>
</section>
@endsection
