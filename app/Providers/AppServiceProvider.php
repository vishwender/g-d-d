<?php

namespace App\Providers;

use App\Services\MemberActivityHistory;
use App\Website\Models\ProfileViewed;
use App\Website\Models\SentInterest;
use App\Website\Models\Shortlist;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        foreach ([Shortlist::class, SentInterest::class, ProfileViewed::class] as $model) {
            foreach (['created', 'updated', 'deleted'] as $event) {
                $model::$event(fn ($record) => app(MemberActivityHistory::class)->modelEvent($record, $event));
            }
        }
    }
}
