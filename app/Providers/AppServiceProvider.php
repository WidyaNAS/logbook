<?php

namespace App\Providers;

use App\Models\Logbook;
use App\Policies\LogbookPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Daftarkan policy
        Gate::policy(Logbook::class, LogbookPolicy::class);
    }
}
