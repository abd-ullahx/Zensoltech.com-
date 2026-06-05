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
        return view('frontend.home', compact('home'));
       // return view('frontend.home');
    }
}
