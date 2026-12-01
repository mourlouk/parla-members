<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Contracts\Translation\HasLocalePreference;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements HasLocalePreference
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function subscriptions(): HasMany
    {
        return $this->hasMany(\App\Models\Subscription::class);
    }

    public function billingProfile(): HasOne
    {
        return $this->hasOne(\App\Models\BillingProfile::class);
    }

    public function isPremium(): bool
    {
        return (bool) $this->currentSubscription();
    }

    /** The current subscription that lasts longest, if any. */
    public function currentSubscription(): ?Subscription
    {
        return $this->subscriptions()->current()->orderByDesc('ends_at')->first();
    }

    public function profile(): HasOne
    {
        return $this->hasOne(\App\Models\MemberProfile::class);
    }

    /**
	 * Cookie Consent
	 */	
	public function cookieConsent()
	{
		return $this->hasOne(UserCookieConsent::class);
	}


    /** Emails come in the language last used on the site. */
    public function preferredLocale(): ?string
    {
        return $this->locale;
    }
}
