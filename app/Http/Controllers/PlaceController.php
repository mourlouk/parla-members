<?php

namespace App\Http\Controllers;

use App\Support\Donations;
use Illuminate\Http\Request;

/** A place in a community paid for by a donor: ask for it, see it, give it up. */
class PlaceController extends Controller
{
    private const PROBLEMS = [
        'already_asked' => 'You have already asked for a place.',
        'unused_seat' => 'You had a place and did not join the community, so you cannot ask again yet.',
        'not_found' => 'That community does not take gifts.',
        'not_for_you' => 'This community is limited to a different age group or gender.',
        'invitation' => 'This community is by invitation. Enter a valid invitation code.',
        'barred' => 'You cannot ask for a place in this community.',
    ];

    public function show(Request $request)
    {
        abort_unless(Donations::enabled(), 404);

        $user = $request->user();
        $profile = $user->profile;
        $answer = $profile ? Donations::send('status', $profile->member_ref) : ['seat' => null];

        return view('membership.place', [
            'profile' => $profile,
            'reachable' => $answer !== null,
            'seat' => $answer['seat'] ?? null,
            'subscription' => $user->currentSubscription(),
            'community' => (int) $request->query('community') ?: null,
        ]);
    }

    public function ask(Request $request)
    {
        abort_unless(Donations::enabled(), 404);

        $data = $request->validate(['community' => ['required', 'integer', 'min:1'], 'invite_code' => ['nullable', 'string', 'max:64']]);
        $user = $request->user();
        $profile = $user->profile;
        $back = redirect()->route('membership.place', ['community' => $data['community']])->withInput();

        if (!$profile?->isComplete()) {
            return $back->with('error', __('Complete your profile first.'));
        }
        if ($user->isPremium()) {
            return $back->with('error', __('You have Premium already. You can ask for a place when it ends.'));
        }

        $answer = Donations::send('ask', $profile->member_ref, [
            'community_id' => (int) $data['community'],
            'age' => $profile->age,
            'gender' => $profile->gender,
            'invite_code' => $data['invite_code'] ?? null,
        ]);

        return ($answer['ok'] ?? false) === true
            ? redirect()->route('membership.place')->with('status', __('You are in line.'))
            : $back->with('error', __(self::PROBLEMS[$answer['error'] ?? ''] ?? 'That is not possible at the moment. Please try again later.'));
    }

    public function leave(Request $request)
    {
        abort_unless(Donations::enabled(), 404);

        $profile = $request->user()->profile;
        $answer = $profile ? Donations::send('leave', $profile->member_ref) : null;

        return redirect()->route('membership.place')->with(...($answer ? ['status', __('Done.')] : ['error', __('That is not possible at the moment. Please try again later.')]));
    }
}
