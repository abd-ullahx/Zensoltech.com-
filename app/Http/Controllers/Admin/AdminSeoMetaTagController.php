<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoMetaTag;
use Illuminate\Http\Request;

class AdminSeoMetaTagController extends Controller
{
    public function index()
    {
        $metas = SeoMetaTag::latest()->get();
        return view('admin.seo-meta-tags', compact('metas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'page_name' => 'required|string|max:255',
            'meta_title' => 'required|string|max:255',
            'meta_description' => 'required|string|max:255',
            'meta_keywords' => 'nullable|string',
            'schema' => 'nullable|string',
        ]);

        SeoMetaTag::create($validated);

        return redirect()->back()->with('success', 'Meta created successfully.');
    }

  /*  public function update(Request $request, $id)
    {
        $meta = SeoMetaTag::findOrFail($id);

        $validated = $request->validate([
            'page_name' => 'required|string|max:255',
            'meta_title' => 'required|string|max:255',
            'meta_description' => 'required|string|max:255',
            'meta_keywords' => 'nullable|string',
            'schema' => 'nullable|string',
        ]);

        $meta->update($validated);

        return redirect()->back()->with('success', 'Meta updated successfully.');
    } */

        public function update(Request $request, $id)
{
    $meta = SeoMetaTag::findOrFail($id);

    $meta->update($request->validate([
        'page_name' => 'required|string|max:255',
        'meta_title' => 'required|string|max:255',
        'meta_description' => 'required|string|max:255',
        'meta_keywords' => 'nullable|string',
        'schema' => 'nullable|string',
    ]));

    return back()->with('success', 'Meta updated successfully.');
}

    public function destroy($id)
    {
        $meta = SeoMetaTag::findOrFail($id);
        $meta->delete();

        return redirect()->back()->with('success', 'Meta deleted successfully.');
    }
}