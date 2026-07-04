<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\Subscribe;
use Illuminate\Support\Facades\Cache;


class BlogController extends Controller
{
    //

   /**
     * Show all blogs (Frontend)
     */
    public function index(\Illuminate\Http\Request $request, $category = null)
{
    if ($request->filled('category')) {
        $queryParams = $request->except('category');
        return redirect()->route('blogs.category', array_merge(['category' => $request->query('category')], $queryParams), 301);
    }

    $page = $request->query('page', 1);

    $categoryMap = [
        'artificial-intelligence' => 'Artificial Intelligence',
        'digital-marketing' => 'Digital Marketing',
        'software-development' => 'Software Development'
    ];

    $dbCategory = isset($categoryMap[$category]) ? $categoryMap[$category] : null;

    $cacheKey = $dbCategory ? "blogs_category_" . str_replace(' ', '_', strtolower($dbCategory)) . "_page_{$page}" : "blogs_page_{$page}";

    $blogs = Cache::remember($cacheKey, 3600, function () use ($dbCategory) {
        $query = Blog::where('status', 1)->latest();
        if ($dbCategory) {
            $query->where('category', $dbCategory);
        }
        return $query->paginate(6);
    });

    return view('frontend.blogs.index', compact('blogs', 'category', 'dbCategory'));
}

    /**
     * Show single blog detail
     */
public function show($slug)
{
    $blog = Cache::remember("blog_slug_{$slug}", 3600, function () use ($slug) {
        return Blog::where('slug', $slug)->firstOrFail();
    });

    return view('frontend.blogs.show', compact('blog'));
}

 /**
     * Subscribe newsletter (SAVE EMAIL)
     */

   public function store(Request $request)
{
    $request->validate([
        'email' => 'required|email',
    ]);

    $subscriber = Subscribe::where('email', $request->email)->first();

    if ($subscriber) {
        return back()->with('error', 'This email is already subscribed!');
    }

    Subscribe::create([
        'email' => $request->email,
    ]);

    return back()->with('success', 'Subscribed Successfully!');
}

}
