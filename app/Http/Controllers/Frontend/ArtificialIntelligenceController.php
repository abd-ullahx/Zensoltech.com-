<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;

class ArtificialIntelligenceController extends Controller
{
    //
    public function artificialintelligence()
    {
        $service = Service::first();
       return view('frontend.artificial-intelligence', compact('service'));
    }
}
