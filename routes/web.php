<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ResumeController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\ContactController;

use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});


Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth']], function () {

    Route::get('dashboard/resumes', [ResumeController::class, 'index'])->name('resumes.index');
    Route::get('dashboard/resumes/create', [ResumeController::class, 'create'])->name('resumes.create');
    Route::post('dashboard/resumes/store', [ResumeController::class, 'store'])->name('resumes.store');
    Route::get('dashboard/resumes/edit/{resume}', [ResumeController::class, 'edit'])->name('resumes.edit');
    Route::get('dashboard/resumes/show/{resume}', [ResumeController::class, 'show'])->name('resumes.show');
    Route::put('dashboard/resumes/update/{resume}', [ResumeController::class, 'update'])->name('resumes.update');
    Route::delete('dashboard/resumes/delete/{resume}', [ResumeController::class, 'destroy'])->name('resumes.destroy');


    Route::get('dashboard/projects',[ProjectController::class,'index'])->name('projects.index');
    Route::get('dashboard/projects/create',[ProjectController::class,'create'])->name('projects.create');
    Route::post('dashboard/projects/store',[ProjectController::class,'store'])->name('projects.store');
    Route::get('dashboard/projects/edit/{project}',[ProjectController::class,'edit'])->name('projects.edit');
    Route::get('dashboard/projects/show/{project}',[ProjectController::class,'show'])->name('projects.show');
    Route::put('dashboard/projects/update/{project}',[ProjectController::class,'update'])->name('projects.update');
    Route::delete('dashboard/projects/delete/{project}',[ProjectController::class,'destroy'])->name('projects.destroy');
    Route::post('dashboard/projects/{project}/delete-image', [ProjectController::class, 'deleteImage'])
     ->name('projects.delete_image');

    Route::get('dashboard/services',[ServiceController::class,'index'])->name('services.index');
    Route::get('dashboard/services/create',[ServiceController::class,'create'])->name('services.create');
    Route::post('dashboard/services/store',[ServiceController::class,'store'])->name('services.store');
    Route::get('dashboard/services/edit/{service}',[ServiceController::class,'edit'])->name('services.edit');
    Route::get('dashboard/services/show/{service}',[ServiceController::class,'show'])->name('services.show');
    Route::put('dashboard/services/update/{service}',[ServiceController::class,'update'])->name('services.update');
    Route::delete('dashboard/services/delete/{service}',[ServiceController::class,'destroy'])->name('services.destroy');


    Route::get('dashboard/blogs',[BlogController::class,'index'])->name('blogs.index');
    Route::get('dashboard/blogs/create',[BlogController::class,'create'])->name('blogs.create');
    Route::post('dashboard/blogs/store',[BlogController::class,'store'])->name('blogs.store');
    Route::get('dashboard/blogs/edit/{blog}',[BlogController::class,'edit'])->name('blogs.edit');
    Route::get('dashboard/blogs/show/{blog}',[BlogController::class,'show'])->name('blogs.show');
    Route::put('dashboard/blogs/update/{blog}',[BlogController::class,'update'])->name('blogs.update');
    Route::delete('dashboard/blogs/delete/{blog}',[BlogController::class,'destroy'])->name('blogs.destroy');


    Route::get('dashboard/contacts',[ContactController::class,'index'])->name('contacts.index');
    Route::get('dashboard/contacts/create',[ContactController::class,'create'])->name('contacts.create');
    Route::post('dashboard/contacts/store',[ContactController::class,'store'])->name('contacts.store');
    Route::get('dashboard/contacts/edit/{contact}',[ContactController::class,'edit'])->name('contacts.edit');
        Route::get('dashboard/contacts/show/{contact}',[ContactController::class,'show'])->name('contacts.show');
    Route::put('dashboard/contacts/update/{contact}',[ContactController::class,'update'])->name('contacts.update');
    Route::delete('dashboard/contacts/delete/{contact}',[ContactController::class,'destroy'])->name('contacts.destroy');



});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
