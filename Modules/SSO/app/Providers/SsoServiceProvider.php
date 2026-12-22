<?php

namespace Modules\SSO\Providers;

use Carbon\CarbonInterval;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;
use Modules\SSO\Models\SsoClient;
use Nwidart\Modules\Traits\PathNamespace;

class SsoServiceProvider extends ServiceProvider
{
    use PathNamespace;

    protected string $name = 'SSO';

    protected string $nameLower = 'sso';

    public function boot(): void
    {
        $this->mergeConfigFrom(module_path($this->name, 'config/config.php'), $this->nameLower);
        $this->loadViewsFrom(module_path($this->name, 'resources/views'), $this->nameLower);
        $this->loadMigrationsFrom(module_path($this->name, 'database/migrations'));
        Blade::componentNamespace(config('modules.namespace') . '\\' . $this->name . '\\View\\Components', $this->nameLower);

        if (class_exists(Passport::class)) {
            Passport::useClientModel(SsoClient::class);
            Passport::authorizationView('sso::oauth.authorize');
            Passport::tokensExpireIn(CarbonInterval::minutes((int) config('sso.access_token_ttl_minutes', 60)));
            Passport::refreshTokensExpireIn(CarbonInterval::days((int) config('sso.refresh_token_ttl_days', 7)));
        }
    }

    public function register(): void
    {
        $this->app->register(RouteServiceProvider::class);
    }
}
