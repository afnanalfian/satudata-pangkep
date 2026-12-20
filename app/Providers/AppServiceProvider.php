<?php

namespace App\Providers;

use App\Models;
use App\Policies;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(Models\Dataset::class, Policies\DataPolicy::class);
        Gate::policy(Models\Activity::class, Policies\DataPolicy::class);
        Gate::policy(Models\Variable::class, Policies\ChildDataPolicy::class);
        Gate::policy(Models\Indicator::class, Policies\ChildDataPolicy::class);
        foreach ([Models\Organization::class, Models\Sector::class, Models\Publication::class, Models\Integration::class,
            Models\ActionPlan::class, Models\DataRequest::class, Models\Page::class, Models\Faq::class] as $model) {
            Gate::policy($model, Policies\WalidataPolicy::class);
        }
        Gate::policy(Models\User::class, Policies\UserPolicy::class);

        Event::listen(Login::class, function (Login $event) {
            if ($event->user instanceof Models\User) {
                $event->user->forceFill(['last_login_at' => now()])->saveQuietly();
                Models\ActivityLog::create(['user_id' => $event->user->id, 'action' => 'login', 'description' => 'Masuk ke panel admin']);
            }
        });
    }
}
