<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Member extends Authenticatable
{
    protected $table = 'members';

    protected $connection = 'site';

    public $timestamps = false;

    protected $guarded = [];

    protected $hidden = [
        'password',
        'google_token',
        'photo_password',
    ];

    /**
     * The value of photo_password that means "blur my photo".
     *
     * photo_password is a leftover column from the old site that nothing
     * else reads; the app's photo blur setting reuses it: 'blur' when on,
     * '' when off (the default for new members).
     */
    public const PHOTO_BLUR = 'blur';

    /**
     * Whether the member asked for their photo to be shown blurred to other
     * members (the app draws it blurred; the photo itself is unchanged).
     */
    public function photoBlurred(): bool
    {
        return strtolower(trim((string) $this->photo_password)) === self::PHOTO_BLUR;
    }
}
