<?php

namespace App\Providers;

use zahidhassanshaikot\Settings\Facades\Settings;
use Laravel\Passport\Passport;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Cache;
use Illuminate\Contracts\Debug\ExceptionHandler as ExceptionHandlerContract;
use App\Exceptions\CustomApiExceptionHandler;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(ExceptionHandlerContract::class, CustomApiExceptionHandler::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Passport::tokensExpireIn(now()->addDays(15));
        Passport::refreshTokensExpireIn(now()->addDays(30));
        Passport::personalAccessTokensExpireIn(now()->addMonths(6));

        Gate::before(function ($user, $ability) {
            return $user->hasRole('Super Admin') ? true : null;
        });
        $this->loadAndSetSettings();
    }


    private function loadAndSetSettings(): void
    {
        try {
            $settings = $this->getCachedSettings();
            $this->setConfigSettings($settings);
            $this->setAppTimezone($settings);
        } catch (\Exception $exception) {
            $this->logException($exception);
        }
    }

    private function getCachedSettings(): array
    {
        return Cache::rememberForever('system_settings', function () {
            return Settings::all()->keyBy('key')
                ->transform(function ($setting) {
                    $value = $setting->value;
                    // Try decoding JSON, fallback to original if not valid
                    $decoded = json_decode($value, true);
                    return json_last_error() === JSON_ERROR_NONE ? $decoded : $value;
                })
                ->toArray();
        });
    }

    private function setConfigSettings(array $settings): void
    {
        Config::set('settings', $settings);
    }

    private function setAppTimezone(array $settings): void
    {
        if (isset($settings['timezone'])) {
            config([
                'app.timezone' => $settings['timezone']
            ]);
        }
    }

    private function logException(\Exception $exception): void
    {
        Log::debug('App service provider boot method config error: ' . $exception->getMessage());
    }
}
