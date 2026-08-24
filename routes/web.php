<?php

use Illuminate\Support\Facades\Route;
use App\Models\Product;
use App\Models\Project;

use App\Http\Controllers\ContactController;
use App\Http\Controllers\CareersController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProjectController;


/*
|--------------------------------------------------------------------------
| DAMCOM Website Routes
|--------------------------------------------------------------------------
*/


// =========================================================
// HOME
// =========================================================

Route::get('/', function () {

    $products = Product::where('featured', true)
        ->latest()
        ->get();

    $projects = Project::latest()
        ->get();

    return view('home', compact('products', 'projects'));

})->name('home');


// =========================================================
// PUBLIC WEBSITE PAGES
// =========================================================


// ---------------------------------------------------------
// ABOUT
// ---------------------------------------------------------

Route::get('/about', function () {

    return view('about');

})->name('about');


// ---------------------------------------------------------
// SOLUTIONS
// ---------------------------------------------------------

Route::get('/solutions', function () {

    return view('solutions');

})->name('solutions');


// ---------------------------------------------------------
// PRODUCTS
// ---------------------------------------------------------

Route::get('/products', function () {

    return view('products');

})->name('products');


// ---------------------------------------------------------
// PROJECTS
// ---------------------------------------------------------

Route::get('/projects', function () {

    return view('projects');

})->name('projects');


// ---------------------------------------------------------
// FAQ
// ---------------------------------------------------------

Route::get('/faq', function () {

    return view('faq');

})->name('faq');


// ---------------------------------------------------------
// CONTACT
// ---------------------------------------------------------

Route::get('/contact', function () {

    return view('contact');

})->name('contact');


// Contact form submission

Route::post('/contact', [ContactController::class, 'submit'])
    ->name('contact.submit');


// ---------------------------------------------------------
// CAREERS
// ---------------------------------------------------------

Route::get('/careers', [CareersController::class, 'index'])
    ->name('careers');

Route::post('/careers', [CareersController::class, 'submit'])
    ->name('careers.submit');


// =========================================================
// ADMIN ROUTES
// =========================================================

Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {


        // -------------------------------------------------
        // DASHBOARD
        // -------------------------------------------------

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');


        // -------------------------------------------------
        // ENQUIRIES
        // -------------------------------------------------

        Route::get('/enquiries', [EnquiryController::class, 'index'])
            ->name('enquiries.index');

        Route::get('/enquiries/{enquiry}', [EnquiryController::class, 'show'])
            ->name('enquiries.show');

        Route::delete('/enquiries/{enquiry}', [EnquiryController::class, 'destroy'])
            ->name('enquiries.destroy');


        // -------------------------------------------------
        // PRODUCTS
        // -------------------------------------------------

        Route::resource('products', ProductController::class);


        // -------------------------------------------------
        // PROJECTS
        // -------------------------------------------------

        Route::resource('projects', ProjectController::class);

    });


// =========================================================
// DASHBOARD ALIAS
// =========================================================
//
// Laravel Breeze redirects users to the "dashboard" route
// after login. Keep this route so login continues to work.
//

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');


// =========================================================
// AUTHENTICATION
// =========================================================

require __DIR__.'/auth.php';