{{-- Greek / English, as on parla.gr --}}
<div class="languages" role="group" aria-label="{{ __('Language') }}">
    @foreach(App\Support\Languages::NAMES as $code => $name)
        <a href="{{ App\Support\Languages::url($code) }}" lang="{{ $code }}" hreflang="{{ $code }}" title="{{ $name }}" aria-label="{{ $name }}" rel="nofollow" @if($code === app()->getLocale()) aria-current="true" @endif>{{ $code === 'el' ? 'ΕΛ' : 'EN' }}</a>
    @endforeach
</div>
