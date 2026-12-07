<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\FrontEndController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectsController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;


Route::get('/', [FrontEndController::class, 'welcome']);
Route::get('/георгиев73-оод-цялостно-стройтелство-и', [FrontEndController::class, 'about'])->name('about');
Route::get('/кратко-cv', [FrontEndController::class, 'kratkoCV'])->name('kratko-cv');
Route::get('/uslugi', [FrontEndController::class, 'services'])->name('services');
Route::get('/contact', [FrontEndController::class, 'contact'])->name('contact');


Route::get('/blog', [BlogController::class, 'blog']);
Route::get('/article/{article_slug}', [BlogController::class, 'article'])->name('blog.show');

Route::get('/legal/conditions', [FrontEndController::class, 'conditions'])->name('legal.condtions');
Route::get('/legal/privacy', [FrontEndController::class, 'terms'])->name('legal.privacy');


Route::middleware('auth')->group(function () {

    Route::prefix('/services')->group(function () {
        Route::get('/dashboard', [ServiceController::class, 'index'])->name('dashboard');
        Route::post('/create', [ServiceController::class, 'create'])->name('dashboard.services.create');
        Route::post('/update/{service}', [ServiceController::class, 'update'])->name('dashboard.services.update');
        Route::delete('/delete/{service}', [ServiceController::class, 'delete'])->name('dashboard.services.delete');
    });

    Route::prefix('/admin')->group(function () {

        /** Blog Routing */
        // Route::prefix('/blog')->group(function () {
        //     Route::get('/list', [BlogController::class, 'index'])->name('dashboard.blog.index');
        //     Route::get('/{slug}/edit', [BlogController::class, 'show'])->name('dashboard.blog.show');
        //     Route::get('/create-view', [BlogController::class, 'createBlogView'])->name('blog.create-view');

        //     Route::post('/create', [BlogController::class, 'create'])->name('dashboard.blog.create');
        //     Route::patch('/update/{blogSlug}', [BlogController::class, 'update'])->name('dashboard.blog.update');
        //     Route::delete('/delete', [BlogController::class, 'delete'])->name('dashboard.blog.delete');
        // });

        // Route::prefix('/objects')->group(function () {
        //     Route::get('/list', [ProjectsController::class, 'indexObjectsBE'])->name('dashboard.project.list');
        //     Route::get('/{name}/edit', [ProjectsController::class, 'singleObjectBE'])->name('dashboard.project.single');
        //     Route::get('/create-view', [ProjectsController::class, 'createObjectView'])->name('createObjectView');

        //     Route::post('/create-object', [ProjectsController::class, 'createObject'])->name('createObject');
        //     Route::patch('/update-object', [ProjectsController::class, 'updateObject'])->name('dashboard.project.update');
        //     Route::post('/delete-object', [ProjectsController::class, 'deleteObject'])->name('deleteObject');
        // });
    });


    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

Route::get('/{slug}', [FrontEndController::class, 'serviceShow'])->name('service.show');
