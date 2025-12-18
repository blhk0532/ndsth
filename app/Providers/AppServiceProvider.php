<?php

namespace App\Providers;

use App\Jobs\CheckIfIpIsVpn;
use App\Models\Article;
use App\Models\Plugin;
use App\Models\Star;
use App\Services\PackageDownloadStats;
use App\Services\PackageGitHubStarsStats;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {

    }

    public function boot(): void
    {
        seo()
            ->site(config('app.name'))
            ->title(
                modify: fn (string $title) => $title . ' - ' . config('app.name'),
                default: 'Nordic Digital Solutions - Accelerated marketing and software development: auto dialer, data scrapers, CRM systems and more',
            )
            ->description(default: 'Nordic Digital Solutions specializes in accelerated marketing and software development, offering services such as auto dialers, data scrapers, CRM systems, and more to boost your business growth.')
            ->twitterSite('filamentphp');

        Model::preventLazyLoading(! app()->isProduction());
        Model::unguard();

        Relation::enforceMorphMap([
            'article' => Article::class,
            'plugin' => Plugin::class,
        ]);

        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        RateLimiter::for('vpn_api', function (CheckIfIpIsVpn $job): Limit {
            if (
                Star::query()
                    ->where('ip', $job->ip)
                    ->whereNotNull('is_vpn_ip')
                    ->exists()
            ) {
                return Limit::none();
            }

            return Limit::perDay(1000)->by('free');
        });
    }
}
