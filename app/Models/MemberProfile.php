<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MemberProfile extends Model
{
    /** As the app offers them */
    public const GENDERS = ['male' => 'Male', 'female' => 'Female'];

    public const LANGUAGES = ['el' => 'Greek', 'en' => 'English', 'fr' => 'French', 'de' => 'German', 'es' => 'Spanish', 'it' => 'Italian', 'nl' => 'Dutch', 'ar' => 'Arabic', 'sq' => 'Albanian', 'ru' => 'Russian', 'tr' => 'Turkish'];

    private const CODE_ALPHABET = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';

    protected $fillable = ['birth_year', 'gender', 'language', 'country'];

    protected $casts = [
        'birth_year' => 'integer',
        'link_code_expires_at' => 'datetime',
        'communities_told_premium' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(fn (MemberProfile $profile) => $profile->member_ref ??= (string) Str::uuid());
    }

    /**
     * Parla is for adults only. With just a year, count the youngest possible age.
     * Where they live is only the country, never a town.
     */
    public static function rules(): array
    {
        $year = (int) now()->year;

        return [
            'birth_year' => ['required', 'integer', 'between:'.($year - 110).','.($year - 19)],
            'gender' => ['required', Rule::in(array_keys(self::GENDERS))],
            'language' => ['required', Rule::in(array_keys(self::LANGUAGES))],
            'country' => ['nullable', 'string', 'size:2', 'alpha'],
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getAgeAttribute(): ?int
    {
        return $this->birth_year ? (int) now()->year - $this->birth_year - 1 : null;
    }

    public function isComplete(): bool
    {
        return $this->birth_year && $this->gender && $this->language && $this->age >= 18;
    }

    /** A new code replaces any earlier one. Only its hash is kept. */
    public function newLinkCode(): string
    {
        $code = '';
        for ($i = 0; $i < 8; $i++) {
            $code .= self::CODE_ALPHABET[random_int(0, strlen(self::CODE_ALPHABET) - 1)];
        }

        $this->forceFill([
            'link_code_hash' => self::hashCode($code),
            'link_code_expires_at' => now()->addMinutes(config('members.app_code_minutes')),
        ])->save();

        return $code;
    }

    public static function hashCode(string $code): string
    {
        return hash('sha256', strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $code)));
    }
}
