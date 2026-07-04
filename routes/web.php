<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\DigitalMarketingController;
use App\Http\Controllers\Frontend\ArtificialIntelligenceController;
use App\Http\Controllers\Frontend\SoftwareDevelopmentController;
use App\Http\Controllers\Frontend\BlogController;

/*
|--------------------------------------------------------------------------
| ADMIN Class
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminHomeController;
use App\Http\Controllers\Admin\AdminServiceController;
use App\Http\Controllers\Admin\AdminContactController;
use App\Http\Controllers\Admin\AdminSeoMetaTagController;
use App\Http\Controllers\Admin\AdminBlogController;
use App\Http\Controllers\Admin\AdminSubscribeController;
use App\Http\Controllers\Admin\AdminFaqController;


// FRONTEND ROUTES
Route::get('/', [HomeController::class, 'home']);
Route::get('digital-marketing', [DigitalMarketingController::class, 'digitalmarketing'])->name('digital-marketing');
Route::get('artificial-intelligence', [ArtificialIntelligenceController::class, 'artificialintelligence'])->name('artificial-intelligence');
Route::get('software-development', [SoftwareDevelopmentController::class, 'softwaredevelopment'])->name('software-development');
Route::get('contact', [ContactController::class, 'contact'])->name('contact');
Route::post('contact', [ContactController::class, 'store'])->name('contact.store');

/* Route::view('about', 'about'); According to  Sir Hadi  */

Route::view('/about', 'frontend.about')->name('about');
Route::view('/search-engine-optimization', 'frontend.search-engine-optimization')->name('search-engine-optimization');
Route::view('/social-media-marketing', 'frontend.social-media-marketing')->name('social-media-marketing');
Route::view('/search-engine-marketing', 'frontend.search-engine-marketing')->name('search-engine-marketing');
Route::view('/google-ads', 'frontend.google-ads')->name('google-ads');
Route::view('/social-media', 'frontend.social-media')->name('social-media');
Route::view('/machine-learning', 'frontend.machine-learning')->name('machine-learning');
Route::view('/natural-language-processing', 'frontend.natural-language-processing')->name('natural-language-processing');
Route::view('/ai-automation', 'frontend.ai-automation')->name('ai-automation');
Route::view('/web-development', 'frontend.web-development')->name('web-development');
Route::view('/mobile-apps', 'frontend.mobile-apps')->name('mobile-apps');
Route::view('/custom-software', 'frontend.custom-software')->name('custom-software');
Route::view('/ui-ux-design', 'frontend.ui-ux-design')->name('ui-ux-design');
Route::view('/portfolio', 'frontend.portfolio')->name('portfolio');

/* Day Two  */
Route::view('/business-mobility', 'frontend.business-mobility')->name('business-mobility');
Route::view('/ecommerce-web-development', 'frontend.e-commerce')->name('ecommerce-web-development');
Route::view('/healthcare', 'frontend.healthcare')->name('healthcare');
Route::view('/education-software-development', 'frontend.education')->name('education-software-development');
Route::view('/supply-chain-software-solutions', 'frontend.supply-chain')->name('supply-chain-software-solutions');
Route::view('/automotive', 'frontend.automotive')->name('automotive');
Route::view('/fintech-app-development', 'frontend.fintech')->name('fintech-app-development');
Route::view('/travel', 'frontend.travel')->name('travel');
Route::view('/professional-services-digital-solutions', 'frontend.professional-service')->name('professional-services-digital-solutions');
Route::view('/privacy-policy', 'frontend.privacy-policy')->name('privacy-policy');
Route::view('/terms-conditions', 'frontend.terms-conditions')->name('terms-conditions');
Route::view('/careers', 'frontend.careers')->name('careers');

Route::get('/blog', [BlogController::class, 'index'])
    ->name('blogs.index');

Route::get('/blog/category/{category}', [BlogController::class, 'index'])
    ->name('blogs.category');

Route::get('/blog/{slug}', [BlogController::class, 'show'])
    ->name('blogs.show');

    // Newsletter subscribe
Route::post('/blog', [BlogController::class, 'store'])
    ->name('subscribe.store');    

// Fallback route to serve uploaded storage files (crucial for cPanel hosting where symlinks might be broken/disabled)
Route::get('/storage/{path}', function ($path) {
    if (str_contains($path, '..')) {
        abort(404);
    }
    
    $filePath = 'public/' . $path;
    
    if (!Illuminate\Support\Facades\Storage::exists($filePath)) {
        abort(404);
    }
    
    $file = Illuminate\Support\Facades\Storage::get($filePath);
    $type = Illuminate\Support\Facades\Storage::mimeType($filePath);
    
    return response($file, 200)
        ->header('Content-Type', $type)
        ->header('Cache-Control', 'public, max-age=31536000');
})->where('path', '.*')->name('storage.fallback');


/*
Route::get('/blogs', [BlogController::class, 'index']);
Route::get('/blog/{slug}', [BlogController::class, 'show']);  */

/*
|--------------------------------------------------------------------------
| ADMIN PANEL ROUTES (PROTECTED)
|--------------------------------------------------------------------------
*/

// Show login form
Route::get('/admin/login', [LoginController::class, 'showLoginForm'])->name('login');

// Handle login
Route::post('/admin/login', [LoginController::class, 'login'])->name('admin.login.submit');

Route::middleware('auth')->prefix('admin')->group(function () {  

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('admin.logout');

    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    // Admin Home Page
    Route::get('/home', [AdminHomeController::class, 'index'])
        ->name('admin.home.index');

    // Store / Update
    Route::post('/home/store', [AdminHomeController::class, 'store'])
        ->name('admin.home.store');

    //   All Services Home Page
    Route::get('/services', [AdminServiceController::class, 'edit'])
        ->name('admin.services.index');

    Route::post('/services/digital', [AdminServiceController::class, 'updateDigital'])
        ->name('admin.services.digital');

    Route::post('/services/ai', [AdminServiceController::class, 'updateAI'])
        ->name('admin.services.ai');

    Route::post('/services/software', [AdminServiceController::class, 'updateSoftware'])
        ->name('admin.services.software');    

    Route::get('/contacts', [AdminContactController::class, 'index'])
        ->name('admin.contacts.index');

    Route::get('/contacts/{id}', [AdminContactController::class, 'show'])
        ->name('admin.contacts.show');

    Route::post('/contacts/{id}/status', [AdminContactController::class, 'updateStatus'])
        ->name('admin.contacts.status');

    Route::delete('/contacts/{id}', [AdminContactController::class, 'destroy'])
    ->name('admin.contacts.delete');    

    Route::get('/meta', [AdminSeoMetaTagController::class, 'index'])->name('seo-meta-tags.index');
    Route::post('/meta', [AdminSeoMetaTagController::class, 'store'])->name('seo-meta-tags.store');
    Route::put('/meta/update/{id}', [AdminSeoMetaTagController::class, 'update'])->name('seo-meta-tags.update');
    Route::delete('/meta/delete/{id}', [AdminSeoMetaTagController::class, 'destroy'])->name('seo-meta-tags.delete');


    Route::get('/blogs', [AdminBlogController::class, 'index'])
        ->name('admin.blogs.index');

    Route::get('/blogs/create', [AdminBlogController::class, 'create'])
        ->name('admin.blogs.create');

    Route::post('/blogs', [AdminBlogController::class, 'store'])
        ->name('admin.blogs.store');

    Route::get('/blogs/{id}/edit', [AdminBlogController::class, 'edit'])
        ->name('admin.blogs.edit');

    Route::put('/blogs/{id}', [AdminBlogController::class, 'update'])
        ->name('admin.blogs.update');

    Route::delete('/blogs/{id}', [AdminBlogController::class, 'destroy'])
        ->name('admin.blogs.destroy');

    
    Route::get('/subscribers', [AdminSubscribeController::class, 'index'])
        ->name('admin.subscribers');

    Route::delete('/subscribers/{id}', [AdminSubscribeController::class, 'destroy'])
        ->name('admin.subscribers.delete');    

    Route::post('faqs/schema', [AdminFaqController::class, 'updateSchema'])->name('faqs.schema.update');
    Route::resource('faqs', AdminFaqController::class)->except(['create', 'show', 'edit']);

});
