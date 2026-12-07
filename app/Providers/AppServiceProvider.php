<?php

namespace App\Providers;

use App\Models\AuditLog;
use App\Models\FarmingStep;
use App\Models\GalleryAlbum;
use App\Models\NewsArticle;
use App\Models\NewsCategory;
use App\Models\NewsTag;
use App\Models\Product;
use App\Models\User;
use App\Policies\ContentPolicy;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Password::defaults(fn (): Password => Password::min(12)
            ->mixedCase()
            ->numbers()
            ->symbols());

        foreach ([Product::class, NewsArticle::class, NewsCategory::class, NewsTag::class, GalleryAlbum::class, FarmingStep::class] as $model) {
            Gate::policy($model, ContentPolicy::class);
        }

        Event::listen(Login::class, function (Login $event): void {
            if ($event->user instanceof User) {
                $event->user->forceFill(['last_login_at' => now()])->saveQuietly();

                AuditLog::create([
                    'actor_id' => $event->user->getKey(),
                    'action' => 'auth.login',
                    'summary' => 'Login berhasil',
                    'request_id' => (string) Str::uuid(),
                ]);
            }
        });
    }
}
