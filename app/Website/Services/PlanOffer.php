<?php

namespace App\Website\Services;

use App\Website\Models\Member;
use App\Website\Models\MembershipPlan;

/** The membership card on the dashboard: what a member is offered depends on the plan they have. */
class PlanOffer
{
    /** Null for Premium members, who have nothing to upgrade to. */
    public static function for(Member $member): ?array
    {
        $plan = $member->membershipPlan;

        if (! $plan || strtolower(trim((string) $plan->plan_name)) === 'free') {
            return [
                'title' => 'Unlock Full Access',
                'text' => 'See who liked you, view contact numbers, and get priority matching with a premium plan.',
                'button' => 'View Plans',
                'url' => route('memberships'),
            ];
        }

        if ($member->isPremium()) {
            return null;
        }

        $higher = MembershipPlan::query()->get()
            ->filter(fn ($other) => (float) $other->final_cost > (float) $plan->final_cost)
            ->sortBy(fn ($other) => (float) $other->final_cost);
        $names = $higher->pluck('plan_name')->join(', ', ' or ');

        if (! $member->hasRunningPlan()) {
            return [
                'title' => "Renew Your {$plan->plan_name} Plan",
                'text' => "Your {$plan->plan_name} plan has ended. Renew it".($names ? ", or upgrade to {$names}." : ' to continue your membership.'),
                'button' => 'Renew Plan',
                'url' => route('memberships'),
            ];
        }

        if ($higher->isEmpty()) {
            return null;
        }

        $types = $higher->pluck('membership_type')->unique();

        return [
            'title' => "Upgrade Your {$plan->plan_name} Plan",
            'text' => "You are on the {$plan->plan_name} plan. Upgrade to {$names} to get more from your membership.",
            'button' => 'Upgrade Plan',
            // Straight to the right list when every higher plan is in the same one.
            'url' => $types->count() === 1 ? route('plans', $types->first()) : route('memberships'),
        ];
    }
}
