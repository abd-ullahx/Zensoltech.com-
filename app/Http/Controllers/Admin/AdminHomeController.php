<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Home; // Make sure this is imported

class AdminHomeController extends Controller
{
    // Show the form
    public function index()
    {
        $home = Home::first(); // Only one row for homepage
        return view('admin.home.index', compact('home'));
    }

    // Store or Update
    public function store(Request $request)
    {
        // Validation rules: min 15, max 500
        $rules = [
            'hero_description' => 'nullable|string|min:15|max:500',
            'services_description' => 'nullable|string|min:15|max:500',
            'ai_description' => 'nullable|string|min:15|max:500',
            'ai_bottom_text' => 'nullable|string|min:15|max:500',
            'marketing_description' => 'nullable|string|min:15|max:500',
            'marketing_bottom_text' => 'nullable|string|min:15|max:500',
            'development_description' => 'nullable|string|min:15|max:500',
            'development_bottom_text' => 'nullable|string|min:15|max:500',
            'about_description' => 'nullable|string|min:15|max:500',
            'about_content' => 'nullable|string|min:15|max:1000',
            'why_choose_description' => 'nullable|string|min:15|max:500',
            'feature_desc_1' => 'nullable|string|min:15|max:500',
            'feature_desc_2' => 'nullable|string|min:15|max:500',
            'feature_desc_3' => 'nullable|string|min:15|max:500',
            'feature_desc_4' => 'nullable|string|min:15|max:500',      
            'review_title_1' => 'nullable|string|min:3|max:100',
            'review_desc_1' => 'nullable|string|min:15|max:500',
            'review_title_2' => 'nullable|string|min:3|max:100',
            'review_desc_2' => 'nullable|string|min:15|max:500',
            'review_title_3' => 'nullable|string|min:3|max:100',
            'review_desc_3' => 'nullable|string|min:15|max:500',
            'process_description' => 'nullable|string|min:15|max:500',
            'step_desc_1' => 'nullable|string|min:15|max:500',
            'step_desc_2' => 'nullable|string|min:15|max:500',
            'step_desc_3' => 'nullable|string|min:15|max:500',
            'step_desc_4' => 'nullable|string|min:15|max:500',
            'step_desc_5' => 'nullable|string|min:15|max:500',
            'certificates_text' => 'nullable|string|min:15|max:500',
            'cta_text' => 'nullable|string|min:15|max:500',
        ];

        $request->validate($rules);

        // Create or update single record
       $home = Home::updateOrCreate(
            ['id' => $request->id],
            $request->all()
        );

        return back()->with('success', 'Home page data saved successfully!');
    }
}