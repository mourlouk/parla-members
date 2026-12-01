{{-- Member profile and app sign-in --}}
<div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-slate-900">{{ __('Your profile') }}</h2>
        <p class="mt-1 text-sm text-slate-600">{{ __('Used for matching and communities. Other members never see your name or email. Parla is for adults only.') }}</p>

        @if($errors->hasAny(['birth_year', 'gender', 'language', 'country', 'city']))
            <p class="mt-3 text-sm text-red-600">{{ $errors->first() }}</p>
        @endif

        <form method="POST" action="{{ route('membership.profile.update') }}" class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
            @csrf
            <label>{{ __('Year of birth') }}
                <input name="birth_year" type="number" required min="{{ now()->year - 110 }}" max="{{ now()->year - 19 }}"
                       value="{{ old('birth_year', $profile?->birth_year) }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
            </label>
            <label>{{ __('Gender') }}
                <select name="gender" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">{{ __('Choose') }}</option>
                    @foreach(\App\Models\MemberProfile::GENDERS as $value => $label)
                        <option value="{{ $value }}" @selected(old('gender', $profile?->gender) === $value)>{{ __($label) }}</option>
                    @endforeach
                </select>
            </label>
            <label>{{ __('Language') }}
                <select name="language" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
                    @foreach(\App\Models\MemberProfile::LANGUAGES as $value => $label)
                        <option value="{{ $value }}" @selected(old('language', $profile?->language ?? 'el') === $value)>{{ __($label) }}</option>
                    @endforeach
                </select>
            </label>
            <label>{{ __('Country (2 letters)') }}
                <input name="country" maxlength="2" value="{{ old('country', $profile?->country) }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
            </label>
            <label class="sm:col-span-2">{{ __('City') }}
                <input name="city" maxlength="80" value="{{ old('city', $profile?->city) }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
            </label>
            <button class="sm:col-span-2 rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white hover:bg-indigo-700">{{ __('Save profile') }}</button>
        </form>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-slate-900">{{ __('Connect the Parla app') }}</h2>
        <p class="mt-1 text-sm text-slate-600">{{ __('Get a code and type it in the app. It works once, for :app_code_minutes minutes. Connecting a new phone signs the old one out.', ['app_code_minutes' => config('members.app_code_minutes')]) }}</p>

        @if(session('link_code'))
            <p class="mt-4 rounded-lg bg-slate-100 px-4 py-3 text-center font-mono text-2xl tracking-widest">{{ session('link_code') }}</p>
        @endif

        <form method="POST" action="{{ route('membership.app_code') }}" class="mt-4">
            @csrf
            <button class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-800 hover:bg-slate-50">{{ __('Show a new code') }}</button>
        </form>
    </div>
</div>
