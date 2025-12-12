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
        // Register policies
        \Illuminate\Support\Facades\Gate::policy(\App\Models\Complaint::class, \App\Policies\ComplaintPolicy::class);

        // Set max upload size (in kilobytes)
        ini_set('upload_max_filesize', '5M');
        ini_set('post_max_size', '25M');

        // Use pagination bootstrap classes
        \Illuminate\Pagination\Paginator::useTailwind();
    }
}
