<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect()->route('admin.dashboard');
});


Route::controller(\App\Http\Controllers\FrontendController::class)->group(function () {
    /*Route::get('/', 'index');
    Route::get('home', 'index')->name('home');
    Route::get('services/{id?}', 'services')->name('services');
    Route::get('management/{id?}', 'management')->name('management');
    Route::get('contact-us', 'contactUs')->name('contactUs');
    Route::get('about-us', 'aboutUs')->name('aboutUs');
    Route::get('testimonial/{id?}', 'testimonial')->name('testimonial');
    Route::post('user-feedback', 'userFeedback')->name('userFeedback');
    Route::post('news-letter', 'newsLetterPost')->name('newsLetterPost');*/
});

// Route::controller(\App\Http\Controllers\CustomerController::class)->group(function () {
//     Route::get('/', 'index');
//     Route::match(['post', 'get'], 'customer-import', 'customerImport')->name('customerImport');
//     Route::match(['post', 'get'], 'event-import', 'eventImport')->name('eventImport');
//     Route::match(['post', 'get'], 'customer-list', 'customerList')->name('customerList');
// });


Route::get('{route1?}/{route2?}/{route3?}/{route4?}', function () {
    return abort('404');
});


Route::get('clear', function () {
    \Artisan::call('view:clear');
    \Artisan::call('route:clear');
    \Artisan::call('config:clear');
    \Artisan::call('cache:clear');

    echo "clear";
});
