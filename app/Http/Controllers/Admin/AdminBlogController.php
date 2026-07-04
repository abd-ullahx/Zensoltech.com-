<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use App\Services\SitemapService;

class AdminBlogController extends Controller
{
    /**
     * Display a listing of blogs
     */
    public function index()
    {
        $blogs = Blog::latest()->paginate(10);
        return view('admin.blogs.index', compact('blogs'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view('admin.blogs.create');
    }

    /**
     * Store a newly created blog
     */
    public function store(Request $request)
    {
        $request->validate([
            'meta_title' => 'required|string|max:255',
            'meta_description' => 'required|string|max:255',
            'meta_keywords' => 'nullable|string',
            'schema' => 'nullable|string',
            'title'   => 'required|string|max:255',
            'slug'    => 'nullable|string|max:255|unique:blogs,slug',
            'category' => 'required|string|in:Artificial Intelligence,Digital Marketing,Software Development',
            'content' => 'required',
            'image'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image_alt' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:100',
            'related_articles' => 'nullable|string',
            'faqs' => 'nullable|array',
            'faqs.*.question' => 'nullable|string',
            'faqs.*.answer' => 'nullable|string',
            'faq_schema_enabled' => 'nullable|boolean',
            'faq_custom_schema' => 'nullable|string',
        ]);

        $blog = new Blog();
        $blog->meta_title = $request->meta_title;
        $blog->meta_description = $request->meta_description;
        $blog->meta_keywords = $request->meta_keywords;
        $blog->schema = $request->schema;
        $blog->title = $request->title;
        $blog->category = $request->category;
        $blog->slug = $request->slug ? Str::slug($request->slug) : Str::slug($request->title);
        $blog->content = $request->content;
        $blog->description = $request->description;
        $blog->related_articles = $request->related_articles;
        $blog->image_alt = $request->image_alt;
        $blog->faq_schema_enabled = $request->has('faq_schema_enabled') ? 1 : 0;
        $blog->faq_custom_schema = $request->faq_custom_schema;

        $faqs = [];
        if ($request->has('faqs')) {
            foreach ($request->faqs as $faq) {
                if (!empty($faq['question']) && !empty($faq['answer'])) {
                    $faqs[] = [
                        'question' => $faq['question'],
                        'answer' => $faq['answer'],
                        'category' => $faq['category'] ?? 'services'
                    ];
                }
            }
        }
        $blog->faqs = $faqs;
        
        // Store image directly in public/storage/blogs
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storage/blogs'), $filename);
            $blog->image = 'blogs/' . $filename; 
        }

        $blog->save();

        // Evict cache to display changes immediately
        Cache::flush();

        // Regenerate sitemap
        SitemapService::generate();

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog created successfully!');
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $blog = Blog::findOrFail($id);
        return view('admin.blogs.edit', compact('blog'));
    }

    /**
     * Update blog
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'meta_title' => 'required|string|max:255',  
            'meta_description' => 'required|string|max:255',
            'meta_keywords' => 'nullable|string',
            'schema' => 'nullable|string',
            'title'   => 'required|string|max:255',
            'slug'    => 'required|string|max:255|unique:blogs,slug,' . $id,
            'category' => 'required|string|in:Artificial Intelligence,Digital Marketing,Software Development',
            'content' => 'required',
            'image'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image_alt' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:100',
            'related_articles' => 'nullable|string',
            'faqs' => 'nullable|array',
            'faqs.*.question' => 'nullable|string',
            'faqs.*.answer' => 'nullable|string',
            'faq_schema_enabled' => 'nullable|boolean',
            'faq_custom_schema' => 'nullable|string',
        ]);

        $blog = Blog::findOrFail($id);
        $blog->meta_title = $request->meta_title;
        $blog->meta_description = $request->meta_description;
        $blog->meta_keywords = $request->meta_keywords;
        $blog->schema = $request->schema;
        $blog->title = $request->title;
        $blog->category = $request->category;
        $blog->slug = Str::slug($request->slug);
        $blog->content = $request->content;
        $blog->description = $request->description;
        $blog->related_articles = $request->related_articles;
        $blog->image_alt = $request->image_alt;
        $blog->faq_schema_enabled = $request->has('faq_schema_enabled') ? 1 : 0;
        $blog->faq_custom_schema = $request->faq_custom_schema;

        $faqs = [];
        if ($request->has('faqs')) {
            foreach ($request->faqs as $faq) {
                if (!empty($faq['question']) && !empty($faq['answer'])) {
                    $faqs[] = [
                        'question' => $faq['question'],
                        'answer' => $faq['answer'],
                        'category' => $faq['category'] ?? 'services'
                    ];
                }
            }
        }
        $blog->faqs = $faqs;

        // Image update
        if ($request->hasFile('image')) {
            // delete old image from public path
            if ($blog->image) {
                $oldImagePath = public_path('storage/' . $blog->image);
                if (file_exists($oldImagePath)) {
                    @unlink($oldImagePath);
                }
            }

            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storage/blogs'), $filename);
            $blog->image = 'blogs/' . $filename;
        }

        $blog->save();

        // Evict cache to display changes immediately
        Cache::flush();

        // Regenerate sitemap
        SitemapService::generate();

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog updated successfully!');
    }

    /**
     * Delete blog
     */
    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);

        // delete image if exists from public path
        if ($blog->image) {
            $imagePath = public_path('storage/' . $blog->image);
            if (file_exists($imagePath)) {
                @unlink($imagePath);
            }
        }

        $blog->delete();

        // Evict cache to display changes immediately
        Cache::flush();

        // Regenerate sitemap
        SitemapService::generate();

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog deleted successfully!');
    }
}