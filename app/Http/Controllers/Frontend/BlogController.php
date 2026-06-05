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
   public function index()
{
    $page = request('page', 1);

    $blogs = Cache::remember("blogs_page_{$page}", 3600, function () {
        return Blog::latest()->paginate(6);
    });

    return view('frontend.blogs.index', compact('blogs'));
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
