<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ChefController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DishController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\FeatureController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MainfeatureController;
use App\Http\Controllers\TestinomialController;
use App\Http\Middleware\IsAdmin;
use App\Models\About;
use App\Models\Category;
use App\Models\Chef;
use App\Models\Contact;
use App\Models\Event;
use App\Models\Feature;
use App\Models\Gallery;
use App\Models\Home;
use App\Models\Mainfeature;
use App\Models\Testinomial;
use Illuminate\Support\Facades\Route;

Route::get('/adminlogin', function() {
    return view('login');
})->name('login');

Route::post('/login',[AdminController::class, 'login'])->name('loginMatch');

Route::middleware(['isAdmin'])->group(function() {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboardPage'])->name('dashboard');
});

Route::post('/adminlogout',[AdminController::class, 'logout'])->name('logout');

Route::middleware(['isAdmin'])->group(function () {
    Route::get('/admin/api/about', [AboutController::class, 'index'])->name('admin.about');
    Route::put('/admin/api/about/{id}', [AboutController::class, 'update']);
});


Route::middleware(['isAdmin'])->group(function () {
    Route::get('/admin/about', function () {
        return view('admin.pages.about');
    })->name('admin.about.page');
});


//user side 
Route::get('/', function () {
    $aboutData = About::first();
    $categories = Category::all();
    $testinomials = Testinomial::all();
    $chefs = Chef::all();
    $events = Event::all();
    $gallery = Gallery::all();
    $contact = Contact::first();
    $features = Feature::all();
    $mainfeatures = Mainfeature::all();
    $homes = Home::first();
    return view('welcome', compact('aboutData', 'categories','testinomials','chefs','events','gallery','contact','features','mainfeatures','homes'));
})->name('home');


Route::middleware(['isAdmin'])->group(function () {

    //Category
    Route::resource('category',CategoryController::class)->names('admin.menu.category');
    //Menu
    Route::resource('menu',DishController::class)->names('admin.menu.dish');
    //Testinomials
    Route::resource('testinomial', TestinomialController::class)->names('admin.testinomial');
    //Chefs
    Route::resource('chefs', ChefController::class)->names('admin.chefs');
    //Events
    Route::resource('events', EventController::class)->names('admin.events');
    //Gallery
    Route::resource('gallery', GalleryController::class)->names('admin.gallery');
    //Contact
    Route::resource('contact', ContactController::class)->names('admin.contact');
    //Features
    Route::resource('feature', FeatureController::class)->names('admin.features');
    //Main Feature
    Route::resource('mainfeature', MainfeatureController::class)->names('admin.mainfeatures');
    //Home
    Route::resource('home', HomeController::class)->names('admin.home');
    //Bookings
    Route::resource('bookings', BookingController::class)->names('admin.bookings');
    //send email
   Route::post('/admin/booking/{id}/approve', [BookingController::class, 'approve'])->name('admin.booking.approve');

    Route::post('/admin/booking/{id}/decline', [BookingController::class, 'decline'])->name('admin.booking.decline');

});

//to allow user to fill form
Route::post('/book-table', [BookingController::class, 'store'])->name('bookings.store');

