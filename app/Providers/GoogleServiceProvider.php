<?php

namespace App\Providers;

use App\Models\Google;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Config;

class GoogleServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Fetch Google settings from the database
        try {
            if (\Schema::hasTable('googles')) {
                $googleConfig = Google::first();
                if ($googleConfig) {
                    Config::set('services.google.client_id', $googleConfig->client_id);
                    Config::set('services.google.client_secret', $googleConfig->secret_key);
                }
            }
        } catch (\Exception $e) {
            // Table doesn't exist yet (e.g., during migrations), ignore
        }
    }
}
