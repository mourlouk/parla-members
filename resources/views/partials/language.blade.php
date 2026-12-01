{{-- Greek / English --}}
<nav class="flex items-center rounded-full border border-gray-300 text-xs font-semibold" aria-label="{{ __('Language') }}">
    @foreach(App\Support\Languages::NAMES as $code => $name)
        @if($code === app()->getLocale())
            <span class="rounded-full bg-gray-900 px-2.5 py-1 text-white" aria-current="true" title="{{ $name }}">{{ $code === 'el' ? 'ΕΛ' : 'EN' }}</span>
        @else
            <a class="rounded-full px-2.5 py-1 text-gray-700 hover:text-gray-900" href="{{ App\Support\Languages::url($code) }}" lang="{{ $code }}" hreflang="{{ $code }}" title="{{ $name }}" rel="nofollow">{{ $code === 'el' ? 'ΕΛ' : 'EN' }}</a>
        @endif
    @endforeach
</nav>
