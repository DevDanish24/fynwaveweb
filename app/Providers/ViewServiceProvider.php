<?php

namespace App\Providers;


use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Services\CodeGraphiService; // ✅ Sahi import
class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
     public function boot(CodeGraphiService $service): void
    {
        // Multiple layouts ke liye ek hi jagah data inject
        $layouts = ['user.include.layout', 'user.home-page'];

        View::composer($layouts, function ($view) use ($service) {
           $email = env('Business_Email', 'guest@example.com');
            $packageData = $service->checkPackage($email);

            $view->with('packageData', $packageData);
        });
    }
}
