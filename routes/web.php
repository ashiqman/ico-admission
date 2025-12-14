<?php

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

//Route::get('/', function () {
//    return redirect('login');
//});


Route::get('/cleareverything', function () {
    $clearcache = Artisan::call('cache:clear');
    echo "Cache cleared<br>";

    $clearview = Artisan::call('view:clear');
    echo "View cleared<br>";

    $clearconfig = Artisan::call('config:cache');
    echo "Config cleared<br>";

    $cleardebugbar = Artisan::call('debugbar:clear');
    echo "Debug Bar cleared<br>";
});


Route::get('/clear-cache', function() {
    $exitCode = Artisan::call('cache:clear');
    // return what you want
});

Route::get('/config-cache', function() {
    $exitCode = Artisan::call('config:cache');
    return '<h1>Clear Config cleared</h1>';
});

Route::get('/dashboard', function () {
    return view('resources/views/admin/pages/admin/dashbaord.php'); 
});

Route::group(['middleware' => 'auth'], function () {
    Route::get('/profile-view/{userId?}', "UsersController@get")->name('profile');
    Route::get('/admitcard-view/{userId?}', "UsersController@getAdmitCard")->name('admitcard');


    Route::group(['middleware' => 'App\Http\Middleware\AdminMiddleware'], function () {
        Route::get('/dashboad', "SettingsController@getDashboardSetting")->name('dashboard');
        Route::get('/approve-student', "UsersController@getUsers")->name('approve-student');
        Route::get('/student-list', "UsersController@getActiveUsers")->name('student-list');
        Route::get('/active-student-profile-list', "UsersController@getActiveUsersProfileView")->name('active-student-profile-list');
        Route::get('/admitcard-list', "UsersController@getAdmitCards")->name('admit-list');
        Route::get('/change-status', "UsersController@changeStatus");
        Route::get('/admitcard-settings', "SettingsController@getAdmitCardSetting");
        Route::post('/admitcard-settings/submit', "SettingsController@postAdmitCardSetting")->name('setting-submit');
        Route::get('/user-delete/{id}', "UsersController@destroy");
    });
});

// Student
// Route::get('admitcard-view', function () {
//     return view('admin.pages.student.admitcard-view');
// });



//Route::get('/registration/changed', function () {
//    return view('admin.pages.registration');
//});

Auth::routes();

//Route::get('/home', 'HomeController@index')->name('home');