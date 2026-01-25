<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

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
        \Illuminate\Support\Facades\View::composer(
            'layouts.sidebar',
            \App\Http\View\Composers\SidebarComposer::class
        );

        // Share basic settings globally
        if (!app()->runningInConsole()) {
            try {
                $settings = \App\Models\Setting::whereIn('key', [
                    'app_name', 'app_logo', 'app_theme', 'office_address', 'office_mail', 'contact_support'
                ])->pluck('value', 'key');
                
                \Illuminate\Support\Facades\View::share('appName', $settings['app_name'] ?? 'LKD System');
                \Illuminate\Support\Facades\View::share('appLogo', $settings['app_logo'] ?? '');
                \Illuminate\Support\Facades\View::share('appTheme', $settings['app_theme'] ?? 'default');
                \Illuminate\Support\Facades\View::share('officeAddress', $settings['office_address'] ?? '');
                \Illuminate\Support\Facades\View::share('officeMail', $settings['office_mail'] ?? '');
                \Illuminate\Support\Facades\View::share('contactSupport', $settings['contact_support'] ?? '');
            } catch (\Exception $e) {
                // Handle cases where table doesn't exist yet (migrations)
                \Illuminate\Support\Facades\View::share('appName', 'LKD System');
                \Illuminate\Support\Facades\View::share('appLogo', '');
                \Illuminate\Support\Facades\View::share('appTheme', 'default');
            }
        }
    }
}
