<?php

namespace App\Services;

class MemberProfileCompletion
{
    /**
     * The fields each section needs. A section is complete when all are
     * filled; Lifestyle also needs disability_detail when any_disability is
     * exactly 'Yes' (the app and admin store the description itself).
     */
    private const SECTIONS = [
        'basic-info' => [
            'title' => 'Basic Info',
            'fields' => [
                'about_me', 'profile_created_for', 'birth_date_time', 'height',
                'religion', 'cast', 'marital_status', 'country_living_in',
                'state_living_in', 'city_living_in',
            ],
        ],
        'astro' => [
            'title' => 'Astro & Kundali',
            'fields' => ['manglik', 'birth_place'],
        ],
        'education' => [
            'title' => 'Education & Career',
            'fields' => [
                'about_my_education', 'education', 'any_other_qualifications',
                'employed_in', 'organization_name', 'job_location', 'occupation',
                'annual_income',
            ],
        ],
        'family' => [
            'title' => 'Family',
            'fields' => [
                'about_family', 'family_status', 'native_place', 'father_name',
                'father_occupation', 'mother_name', 'mother_occupation',
                'no_of_brothers', 'married_brothers', 'no_of_sisters',
                'married_sisters',
            ],
        ],
        'lifestyle' => [
            'title' => 'Lifestyle',
            'fields' => ['diet', 'is_smoking', 'is_drinking', 'any_disability'],
        ],
        'religion' => [
            'title' => 'Religion & Community',
            'fields' => ['gotra', 'sub_cast'],
        ],
        'preferences' => [
            'title' => 'Partner Preference',
            'fields' => [
                'looking_for', 'partner_age_from', 'partner_age_to',
                'partner_height_from', 'partner_height_to', 'partner_religion',
                'partner_cast', 'partner_mothertongue', 'partner_country',
                'partner_state', 'partner_city', 'partner_education',
                'partner_occupation', 'partner_annual_income_from',
                'partner_annual_income_to', 'is_partner_smoking',
                'is_partner_drinking', 'partner_diet', 'is_partner_manglik',
                'about_my_partner',
            ],
        ],
        'contact' => [
            'title' => 'Contact Info',
            'fields' => ['mobile_number', 'email'],
        ],
        // Counts as soon as it is uploaded, before an admin approves it.
        'photo' => [
            'title' => 'Profile Photo',
            'fields' => ['photo'],
        ],
    ];

    /**
     * Each section's title, whether it is complete, and the fields it still
     * needs (missing), in form order.
     */
    public function sections(object $member): array
    {
        $sections = [];

        foreach (self::SECTIONS as $key => $section) {
            $missing = array_values(array_filter(
                $section['fields'],
                fn (string $field) => ! filled($member->{$field} ?? null),
            ));

            if (
                $key === 'lifestyle'
                && ($member->any_disability ?? null) === 'Yes'
                && ! filled($member->disability_detail ?? null)
            ) {
                $missing[] = 'disability_detail';
            }

            $sections[$key] = [
                'title' => $section['title'],
                'completed' => $missing === [],
                'missing' => $missing,
            ];
        }

        return $sections;
    }

    public function summary(object $member): array
    {
        $sections = $this->sections($member);
        $completed = collect($sections)->where('completed', true)->count();
        $total = count($sections);

        return [
            'completedSections' => $completed,
            'totalSections' => $total,
            'profileCompletion' => (int) round($completed / $total * 100),
        ];
    }

    public function percentage(object $member): int
    {
        return $this->summary($member)['profileCompletion'];
    }
}
