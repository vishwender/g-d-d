<?php

namespace App\Website\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * What the bell in the member top bar shows, read from activity the site already records.
 * Names and photos only: contact details must never be added here.
 */
class MemberNotifications
{
    private const PENDING_LIMIT = 5;

    private const ACCEPTED_LIMIT = 3;

    private const VIEWS_LIMIT = 5;

    /** Only activity this recent counts as new the first time the bell is used on a device. */
    private const RECENT_DAYS = 7;

    /** Groups for the panel, in order. A group with nothing in it is left out. */
    public static function for(int $memberId): array
    {
        // profile_viewed is a large table, so this one is kept for two minutes.
        $views = Cache::remember(
            'member-bell-views:'.config('site.key').':'.$memberId,
            120,
            fn () => self::views($memberId)
        );

        return array_values(array_filter([
            [
                'title' => 'Interests',
                'items' => [...self::accepted($memberId), ...self::pending($memberId)],
                'all' => route('interest-box'),
                'allText' => 'Interest Box',
            ],
            [
                'title' => 'Profile views',
                'items' => $views,
                'all' => route('stats-profiles', ['profile' => 'profile_viewed']),
                'allText' => 'View all',
            ],
        ], fn (array $group) => $group['items'] !== []));
    }

    private static function pending(int $memberId): array
    {
        return self::interests('sent_interests.member_id')
            ->where('sent_interests.profile_id', $memberId)
            ->where('sent_interests.status', '0')
            ->limit(self::PENDING_LIMIT)->get()
            ->map(fn ($row) => self::item($row, 'interest-', 'sent you an interest', route('interest-box')))->all();
    }

    private static function accepted(int $memberId): array
    {
        return self::interests('sent_interests.profile_id')
            ->where('sent_interests.member_id', $memberId)
            ->where('sent_interests.status', '1')
            ->whereRaw('sent_interests.created_at >= NOW() - INTERVAL 90 DAY')
            ->limit(self::ACCEPTED_LIMIT)->get()
            // Only the sending date is stored, so no time is shown for an accepted interest.
            ->map(fn ($row) => ['time' => null] + self::item($row, 'accepted-', 'accepted your interest'))->all();
    }

    private static function views(int $memberId): array
    {
        return self::visible(DB::connection('site')->table('profile_viewed')
            ->join('members', 'members.id', '=', 'profile_viewed.member_id'))
            ->where('profile_viewed.viewed_profile_id', $memberId)
            ->where('members.id', '!=', $memberId)
            ->whereRaw('profile_viewed.created_at >= NOW() - INTERVAL 30 DAY')
            ->groupBy('members.id', 'members.profile_id', 'members.full_name', 'members.gender', 'members.photo', 'members.photo_approved')
            ->selectRaw('MAX(profile_viewed.id) as event_id, TIMESTAMPDIFF(SECOND, MAX(profile_viewed.created_at), NOW()) as age')
            ->orderByDesc('event_id')
            ->limit(self::VIEWS_LIMIT)->get()
            ->map(fn ($row) => self::item($row, 'view-', 'viewed your profile'))->all();
    }

    private static function interests(string $otherMemberColumn)
    {
        return self::visible(DB::connection('site')->table('sent_interests')
            ->join('members', 'members.id', '=', $otherMemberColumn))
            ->selectRaw('sent_interests.id as event_id, TIMESTAMPDIFF(SECOND, sent_interests.created_at, NOW()) as age')
            ->orderByDesc('sent_interests.id');
    }

    /** Hidden and inactive members are left out, as they are in the lists these items open. */
    private static function visible($query)
    {
        return $query
            ->select('members.profile_id', 'members.full_name', 'members.gender', 'members.photo', 'members.photo_approved')
            ->whereRaw('LOWER(TRIM(members.active)) = ?', ['yes'])
            ->whereRaw("LOWER(TRIM(COALESCE(members.profile_hide, ''))) != ?", ['yes']);
    }

    private static function item(object $row, string $type, string $text, ?string $url = null): array
    {
        $fallback = asset('images/profile_photos/'.(strtolower(trim((string) $row->gender)) === 'female' ? 'girl.jpg' : 'boy.jpg'));
        $age = max(0, (int) $row->age);

        return [
            'key' => $type.$row->event_id,
            'name' => Str::title(trim((string) $row->full_name)) ?: $row->profile_id,
            'text' => $text,
            'url' => $url ?? route('view-profile', $row->profile_id),
            'photo' => $row->photo_approved === 'Yes' ? (ProfilePhotoUrl::get($row->photo) ?? $fallback) : $fallback,
            'fallback' => $fallback,
            'time' => $age < 60 ? 'Just now' : now()->subSeconds($age)->diffForHumans(),
            'recent' => $age < self::RECENT_DAYS * 86400,
        ];
    }
}
