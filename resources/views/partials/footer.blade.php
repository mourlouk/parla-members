{{-- The footer of parla.gr. Same file in parla-members and parla-communities. --}}
@php
    $sites = config('parla.sites');
    $main = rtrim($sites['main'], '/').'/'.app()->getLocale();
@endphp
<footer class="foot">
    <div class="wrap">
        <div class="cols">
            <div class="about">
                <a class="brand" href="{{ $main }}"><img src="{{ asset('favicon.png') }}" alt="" width="38" height="38">Parla</a>
                <p><strong>{{ __('Parla is for company, not for emergencies.') }}</strong> {{ __('In Greece, if you or someone else is in danger call 112. For psychological support, day or night: 10306 (free). Suicide helpline, day or night: 1018.') }}</p>
                <p><a href="{{ $main }}/safety">{{ __('Staying safe') }}</a></p>
            </div>
            <div>
                <h2>{{ __('Around Parla') }}</h2>
                <ul>
                    <li><a href="{{ $main }}">Parla.gr</a></li>
                    <li><a href="{{ $sites['app'] }}">{{ __('The voice app') }}</a></li>
                    <li><a href="{{ $sites['members'] }}">{{ __('Your membership') }}</a></li>
                    <li><a href="{{ $sites['communities'] }}">{{ __('Community site') }}</a></li>
                    <li><a href="{{ $main }}/sponsor">{{ __('Sponsorship') }}</a></li>
                    <li><a href="{{ $sites['ads'] }}">{{ __('Advertising site') }}</a></li>
                </ul>
            </div>
            <div>
                <h2>{{ __('Help') }}</h2>
                <ul>
                    <li><a href="{{ route('support.guides') }}">{{ __('How to') }}</a></li>
                    <li><a href="{{ route('support.faq') }}">{{ __('Questions') }}</a></li>
                    <li><a href="{{ route('support.contact') }}">{{ __('Contact') }}</a></li>
                </ul>
            </div>
            <div>
                <h2>{{ __('The small print') }}</h2>
                <ul>
                    <li><a href="{{ route('legal.privacy') }}">{{ __('Privacy') }}</a></li>
                    <li><a href="{{ route('legal.cookies') }}">{{ __('Cookies') }}</a></li>
                    <li><a href="{{ route('legal.terms') }}">{{ __('Terms') }}</a></li>
                    <li><button type="button" onclick="window.ParlaConsent && window.ParlaConsent.openPreferences()">{{ __('Cookie settings') }}</button></li>
                </ul>
            </div>
        </div>
        <div class="last">
            <span>© {{ date('Y') }} Parla.gr. {{ __('Made for people who would rather talk.') }}</span>
            <span>{{ __('For adults, 18 and over') }}</span>
        </div>
    </div>
</footer>
