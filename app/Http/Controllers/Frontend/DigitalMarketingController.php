<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;

class DigitalMarketingController extends Controller
{
    //
    public function digitalmarketing()
    {

        $service = Service::first();
     //  return view('frontend.digital-marketing');
        return view('frontend.digital-marketing', compact('service'));
    }
}
