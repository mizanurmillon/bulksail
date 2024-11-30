<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\DynamicPage;
use App\Models\Locations;
use App\Models\ProductCategory;
use App\Models\SocialLink;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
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
        view::composer('backend.app', function ($view) {
            $system_settings = SystemSetting::first();
            $view->with('system_settings', $system_settings);
        });
        view::composer('frontend.main', function ($view) {
            $categories =ProductCategory::where('status','active')->with('product_subcategories')->get();
            $view->with('categories', $categories);
        });

        view::composer('frontend.main', function ($view) {
            $pages =DynamicPage::where('status','active')->limit(5)->get(); //get all active pages
            $view->with('pages', $pages);
        });
        view::composer('frontend.main', function ($view) {
            $locations =Locations::all(); //get all active pages
            $view->with('locations', $locations);
        });
        view::composer('frontend.main', function ($view) {
            $system_settings = SystemSetting::first();
            $view->with('system_settings', $system_settings);
        });

        view::composer('frontend.main', function ($view) {
            $social_links = SocialLink::all(); //get all active pages
            $view->with('social_links', $social_links);
        });

    }
}
