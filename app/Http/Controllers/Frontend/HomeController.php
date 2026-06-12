<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Home;
use Illuminate\Support\Facades\Cache;


class HomeController extends Controller
{
    
      public function home()
    {
        $home = Cache::remember('home_page_data', 86400, function () {
            return Home::first();
        });

        $faqs = Cache::remember('home_faqs', 86400, function () {
            return \App\Models\Faq::where('page', 'home')
                ->orderBy('sort_order')
                ->get();
        });

        return view('frontend.home', compact('home', 'faqs'));
    }
}
