<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\featureController;
use App\Http\Controllers\messageController;
use App\Http\Controllers\subscriberController;
use App\Http\Controllers\testmonialsController;
use App\Http\Controllers\settingController;
use App\Http\Controllers\frontController;
use Illuminate\Support\Facades\Route;




Route::name('front.')->controller(frontcontroller::class)->group(function(){
    Route::post('/subscriber/store', 'subscriber')->name('subscriber');
    route::get('/','index')->name('index');
     route::get('/about','about')->name('about');
     route::get('/service','service')->name('service');
     route::get('/contact','contact')->name('contact');


});
// Route::get('/', function () {
//     return view('front.index');
// });
Route::name('admin.')->prefix(LaravelLocalization::setLocale().'/admin')->
middleware( [ 'localeSessionRedirect', 'localizationRedirect', 'localeViewPath' ]
)->group(function(){
    Route::middleware('auth')->group(function(){
    Route::view('/','admin.index')->name('index');
    
    Route::controller(ServiceController::class)->group(function(){
         Route::resource('services', ServiceController::class);

    });
        Route::controller(featureController::class)->group(function(){
         Route::resource('features', featureController::class);

    });
      Route::controller(messageController::class)->group(function(){
         Route::resource('messages', messageController::class)->only(['index','destroy','show']);
   


    });
      Route::controller(subscriberController::class)->group(function(){
         Route::resource('subscribers', subscriberController::class)->only(['index','destroy']);

       });
         Route::controller(TestmonialsController::class)->group(function(){
         Route::resource('testmonials', TestmonialsController::class);
   


    });

        Route::controller(SettingController::class)->group(function(){
         Route::resource('setting', SettingController::class)->only('index','update');
   


    });



    Route::view('/login','admin.auth.login')->name('login');

    });
  
    require __DIR__.'/auth.php';

});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });


