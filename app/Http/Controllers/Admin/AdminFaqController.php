<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class AdminFaqController extends Controller
{
    public function index()
    {
        $faqs = Faq::orderBy('page')->orderBy('sort_order')->get();
        
        // Load all FAQ schema configurations
        $schemaConfigs = \App\Models\FaqSchema::all()->keyBy('page');
        
        $pages = [
            'home' => 'Home Page',
            'digital-marketing' => 'Digital Marketing',
            'artificial-intelligence' => 'Artificial Intelligence',
            'software-development' => 'Software Development',
            'ai-automation' => 'AI Automation',
            'machine-learning' => 'Machine Learning',
            'natural-language-processing' => 'Natural Language Processing',
            'web-development' => 'Web Development',
            'mobile-apps' => 'Mobile Apps',
            'custom-software' => 'Custom Software',
            'ui-ux-design' => 'UI/UX Design',
            'mobility-services' => 'Mobility Services',
            'automotive' => 'Automotive',
            'business-mobility' => 'Business Mobility',
            'ecommerce-web-development' => 'E-Commerce Web Development',
            'healthcare' => 'Healthcare',
            'education-software-development' => 'Education Software Development',
            'supply-chain-software-solutions' => 'Supply Chain Software Solutions',
            'fintech-app-development' => 'Fintech App Development',
            'travel' => 'Travel',
            'professional-services-digital-solutions' => 'Professional Services Digital Solutions',
            'search-engine-optimization' => 'Search Engine Optimization',
            'social-media-marketing' => 'Social Media Marketing',
            'search-engine-marketing' => 'Search Engine Marketing',
            'google-ads' => 'Google Ads',
            'social-media' => 'Social Media',
            'contact' => 'Contact Page',
        ];

        // Dynamically append all blog posts
        $blogs = \App\Models\Blog::orderBy('title')->get();
        foreach ($blogs as $blog) {
            $pages['blog/' . $blog->slug] = 'Blog: ' . \Illuminate\Support\Str::limit($blog->title, 50);
            
            // Merge blog post FAQs into $faqs
            if (!empty($blog->faqs) && is_array($blog->faqs)) {
                foreach ($blog->faqs as $index => $faqData) {
                    $pseudoFaq = new Faq([
                        'page' => 'blog/' . $blog->slug,
                        'category' => 'services',
                        'question' => $faqData['question'] ?? '',
                        'answer' => $faqData['answer'] ?? '',
                        'sort_order' => $index,
                    ]);
                    $pseudoFaq->id = 'blog-' . $blog->id . '-' . $index; // Keep unique string key for identification
                    $faqs->push($pseudoFaq);
                }
            }
            
            // Merge blog schema config into $schemaConfigs
            $schemaConfigs->put('blog/' . $blog->slug, (object)[
                'page' => 'blog/' . $blog->slug,
                'is_enabled' => $blog->faq_schema_enabled ?? true,
                'custom_schema' => $blog->faq_custom_schema,
            ]);
        }

        return view('admin.faqs', compact('faqs', 'schemaConfigs', 'pages'));
    }

    public function updateSchema(Request $request)
    {
        $validated = $request->validate([
            'page' => 'required|string|max:255',
            'is_enabled' => 'required|boolean',
            'custom_schema' => 'nullable|string',
        ]);

        $page = $validated['page'];

        if (str_starts_with($page, 'blog/')) {
            $slug = substr($page, 5);
            $blog = \App\Models\Blog::where('slug', $slug)->first();
            if ($blog) {
                $blog->faq_schema_enabled = $validated['is_enabled'];
                $blog->faq_custom_schema = $validated['custom_schema'];
                $blog->save();
                Cache::forget("blog_slug_{$slug}");
            }
        }

        $schema = \App\Models\FaqSchema::updateOrCreate(
            ['page' => $page],
            [
                'is_enabled' => $validated['is_enabled'],
                'custom_schema' => $validated['custom_schema'],
            ]
        );

        // Clear cache
        Cache::forget('faq_schema_' . $schema->page);
        Cache::flush();

        return back()->with('success', 'FAQ Schema settings updated successfully.');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
            'category' => 'nullable|string|max:255',
            'page' => 'required|string|max:255',
            'sort_order' => 'required|integer',
        ]);

        // Normalize page slug (preserve slashes for blogs)
        $page = trim($validated['page']);
        if (str_contains($page, '/')) {
            $segments = explode('/', $page);
            $sluggedSegments = array_map(fn($seg) => \Illuminate\Support\Str::slug($seg), $segments);
            $page = implode('/', $sluggedSegments);
        } else {
            $page = \Illuminate\Support\Str::slug($page);
        }
        $validated['page'] = $page;

        $faq = Faq::create($validated);

        // Clear caches
        Cache::forget('home_faqs');
        Cache::forget('faqs_' . $faq->page);

        return back()->with('success', 'FAQ created successfully.');
    }

    public function update(Request $request, $id)
    {
        $faq = Faq::findOrFail($id);

        $validated = $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
            'category' => 'nullable|string|max:255',
            'page' => 'required|string|max:255',
            'sort_order' => 'required|integer',
        ]);

        // Old page for cache clearing
        $oldPage = $faq->page;

        // Normalize page slug (preserve slashes for blogs)
        $page = trim($validated['page']);
        if (str_contains($page, '/')) {
            $segments = explode('/', $page);
            $sluggedSegments = array_map(fn($seg) => \Illuminate\Support\Str::slug($seg), $segments);
            $page = implode('/', $sluggedSegments);
        } else {
            $page = \Illuminate\Support\Str::slug($page);
        }
        $validated['page'] = $page;

        $faq->update($validated);

        // Clear caches
        Cache::forget('home_faqs');
        Cache::forget('faqs_' . $oldPage);
        Cache::forget('faqs_' . $faq->page);

        return back()->with('success', 'FAQ updated successfully.');
    }

    public function destroy($id)
    {
        $faq = Faq::findOrFail($id);
        $page = $faq->page;
        $faq->delete();

        // Clear caches
        Cache::forget('home_faqs');
        Cache::forget('faqs_' . $page);

        return back()->with('success', 'FAQ deleted successfully.');
    }
}
