@extends('layouts.common')
@section('title', __('Contact — Parla.gr'))

@section('content')
<section class="relative overflow-hidden bg-gradient-to-b from-white to-emerald-300">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16">

        {{-- Header --}}
        <div class="max-w-3xl">
           
            <h1 class="mt-5 text-4xl font-bold tracking-tight text-slate-900 sm:text-5xl">
                {{ __('Contact') }}
            </h1>

            <p class="mt-4 text-base text-slate-600">
                {!! App\Support\Languages::tags(__('Send us a message using the form below, or email us directly at <1> support@parla.gr </1>.'), ['<a href="mailto:support@parla.gr"
                   class="font-semibold text-slate-900 underline decoration-slate-300 underline-offset-4 hover:decoration-slate-500">']) !!}
            </p>
        </div>

        {{-- Content grid --}}
        <div class="mt-12 grid gap-6 lg:grid-cols-2">

            {{-- Left: form card --}}
            <div class="rounded-3xl bg-white p-6 shadow-lg ring-1 ring-slate-200 sm:p-8">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900">{{ __('Send us a message') }}</h2>
                        <p class="mt-1 text-sm text-slate-600">
                            {{ __('We’ll reply as soon as we can.') }}
                        </p>
                    </div>

                    <span class="hidden rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600 sm:inline-flex">
                        {{ __('opens your email client') }}
                    </span>
                </div>

                <form id="contactMailtoForm" class="mt-6 space-y-5" novalidate>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="cf_name" class="block text-sm font-medium text-slate-700">{{ __('Name') }}</label>
                            <input id="cf_name" name="name" type="text" placeholder="{{ __('Your name') }}"
                                   class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200" />
                        </div>

                        <div>
                            <label for="cf_email" class="block text-sm font-medium text-slate-700">{{ __('Email') }}</label>
                            <input id="cf_email" name="email" type="email" placeholder="{{ __('The address of your account') }}"
                                   class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200" />
                        </div>
                    </div>

                    <div>
                        <label for="cf_subject" class="block text-sm font-medium text-slate-700">{{ __('Subject') }}</label>
                        <input id="cf_subject" name="subject" type="text" placeholder="{{ __('e.g., A payment, signing in, reporting a problem') }}"
                               class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200" />
                    </div>

                    <div>
                        <label for="cf_message" class="block text-sm font-medium text-slate-700">{{ __('Message') }}</label>
                        <textarea id="cf_message" name="message" rows="6" placeholder="{{ __('Tell us a bit about what you need…') }}"
                                  class="mt-2 w-full resize-y rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200"></textarea>
                    </div>

                    {{-- Inline error --}}
                    <div id="cf_error" class="hidden rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {!! App\Support\Languages::tags(__('Please fill in at least <1>Subject</1> and <2>Message</2>.'), ['<strong>', '<strong>']) !!}
                    </div>

                    <div class="flex flex-col-reverse items-start justify-between gap-3 pt-2 sm:flex-row sm:items-center">
                        <p class="text-xs text-slate-500">
                            {{ __('Submitting opens your email client (we don’t store form data).') }}
                        </p>

                        <button type="submit"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white shadow-md transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-300">
                            <span>{{ __('Send message') }}</span>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4">
                                <path d="M3.105 2.289a.75.75 0 0 1 .805-.163l15 6a.75.75 0 0 1 0 1.394l-15 6A.75.75 0 0 1 2 14.83V11a.75.75 0 0 1 .75-.75H9.5a.75.75 0 0 0 0-1.5H2.75A.75.75 0 0 1 2 8V3.17a.75.75 0 0 1 1.105-.881Z"/>
                            </svg>
                        </button>
                    </div>

                    <div class="pt-1 text-xs text-slate-500">
                        {{ __('This form opens your email client.') }}
                    </div>
                </form>
            </div>

            {{-- Right: notes card --}}
            <div class="rounded-3xl bg-white p-6 shadow-lg ring-1 ring-slate-200 sm:p-8">
                <h2 class="text-lg font-semibold text-slate-900">{{ __('What to include') }}</h2>
                <p class="mt-1 text-sm text-slate-600">
                    {{ __('These details help us help you. Never send your password or card number.') }}
                </p>

                @php
                    $items = [
                        [__('Your account'), __('The email address you signed up with')],
                        [__('What happened'), __('What you did, what you expected and what you saw')],
                        [__('When'), __('The date and rough time')],
                        [__('Payments'), __('The order number from your 2Checkout receipt')],
                        [__('Your device'), __('Phone or computer, and the app or browser')],
                    ];
                @endphp

                <ul class="mt-6 space-y-4">
                    @foreach($items as [$title, $desc])
                        <li class="flex gap-3">
                            <span class="mt-0.5 inline-flex h-6 w-6 flex-none items-center justify-center rounded-full bg-emerald-100">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4 text-emerald-600">
                                    <path fill-rule="evenodd" d="M16.704 5.29a1 1 0 0 1 0 1.42l-7.5 7.5a1 1 0 0 1-1.42 0l-3-3a1 1 0 1 1 1.42-1.42l2.29 2.29 6.79-6.79a1 1 0 0 1 1.42 0Z" clip-rule="evenodd" />
                                </svg>
                            </span>
                            <div>
                                <div class="text-sm font-semibold text-slate-800">{{ $title }}</div>
                                <div class="text-sm text-slate-600">{{ $desc }}</div>
                            </div>
                        </li>
                    @endforeach
                </ul>

                <div class="mt-6 rounded-xl bg-slate-50 px-4 py-4 ring-1 ring-slate-200">
                    <div class="text-sm font-semibold text-slate-700">{{ __('Email') }}</div>
                    <a href="mailto:support@parla.gr"
                       class="mt-1 inline-flex items-center gap-2 text-sm font-semibold text-emerald-700 hover:text-emerald-800">
                        support@parla.gr
                    </a>
                </div>

                <p class="mt-4 text-xs text-slate-500">
                    {!! App\Support\Languages::tags(__('Note: if there’s no default email app configured on the device, <1>mailto:</1> may not open. In that case, simply send an email to the address above.'), ['<code class="rounded bg-slate-100 px-1 py-0.5">']) !!}
                </p>
            </div>
        </div>
    </div>
</section>

{{-- Mailto builder (no backend) --}}
<script>
(function () {
    const form = document.getElementById('contactMailtoForm');
    if (!form) return;

    const errorBox = document.getElementById('cf_error');

    function v(id) {
        const el = document.getElementById(id);
        return (el && el.value ? el.value.trim() : '');
    }

    function enc(s) {
        return encodeURIComponent(s).replace(/%0A/g, '%0D%0A');
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        const name = v('cf_name');
        const email = v('cf_email');
        const subject = v('cf_subject');
        const message = v('cf_message');

        if (!subject || !message) {
            errorBox?.classList.remove('hidden');
            return;
        }
        errorBox?.classList.add('hidden');

        const to = 'support@parla.gr';

        const bodyLines = [
            @js(__('Hello Parla.gr team,')),
            '',
            message,
            '',
            '---',
            @js(__('Sender details:')),
            @js(__('Name:')) + ` ${name || '-'}`,
            @js(__('Email:')) + ` ${email || '-'}`,
            @js(__('Page:')) + ` ${window.location.href}`,
            @js(__('Date:')) + ` ${new Date().toLocaleString(@js(app()->getLocale()))}`
        ];

        const mailto = `mailto:${encodeURIComponent(to)}?subject=${enc(subject)}&body=${enc(bodyLines.join('\n'))}`;
        window.location.href = mailto;
    });
})();
</script>
@endsection
