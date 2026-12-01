<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MemberProfile;
use App\Models\User;
use App\Support\MemberPass;
use Illuminate\Http\Request;

/** What the Parla app calls. */
class AppController extends Controller
{
    private const TOKEN_NAME = 'parla-app';

    /** Exchange the one-time code from the website for a lasting sign-in. */
    public function activate(Request $request)
    {
        $data = $request->validate(['code' => ['required', 'string', 'max:20']]);

        $profile = MemberProfile::where('link_code_hash', MemberProfile::hashCode($data['code']))
            ->where('link_code_expires_at', '>', now())
            ->first();

        // Claim the code so it works exactly once
        $claimed = $profile && MemberProfile::whereKey($profile->id)->where('link_code_hash', $profile->link_code_hash)
            ->update(['link_code_hash' => null, 'link_code_expires_at' => null]);

        if (!$claimed) {
            return response()->json(['error' => __('That code is wrong or has expired.')], 422);
        }

        // One phone at a time
        $profile->user->tokens()->where('name', self::TOKEN_NAME)->delete();
        $token = $profile->user->createToken(self::TOKEN_NAME)->plainTextToken;

        return response()->json(['token' => $token, 'member' => $this->describe($profile->user)]);
    }

    public function me(Request $request)
    {
        return response()->json(['member' => $this->describe($request->user())]);
    }

    public function update(Request $request)
    {
        $data = $request->validate(MemberProfile::rules());
        $request->user()->profile()->updateOrCreate([], $data);

        return response()->json(['member' => $this->describe($request->user()->fresh())]);
    }

    public function pass(Request $request)
    {
        if ((string) config('members.pass_secret') === '') {
            return response()->json(['error' => __('Passes are not available.')], 503);
        }

        $user = $request->user();

        $profile = $user->profile;

        if (!$profile?->isComplete()) {
            return response()->json(['error' => __('Complete your profile first.')], 422);
        }

        return response()->json(['pass' => MemberPass::issue($profile), 'expires_at' => MemberPass::expiresAt()]);
    }

    public function signOut(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['ok' => true]);
    }

    private function describe(User $user): array
    {
        $profile = $user->profile;
        $subscription = $user->currentSubscription();

        return [
            'premium' => (bool) $subscription,
            'premium_until' => $subscription?->ends_at?->toIso8601String(),
            'profile_complete' => (bool) $profile?->isComplete(),
            'profile' => $profile?->only(['birth_year', 'gender', 'language', 'country', 'city']),
        ];
    }
}
