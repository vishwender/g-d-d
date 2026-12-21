<?php

namespace App\Services;

use App\Models\Member;
use App\Support\HeightFormatter;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class ProfileMatchingService
{
    public const CARD_FIELDS = [
        'id', 'profile_id', 'full_name', 'birth_date_time', 'gender', 'height',
        'religion', 'mother_tongue', 'cast', 'marital_status', 'education',
        'occupation', 'annual_income', 'country_living_in', 'state_living_in',
        'city_living_in', 'photo', 'profile_completed', 'member_type',
        // Read for photo_blurred only; never sent (see card()).
        'photo_password',
    ];

    public function eligibleQuery(Member $member): Builder
    {
        $gender = strtolower(trim((string) $member->gender));

        return Member::query()
            ->when(! in_array($gender, ['male', 'female'], true), fn ($q) => $q->whereRaw('1 = 0'))
            ->where('id', '!=', $member->id)
            ->whereRaw('LOWER(TRIM(gender)) = ?', [$gender === 'male' ? 'female' : 'male'])
            ->whereRaw("LOWER(TRIM(active)) = 'yes'")
            ->where(fn ($q) => $q->whereNull('profile_hide')->orWhere('profile_hide', '')
                ->orWhereRaw("LOWER(TRIM(profile_hide)) = 'no'"));
    }

    /** Points for living in the member's own city (and state), when asked for. */
    public const SAME_CITY_POINTS = 10;

    /** Points for each of the partner city and partner country preferences, when asked for. */
    public const PARTNER_PLACE_POINTS = 5;

    /**
     * Rank in SQL so only the requested cards are hydrated. With $sameCity
     * (the app's Matches for You only; the website dashboard and the old
     * home endpoint leave it off), a candidate living in the member's own
     * city and state earns SAME_CITY_POINTS, and one living in a partner
     * city or partner country earns PARTNER_PLACE_POINTS for each.
     */
    public function rankedQuery(Member $member, ?Carbon $asOf = null, array $columns = self::CARD_FIELDS, bool $sameCity = false): Builder
    {
        $asOf ??= Carbon::today();
        $query = $this->eligibleQuery($member)->select($columns);
        $parts = ['0'];
        $bindings = [];
        foreach ([
            'religion' => ['partner_religion', 15], 'cast' => ['partner_cast', 15],
            'education' => ['partner_education', 10], 'mother_tongue' => ['partner_mothertongue', 10],
            'occupation' => ['partner_occupation', 5], 'diet' => ['partner_diet', 5],
            'manglik' => ['is_partner_manglik', 5], 'is_smoking' => ['is_partner_smoking', 5],
            'is_drinking' => ['is_partner_drinking', 5], 'state_living_in' => ['partner_state', 5],
        ] as $column => [$preference, $weight]) {
            // Blanks and the old form's 'Select Option' placeholder mean nothing chosen.
            $values = array_values(array_filter(array_map(fn ($v) => strtolower(trim($v)),
                explode(',', (string) $member->$preference)), fn ($v) => $v !== '' && $v !== 'select option'));
            if ($values === []) {
                continue;
            }
            // "Any" accepts every candidate, so it earns the full points for
            // everyone (matching the text 'any' gave no one the points).
            if (in_array('any', $values, true)) {
                $parts[] = (string) $weight;

                continue;
            }
            $column = $query->getQuery()->getGrammar()->wrap($column);
            $conditions = [];
            foreach ($values as $value) {
                // LOCATE/INSTR treat '%' and '_' literally, like PHP str_contains.
                $conditions[] = "(INSTR(LOWER(TRIM($column)), ?) > 0 OR INSTR(?, LOWER(TRIM($column))) > 0)";
                array_push($bindings, $value, $value);
            }
            $parts[] = "CASE WHEN TRIM(COALESCE($column, '')) <> '' AND (".implode(' OR ', $conditions).") THEN $weight ELSE 0 END";
        }
        // Imported profiles use 0 for "no age chosen": only ages above 0 count.
        $ageFrom = $this->positiveNumber($member->partner_age_from);
        $ageTo = $this->positiveNumber($member->partner_age_to);
        if ($ageFrom !== null || $ageTo !== null) {
            $from = (int) ($ageFrom ?? 18);
            $to = (int) ($ageTo ?? 100);
            $parts[] = 'CASE WHEN birth_date_time >= ? AND birth_date_time < ? THEN 20 ELSE 0 END';
            $bindings[] = $asOf->copy()->subYears($to + 1)->addDay()->format('Y-m-d');
            $bindings[] = $asOf->copy()->subYears($from)->addDay()->format('Y-m-d');
        }
        $heightFrom = $this->partnerHeightInches($member->partner_height_from);
        $heightTo = $this->partnerHeightInches($member->partner_height_to);
        if ($heightFrom !== null || $heightTo !== null) {
            // Evaluate the small distinct legacy height domain, never full member records.
            $heights = Member::query()->whereNotNull('height')->distinct()->pluck('height')
                ->filter(function ($height) use ($heightFrom, $heightTo) {
                    $inches = $this->heightToInches($height);

                    return $inches !== null
                        && ($heightFrom === null || $inches >= $heightFrom)
                        && ($heightTo === null || $inches <= $heightTo);
                })
                ->values()->all();
            if ($heights !== []) {
                $parts[] = 'CASE WHEN height IN ('.implode(',', array_fill(0, count($heights), '?')).') THEN 10 ELSE 0 END';
                array_push($bindings, ...$heights);
            }
        }
        $city = strtolower(trim((string) $member->city_living_in));
        $state = strtolower(trim((string) $member->state_living_in));
        if ($sameCity && $city !== '' && $state !== '') {
            // City and state both, so a town sharing its name with one in
            // another state does not count; case and outer spaces ignored.
            $parts[] = 'CASE WHEN LOWER(TRIM(city_living_in)) = ? AND LOWER(TRIM(state_living_in)) = ? THEN '.self::SAME_CITY_POINTS.' ELSE 0 END';
            array_push($bindings, $city, $state);
        }
        if ($sameCity) {
            foreach (['city_living_in' => 'partner_city', 'country_living_in' => 'partner_country'] as $column => $preference) {
                $values = array_values(array_unique(array_filter(array_map(fn ($v) => strtolower(trim($v)),
                    explode(',', (string) $member->$preference)), fn ($v) => $v !== '' && $v !== 'select option')));
                if ($values === []) {
                    continue;
                }
                if (in_array('any', $values, true)) {
                    $parts[] = (string) self::PARTNER_PLACE_POINTS;

                    continue;
                }
                // Exact names (case and outer spaces ignored): containment
                // would let "Una" match "Junagadh".
                $parts[] = "CASE WHEN LOWER(TRIM($column)) IN (".implode(',', array_fill(0, count($values), '?')).') THEN '.self::PARTNER_PLACE_POINTS.' ELSE 0 END';
                array_push($bindings, ...$values);
            }
        }
        $query->selectRaw('('.implode(' + ', $parts).') AS match_score', $bindings)
            ->selectRaw("CASE WHEN LOWER(TRIM(promoted)) = 'yes' THEN 1 ELSE 0 END AS promoted_rank");

        // A derived table makes parameterized score expressions cursor-compatible.
        return Member::query()->fromSub($query->toBase(), 'ranked_profiles')
            ->orderByDesc('match_score')->orderByDesc('promoted_rank')->orderByDesc('id');
    }

    public function card(Member $member, bool $includeMatch = false): array
    {
        $data = $member->only(array_values(array_diff(self::CARD_FIELDS, ['birth_date_time', 'photo_password'])));
        $data['photo_blurred'] = $member->photoBlurred();
        $data['age'] = $this->calculateAge($member->birth_date_time);
        $data['profile_completed'] = (int) $member->profile_completed;
        if ($includeMatch) {
            $data['match_percentage'] = min((int) $member->match_score, 100);
        }

        return $data;
    }

    /**
     * Check whether a value is actually populated.
     */
    private function hasValue($value): bool
    {
        return $value !== null &&
            trim((string) $value) !== '';
    }

    /**
     * A number above 0, or null (imported profiles store 0 for "not set").
     */
    private function positiveNumber($value): ?float
    {
        return is_numeric($value) && (float) $value > 0 ? (float) $value : null;
    }

    /**
     * Inches of a partner height preference, or null when not set.
     *
     * Whole numbers 1-28 are the slider positions the website and the API
     * save (1 = 4 ft 6 in); HeightFormatter turns every stored form, those
     * included, into "5 ft 10 in". Callers may also pass such text.
     */
    private function partnerHeightInches($value): ?float
    {
        if (! $this->hasValue($value)) {
            return null;
        }

        if (is_numeric($value)) {
            if ((float) $value <= 0) {
                return null;
            }

            $value = HeightFormatter::formatPartnerRange($value);
        }

        return $this->heightToInches($value);
    }

    /**
     * Convert height to inches.
     */
    private function heightToInches($height): ?float
    {
        if ($height === null || $height === '') {
            return null;
        }

        $height = strtolower(
            trim((string) $height)
        );

        /*
        |--------------------------------------------------------------------------
        | 5ft 6in
        |--------------------------------------------------------------------------
        */

        if (
            preg_match(
                '/(\d+(?:\.\d+)?)\s*ft\s*(\d+(?:\.\d+)?)?\s*in?/',
                $height,
                $matches
            )
        ) {

            $feet = (float) $matches[1];

            $inches = isset($matches[2])
                ? (float) $matches[2]
                : 0;

            return ($feet * 12) + $inches;
        }

        /*
        |--------------------------------------------------------------------------
        | 5'6"
        |--------------------------------------------------------------------------
        */

        if (
            preg_match(
                '/(\d+(?:\.\d+)?)\s*[\'′]\s*(\d+(?:\.\d+)?)?\s*["″]?/',
                $height,
                $matches
            )
        ) {

            $feet = (float) $matches[1];

            $inches = isset($matches[2])
                ? (float) $matches[2]
                : 0;

            return ($feet * 12) + $inches;
        }

        /*
        |--------------------------------------------------------------------------
        | Numeric height
        |--------------------------------------------------------------------------
        |
        | Existing partner preference fields are stored as DOUBLE,
        | e.g. 5.5.
        |
        */

        /*
         * Numeric heights are feet.inches as written: '5.5' is 5 ft 5 in and
         * '5.11' is 5 ft 11 in (not 5 ft 1 in, as rounding the decimal gave).
         */
        if (preg_match('/^(\d+)(?:\.(\d+))?$/', $height, $matches)) {
            $inches = isset($matches[2]) ? (int) $matches[2] : 0;

            return $inches < 12 ? (int) $matches[1] * 12 + $inches : null;
        }

        return null;
    }

    /**
     * Calculate age from stored birth date.
     */
    private function calculateAge(
        ?string $birthDate
    ): ?int {

        if (! $this->hasValue($birthDate)) {
            return null;
        }

        try {

            $date = Carbon::parse($birthDate);

            return $date->age;
        } catch (\Throwable $e) {

            return null;
        }
    }
}
