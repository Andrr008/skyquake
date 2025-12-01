<?php

use App\Http\Controllers\GempaController;
use App\Http\Controllers\AuthController;  
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\Group;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::middleware('guest')->group(function(){
    Route::get('/', function () {
        return view('home');})->name('home');

    Route::get('/login', function () {
        return view('login');})->name('login');
    Route::post('login', [AuthController::class, 'loginUser'])->name('userLogin');
    
    Route::get('/registrasi', function () {
        return view('registrasi');})->name('registrasi');
    Route::post('register/user', [AuthController::class, 'registrasi'])->name('userRegist');

    Route::get('/admin/login', function () {
        return view('admin.login');})->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'loginAdmin'])->name('adminLogin');
    
    
});

Route::middleware('auth')->group(function(){
    Route::get('/dashboard', function () {
        return view('dashboard');})->name('dashboard');

    Route::get('/profile', function () {
        return view('profil');})->name('profil');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::delete('destroy', [UserController::class, 'destroy'])->name('destroy');
    Route::put('update', [UserController::class, 'update'])->name('update');

    Route::get('/cuaca', function () {
        return view('cuaca');})->name('cuaca');
        
    Route::get('/gempa/dirasakan', function () {
        return view('gempa.gempaDirasakan');})->name('gempaDirasakan');
            
    Route::get('/gempa/5+mag', function () {
        return view('gempa.gempalimaMagnitude');})->name('gempalimaMagnitude');
        
    Route::get('/gempa/terbaru', function () {
        return view('gempa.gempaTerbaru');})->name('gempaTerbaru');

    Route::get('api/gempa/dirasakan/', [GempaController::class, 'gempaDirasakan'])->name('api.gempa.dirasakan');
    Route::get('api/gempa/terbaru/', [GempaController::class, 'gempaTerbaru'])->name('api.gempa.terbaru');
    Route::get('api/gempa/limamagnitude/', [GempaController::class, 'gempalimaplusMag'])->name('api.gempa.limamagnitude');

    Route::get('api/posts', [PostController::class, 'index'])->name('api.posts');
});

Route::middleware('admin')->group(function(){
    Route::get('/admin', function(){
        return view('admin.dashboard');
    })->name('admin.dashboard');
    Route::get('/admin/post', function(){
        return view('admin.post');
    })->name('admin.post');
    Route::get('/admin/game', function(){
        return view('admin.game');
    })->name('admin.game');

    Route::delete('api/posts/{id}', [PostController::class, 'destroy'])->name('post.destroy');
    Route::post('api/posts', [PostController::class, 'store'])->name('post.store');
    // Route::post('logout', [AuthController::class, 'logout'])->name('logout');

});




