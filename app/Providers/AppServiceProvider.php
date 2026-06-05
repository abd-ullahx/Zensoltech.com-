<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use App\Models\SeoMetaTag;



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
        View::composer('frontend.layouts.app', function ($view) {
            $page = request()->path() === '/' ? 'home' : request()->path();

            $seoMetaTag = Cache::remember("seo_meta_{$page}", 86400, function () use ($page) {
                return SeoMetaTag::where('page_name', $page)->first();
            });

            $view->with('seoMetaTag', $seoMetaTag);
        });

        View::composer('frontend.layouts.header', function ($view) {
            $navBlogs = Cache::remember('nav_blogs', 3600, function () {
                return \App\Models\Blog::where('status', 1)->latest()->take(5)->get(['title', 'slug']);
            });
            $view->with('navBlogs', $navBlogs);
        });
    }
}
