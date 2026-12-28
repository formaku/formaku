<?php

namespace Formaku\Cms;

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as BladeView;

class FormakuServiceProvider extends ServiceProvider
{
    public const MIGRATION_PATH = __DIR__.'/../database/migrations';

    public const VIEW_PATH = __DIR__.'/../resources/views';

    public function register(): void
    {
        $this->app->singleton(Services\Registry::class);
        $this->mergeConfigFrom(__DIR__.'/../config/formaku.php', 'formaku');
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(self::MIGRATION_PATH);
        $this->loadViewsFrom(self::VIEW_PATH, 'formaku');
        $this->loadTranslationsFrom(__DIR__.'/../lang', 'formaku');
        // The panel reads and writes this cookie in the browser.
        EncryptCookies::except(Services\AccountLanguage::COOKIE);
        View::composer(['formaku::login', 'formaku::register', 'formaku::password', 'formaku::verify'], function (BladeView $view): void {
            Services\AccountLanguage::remember();
            $language = Services\AccountLanguage::current();
            $view->with(['pageLanguage' => $language, 'text' => trans('formaku::account', [], $language)]);
        });
        View::composer('formaku::layout', function (BladeView $view): void {
            $navigation = $this->app->make(Services\SiteNavigation::class);
            $settings = $navigation->current();
            $view->with('siteNavigation', $settings);
            $view->with('siteBrandLogoUrl', $navigation->publicBrandLogoUrl($settings['brandLogoId']));
        });
        // A reset is how an owner recovers a taken over account, so it also ends the assistant connection.
        Event::listen(function (PasswordReset $event): void {
            $id = $event->user->getAuthIdentifier();
            $owner = Auth::guard(config('formaku.guard'))->getProvider()?->retrieveById($id);
            if ($owner !== null && $owner::class === $event->user::class) {
                DB::table('formaku_assistants')->where('user_id', $id)->delete();
            }
        });
        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');
        $this->loadRoutesFrom(__DIR__.'/../routes/assistant.php');
        $this->publishes([__DIR__.'/../config/formaku.php' => config_path('formaku.php')], 'formaku-config');
        $this->publishes([__DIR__.'/../public' => public_path('vendor/formaku')], 'formaku-assets');
        if ($this->app->runningInConsole()) {
            $this->commands([
                Console\DoctorCommand::class,
                Console\InstallCommand::class,
                Console\MediaVariantsCommand::class,
                Console\NotifyCommand::class,
                Console\PublishScheduledCommand::class,
            ]);
        }
    }
}
