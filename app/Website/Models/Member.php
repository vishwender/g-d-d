<?php

namespace App\Website\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Member extends Authenticatable
{
    protected function diet(): \Illuminate\Database\Eloquent\Casts\Attribute
    {
        $normalize = static fn ($value) => is_string($value) && strcasecmp(trim($value), 'Ved') === 0 ? 'Veg' : $value;

        return \Illuminate\Database\Eloquent\Casts\Attribute::make(
            get: $normalize,
            set: $normalize,
        );
    }

    protected $connection = 'site';

    use HasFactory, Notifiable;

    protected $table = 'members';

    protected $guarded = [];

    protected $hidden = ['password', 'google_token', 'photo_password', 'remember_token'];

    public $timestamps = false;

    protected $dates = [
        'birth_date_time',
    ];

    // Automatically include these attributes
    protected $appends = [
        'age',
        'profile_completion',
        'wallet_balance',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function photos()
    {
        return $this->hasMany(MemberPhotos::class, 'member_id');
    }

    public function wallet()
    {
        return $this->hasOne(MemberWallet::class, 'member_id')
            ->latestOfMany(); // Latest wallet record
    }

    public function membershipPlan()
    {
        return $this->belongsTo(MembershipPlan::class, 'plan_id');
    }

    /** Staff set these two values in `active`; such a member may not sign in. */
    public const BLOCKED_STATUSES = ['banned', 'deleted'];

    public function isBlocked(): bool
    {
        return in_array(strtolower(trim((string) $this->active)), self::BLOCKED_STATUSES, true);
    }

    public function blockedMessage(): string
    {
        return strtolower(trim((string) $this->active)) === 'banned'
            ? 'Your profile has been banned, so you cannot log in. If you think this is a mistake, our team can help.'
            : 'Your profile has been deleted, so you cannot log in. If you want to use it again, our team can help.';
    }

    /** What the login page needs to show the message with its contact link. */
    public function blockedResponse(): array
    {
        return [
            'success' => false,
            'status' => 'error',
            'blocked' => true,
            'message' => $this->blockedMessage(),
            'contact_url' => route('contact-us'),
        ];
    }

    /**
     * Many members share an email or mobile number with an older banned or deleted
     * account, so the account they can still use has to be found first.
     */
    public function scopeUsableFirst($query)
    {
        return $query
            ->orderByRaw("CASE WHEN LOWER(TRIM(COALESCE(active, ''))) IN (?, ?) THEN 1 ELSE 0 END", self::BLOCKED_STATUSES)
            ->orderBy('id');
    }

    public function isVerified(): bool
    {
        return strtolower(trim((string) $this->member_type)) === 'verified';
    }

    /** Holds a plan from the Premium Membership range that has not run out. */
    public function isPremium(): bool
    {
        return $this->hasRunningPlan()
            && str_contains(strtolower((string) $this->membershipPlan->membershipType?->plan_name), 'premium');
    }

    public function hasRunningPlan(): bool
    {
        $plan = $this->membershipPlan;
        $activated = strtotime((string) $this->plan_activation_date);
        if (! $plan || ! $activated || $activated <= 0) {
            return false;
        }

        return now()->startOfDay()->lte(\Carbon\Carbon::createFromTimestamp($activated)->addDays((int) $plan->duration_days));
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    public function getAgeAttribute()
    {
        if (empty($this->birth_date_time)) {
            return null;
        }

        return Carbon::parse($this->birth_date_time)->age;
    }

    public function getProfileCompletionAttribute()
    {
        return $this->profileCompletionPercentage();
    }

    public function profileCompletionSections(): array
    {
        return app(\App\Services\MemberProfileCompletion::class)->sections($this);
    }

    public function profileCompletionPercentage(): int
    {
        return app(\App\Services\MemberProfileCompletion::class)->percentage($this);
    }

    public function getWalletBalanceAttribute()
    {
        return optional($this->wallet)->wallet_balance ?? 0;
    }
}
