<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;

class SoftwareDevelopmentController extends Controller
{
    //

    public function softwaredevelopment()
    {
        $service = Service::first();
       return view('frontend.software-development', compact('service'));

    }
}
