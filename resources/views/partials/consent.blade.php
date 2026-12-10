{{-- Cookie choice. Same file in parla-members and parla-communities. --}}
<div id="cookie-consent" class="consent hidden" role="dialog" aria-label="{{ __('Cookie settings') }}">
    <p>{!! App\Support\Languages::tags(__('<1>Privacy & Cookies</1><br> Parla.gr uses essential cookies to ensure proper functionality. With your consent, we may also use analytics cookies (Google Analytics) to improve the service. We do not use cookies for advertising or data resale. <2> Learn more </2>'), ['<strong>', '<a href="'.e(route('legal.cookies')).'">']) !!}</p>
    <div class="choices">
        <label class="choice">
            <input type="checkbox" checked disabled>
            <span><strong>{{ __('Essential cookies') }}</strong><small>{{ __('Required for core functionality and security.') }}</small></span>
        </label>
        <label class="choice">
            <input id="consent-analytics" type="checkbox">
            <span><strong>{{ __('Analytics cookies') }}</strong><small>{{ __('Help us understand usage and improve Parla (Google Analytics).') }}</small></span>
        </label>
    </div>
    <div class="buttons">
        <button id="consent-save" type="button" class="button">{{ __('Save preferences') }}</button>
        <button id="consent-accept-all" type="button" class="button quiet">{{ __('Accept all') }}</button>
    </div>
</div>

{{-- Consent + Analytics loader (no npm). Server-side sync supported for logged-in users. --}}
<script>
(function () {
    const CONSENT_KEY = 'parla_cookie_consent_v1';

    const banner = document.getElementById('cookie-consent');
    const analyticsToggle = document.getElementById('consent-analytics');
    const saveBtn = document.getElementById('consent-save');
    const acceptAllBtn = document.getElementById('consent-accept-all');

    // ✅ Put your real GA4 measurement id here when enabled (e.g. "G-XXXXXXXXXX")
    const GA_MEASUREMENT_ID = 'G-XXXXXXXXXX';

    function safeJsonParse(value) {
        try { return JSON.parse(value); } catch (e) { return null; }
    }

    function getStoredConsent() {
        return safeJsonParse(localStorage.getItem(CONSENT_KEY));
    }

    function setStoredConsent(consent) {
        localStorage.setItem(CONSENT_KEY, JSON.stringify(consent));
    }

    async function syncConsentServer(consent) {
        // Optional server-side persistence: only meaningful if user is logged-in
        // Endpoint should exist on your server; failing silently is fine for guests.
        try {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

            await fetch('/cookie-consent', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    ...(csrf ? {'X-CSRF-TOKEN': csrf} : {})
                },
                body: JSON.stringify({
                    analytics: !!consent.analytics
                })
            });
        } catch (e) {
            // ignore (guests, network errors, endpoint not present yet)
        }
    }

    // ---- Google Consent Mode v2 hooks (analytics only; ads denied by default) ----
    function gtag() { window.dataLayer.push(arguments); }

    function initConsentModeDefaults() {
        window.dataLayer = window.dataLayer || [];

        // Default: deny analytics until user opts-in.
        // ads_storage stays denied (Parla doesn't do ads tracking here).
        gtag('consent', 'default', {
            ad_storage: 'denied',
            ad_user_data: 'denied',
            ad_personalization: 'denied',
            analytics_storage: 'denied',
            functionality_storage: 'granted',
            security_storage: 'granted',
            personalization_storage: 'denied'
        });
    }

    function loadAnalytics() {
        if (window._parlaAnalyticsLoaded) return;
        if (!GA_MEASUREMENT_ID || GA_MEASUREMENT_ID === 'G-XXXXXXXXXX') {
            // GA not configured yet; keep consent stored, but don't load anything.
            return;
        }

        window._parlaAnalyticsLoaded = true;

        // Grant analytics storage now that user consented
        gtag('consent', 'update', { analytics_storage: 'granted' });

        const s = document.createElement('script');
        s.async = true;
        s.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(GA_MEASUREMENT_ID);
        document.head.appendChild(s);

        gtag('js', new Date());
        gtag('config', GA_MEASUREMENT_ID, { anonymize_ip: true });
    }

    function applyConsent(consent) {
        // Apply (or revoke) analytics consent
        if (consent.analytics) {
            loadAnalytics();
        } else {
            // If user declines analytics, keep it denied.
            gtag('consent', 'update', { analytics_storage: 'denied' });
        }
    }

    function openPreferences() {
        // Initialize toggle state based on stored consent
        const existing = getStoredConsent();
        analyticsToggle.checked = !!(existing && existing.analytics);
        banner.classList.remove('hidden');
    }

    function closePreferences() {
        banner.classList.add('hidden');
    }

    function saveConsent(consent) {
        setStoredConsent(consent);
        applyConsent(consent);
        syncConsentServer(consent);
        closePreferences();
    }

    // Expose helper so footer button can open the modal
    window.ParlaConsent = {
        openPreferences,
        getConsent: () => getStoredConsent()
    };

    // Init consent defaults before anything else
    initConsentModeDefaults();

    // First run
    const existing = getStoredConsent();
    if (!existing) {
        // No decision yet: show banner
        analyticsToggle.checked = false;
        banner.classList.remove('hidden');
    } else {
        // Apply stored decision
        analyticsToggle.checked = !!existing.analytics;
        applyConsent(existing);
    }

    // Handlers
    saveBtn?.addEventListener('click', () => {
        saveConsent({
            essential: true,
            analytics: !!analyticsToggle.checked
        });
    });

    acceptAllBtn?.addEventListener('click', () => {
        analyticsToggle.checked = true;
        saveConsent({
            essential: true,
            analytics: true
        });
    });

})();
</script>
