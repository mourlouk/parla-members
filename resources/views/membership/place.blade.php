@extends('layouts.common')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 py-10">
    <h1 class="text-2xl font-semibold text-gray-900">{{ __('A place paid by a donor') }}</h1>
    <p class="mt-2 text-sm text-gray-600">
        {{ __('If you would like to join a community and cannot spare the membership, a donor may already have paid for your place. Places go to whoever asked first. You are not asked why, and the donor never learns who you are.') }}
    </p>

    @if(session('status'))<div class="mt-4 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">{{ session('status') }}</div>@endif
    @if(session('error'))<div class="mt-4 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">{{ session('error') }}</div>@endif
    @if($errors->any())<div class="mt-4 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">{{ $errors->first() }}</div>@endif

    <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm text-sm text-slate-700">
        @if(!$reachable)
            <p>{{ __('We cannot look this up at the moment. Please try again in a few minutes.') }}</p>
        @elseif($seat)
            <h2 class="text-lg font-semibold text-slate-900">{{ $seat['community'] }}</h2>
            @if($seat['status'] === 'waiting')
                <p class="mt-2">{!! App\Support\Languages::tags(__('You are in line, number <1>:position</1>. We email you when your place comes.', ['position' => e($seat['position'])]), ['<strong>']) !!}</p>
            @else
                <p class="mt-2">{!! App\Support\Languages::tags(__('You have a place. It is paid until <1>:format</1>.', ['format' => e($seat['until'] ? \Illuminate\Support\Carbon::createFromTimestamp($seat['until'])->format('Y-m-d') : '-')]), ['<strong>']) !!}</p>
                <p class="mt-2">{{ $seat['stopping'] ? __('You have given it up: it ends then.') : __('It goes on month by month while gifts last and you are in the community. Join it in the app if you have not yet.') }}</p>
            @endif
            @unless($seat['stopping'])
                <form method="POST" action="{{ route('membership.place.leave') }}" class="mt-4">
                    @csrf
                    <button class="rounded-lg border border-slate-300 px-4 py-2 font-semibold text-slate-800 hover:bg-slate-50">{{ $seat['status'] === 'waiting' ? __('Leave the line') : __('Give up my place') }}</button>
                </form>
            @endunless
        @elseif($subscription)
            <p>{!! App\Support\Languages::tags(__('You have Premium until <1>:format</1>. You can ask for a place when it ends.', ['format' => e($subscription->ends_at->format('Y-m-d'))]), ['<strong>']) !!}</p>
        @elseif(!$profile?->isComplete())
            <p>{{ __('First complete your profile, so that we know you are an adult and which communities suit you.') }}</p>
            <a href="{{ route('membership.profile') }}" class="mt-4 inline-block rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white hover:bg-indigo-700">{{ __('Complete my profile') }}</a>
        @elseif($community)
            <p>{{ __('You will be put in line for a place in the community you chose.') }}</p>
            <form method="POST" action="{{ route('membership.place.ask') }}" class="mt-4 space-y-4">
                @csrf
                <input type="hidden" name="community" value="{{ $community }}">
                <label class="block">{{ __('Invitation code, only if the community is by invitation') }}
                    <input name="invite_code" maxlength="64" value="{{ old('invite_code') }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
                </label>
                <button class="rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white hover:bg-indigo-700">{{ __('Ask for a place') }}</button>
            </form>
        @else
            <p>{{ __('Choose the community you would like to join on the donations site.') }}</p>
            <a href="{{ rtrim(config('members.donations_url'), '/') }}/receive" class="mt-4 inline-block rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white hover:bg-indigo-700">{{ __('See the communities') }}</a>
        @endif
    </div>
    <p class="mt-4 text-sm"><a class="text-indigo-700 underline" href="{{ route('membership.profile') }}">{{ __('Back to my membership') }}</a></p>
</div>
@endsection
