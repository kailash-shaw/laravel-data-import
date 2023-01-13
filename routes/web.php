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

Route::get('dashboard-analytics', function () {
    return view('admin.dashboard.dashboard-analytics');
});
Route::get('dashboard-ecommerce', function () {
    return view('admin.dashboard.dashboard-analytics');
});

/***:- Admin section -:***/
Route::group(['as' => 'admin.'], function () {

    Route::group(['middleware' => 'auth:admin'], function () {

        Route::controller(\App\Http\Controllers\Admin\AdminAuthController::class)->group(function () {
            Route::get('/', 'dashboardRedirect');
            Route::match(['get', 'post'], 'update-profile', 'updateProfile')->name('updateProfile');
        });
        Route::get('dashboard', '\App\Http\Controllers\Admin\DashboardController@index')
            ->name('dashboard');

        Route::resource('cms', '\App\Http\Controllers\Admin\CmsController');
        Route::resource('site-setting', '\App\Http\Controllers\Admin\SiteSettingController');
        // Route::resource('news-letter', '\App\Http\Controllers\Admin\NewsLetterController');
        // Route::get('news-letters-user-list', '\App\Http\Controllers\Admin\NewsLetterController@newsLetterUserList')
        //     ->name('newsLetterUserList');
        // Route::post('update-user-status/{userId}', '\App\Http\Controllers\Admin\NewsLetterController@updateUserStatus')
        //     ->name('updateUserStatus');
        // Route::resource('banner', '\App\Http\Controllers\Admin\BannerController');
        // Route::resource('user-feedback', '\App\Http\Controllers\Admin\UserFeedbackController');
        // Route::resource('board-of-director', '\App\Http\Controllers\Admin\BODController');
        // Route::resource('testimonial', '\App\Http\Controllers\Admin\TestimonialController');
        // Route::resource('service', '\App\Http\Controllers\Admin\ServiceController');
        // Route::resource('category', '\App\Http\Controllers\Admin\CategoryController');
        // Route::resource('product', '\App\Http\Controllers\Admin\ProductController');
    });


    Route::controller(\App\Http\Controllers\Admin\AdminAuthController::class)->group(function () {
        Route::get('/', 'loginRedirect');
        Route::post('home', 'home')->name('home');

        Route::match(['get', 'post'], 'register', 'register')->name('register');

        Route::match(['get', 'post'], 'login', 'login')
            ->name('login')
            ->middleware('guest:admin');

        Route::match(['get', 'post'], 'change-password', 'changePassword')
            ->name('changePassword');

        Route::match(['get', 'post'], 'reset-password-link', 'resetPasswordLink')
            ->name('resetPasswordLink');

        Route::match(['get', 'post'], 'forgot-password', 'forgotPassword')->name('forgotPassword');

        Route::get('admin-logout', 'logout')->name('logout');
    });

    Route::controller(\App\Http\Controllers\CustomerController::class)->group(function () {
        // Route::get('/', 'index');
        Route::match(['post', 'get'], 'customer-import', 'customerImport')->name('customerImport');
        Route::match(['post', 'get'], 'campaign-import', 'eventImport')->name('eventImport');
        Route::match(['post', 'get'], 'update-customer-report', 'updateCustomerReport')->name('updateCustomerReport');
        Route::match(['post', 'get'], 'customer-list', 'customerList')->name('customerList');
        Route::match(['post', 'get'], 'report-list', 'customerReportList')->name('customerReportList');
        Route::match(['post', 'get'], 'download-report-list', 'downloadReportList')->name('downloadReportList');
        Route::match(['post', 'get'], 'report-bar-chart', 'reportBarChart')->name('reportBarChart');
        Route::match(['post', 'get'], 'download-report-bar-chart', 'downloadReportBarChart')->name('downloadReportBarChart');
        Route::match(['post', 'get'], 'report-pie-chart', 'reportPieChart')->name('reportPieChart');
        Route::match(['post', 'get'], 'download-report-pie-chart', 'downloadReportPieChart')->name('downloadReportPieChart');
        Route::match(['post', 'get'], 'carrier-route-list', 'carrierRoute')->name('carrierRoute');
    });
});
