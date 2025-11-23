<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\GalleryController; // PUBLIC Gallery Controller
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\Admin\JurusanAdminController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\Admin\AdminNewsController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\AboutController as AdminAboutController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

// ==============================
// 🌍 PUBLIC ROUTES (Guest Access)
// ==============================

// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// ========================================
// 📸 GALLERY PUBLIC ROUTES
// ========================================
Route::prefix('gallery')->name('gallery.')->group(function () {
    // Main gallery page
    Route::get('/', [GalleryController::class, 'index'])->name('index');
    
    // Single gallery detail with interactions
    Route::get('/{gallery}', [GalleryController::class, 'show'])->name('show');
    
    // Like/Unlike gallery
    Route::post('/{gallery}/like', [GalleryController::class, 'toggleLike'])->name('like');
    
    // Comment on gallery
    Route::post('/{gallery}/comment', [GalleryController::class, 'storeComment'])->name('comment');
    
    // Track share
    Route::post('/{gallery}/share', [GalleryController::class, 'trackShare'])->name('share');
    
    // Load more comments
    Route::get('/{gallery}/comments', [GalleryController::class, 'loadComments'])->name('comments.load');
    
    // Get stats
    Route::get('/{gallery}/stats', [GalleryController::class, 'getStats'])->name('stats');
});

// ========================================
// 🗞️ NEWS PUBLIC ROUTES
// ========================================
Route::prefix('news')->name('news.')->group(function () {
    Route::get('/', [NewsController::class, 'index'])->name('index');
    Route::get('/{post}', [NewsController::class, 'show'])->name('show');
});

// ========================================
// 🏰 JURUSAN PUBLIC ROUTES
// ========================================
Route::prefix('jurusan')->name('jurusan.')->group(function () {
    Route::get('/', [JurusanController::class, 'index'])->name('index');
    Route::get('/{slug}', [JurusanController::class, 'show'])->name('show');
});

// ========================================
// ℹ️ ABOUT & SEARCH
// ========================================
Route::get('/about', [AboutController::class, 'index'])->name('about.index');
Route::get('/search', [SearchController::class, 'search'])->name('search');

// Post detail (backward compatibility)
Route::get('/post/{post}', [HomeController::class, 'show'])->name('post.show');

// ==============================
// 🔐 AUTHENTICATION ROUTES
// ==============================
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])
    ->middleware('throttle:3,1'); // maksimal 3 percobaan per menit
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ==============================
// 🛡️ ADMIN ROUTES (Protected)
// ==============================
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    // Analytics page (likes, comments, shares)
    Route::get('/analytics', [AdminController::class, 'analytics'])->name('analytics');
    Route::get('/admin-analytics', [AdminController::class, 'analytics'])->name('admin.analytics');
    // Category Management
    Route::resource('categories', CategoryController::class);

    // Post Management
    Route::resource('posts', PostController::class);

   // ========================================
// 🗞️ NEWS MANAGEMENT (Admin) - DIPERBAIKI
// ========================================
Route::prefix('news')->name('news.')->group(function () {
    Route::get('/', [AdminNewsController::class, 'index'])->name('index');
    Route::get('/create', [AdminNewsController::class, 'create'])->name('create');
    Route::post('/', [AdminNewsController::class, 'store'])->name('store');
    Route::get('/{news}/edit', [AdminNewsController::class, 'edit'])->name('edit');
    Route::put('/{news}', [AdminNewsController::class, 'update'])->name('update');
    Route::delete('/{news}', [AdminNewsController::class, 'destroy'])->name('destroy');
    
    // Bulk actions
    Route::patch('/{news}/toggle-status', [AdminNewsController::class, 'toggleStatus'])->name('toggle-status');
    Route::post('/bulk-delete', [AdminNewsController::class, 'bulkDelete'])->name('bulk-delete');
    Route::patch('/bulk-publish', [AdminNewsController::class, 'bulkPublish'])->name('bulk-publish');
    Route::patch('/bulk-draft', [AdminNewsController::class, 'bulkDraft'])->name('bulk-draft');
});

   // Alias route untuk Post (admin.post.*) agar lebih singkat dipakai di sidebar/dashboard
   Route::prefix('post')->name('post.')->group(function () {
       Route::get('/', [AdminNewsController::class, 'index'])->name('index');
       Route::get('/create', [AdminNewsController::class, 'create'])->name('create');
       Route::post('/', [AdminNewsController::class, 'store'])->name('store');
       Route::get('/{news}/edit', [AdminNewsController::class, 'edit'])->name('edit');
       Route::put('/{news}', [AdminNewsController::class, 'update'])->name('update');
       Route::delete('/{news}', [AdminNewsController::class, 'destroy'])->name('destroy');
   });

    // ========================================
    // 📸 GALLERY MANAGEMENT (Admin)
    // ========================================
    Route::resource('galleries', AdminGalleryController::class);
    
    // Additional gallery admin routes
    Route::post('/galleries/upload', [AdminGalleryController::class, 'upload'])->name('galleries.upload');
    Route::patch('/galleries/{gallery}/toggle-status', [AdminGalleryController::class, 'toggleStatus'])->name('galleries.toggle-status');
    Route::patch('/galleries/{gallery}/update-position', [AdminGalleryController::class, 'updatePosition'])->name('galleries.update-position');
    Route::get('/galleries/likes/analytics', [AdminGalleryController::class, 'likeAnalytics'])->name('galleries.like-analytics');
    Route::get('/galleries/shares/analytics', [AdminGalleryController::class, 'shareAnalytics'])->name('galleries.share-analytics');
    
    // Comment management
    Route::get('/galleries/comments/manage', [AdminGalleryController::class, 'comments'])->name('galleries.comments');
    Route::patch('/galleries/comments/{comment}/approve', [AdminGalleryController::class, 'approveComment'])->name('galleries.comments.approve');
    Route::delete('/galleries/comments/{comment}', [AdminGalleryController::class, 'deleteComment'])->name('galleries.comments.delete');

    // Jurusan Management
    Route::resource('jurusan', JurusanAdminController::class);

    // About Management
    Route::resource('about', AdminAboutController::class);
    Route::put('about/{about}/activate', [AdminAboutController::class, 'activate'])->name('about.activate');
});

// ==============================
// 🔌 API ROUTES (AJAX)
// ==============================
Route::prefix('api')->name('api.')->group(function () {
    
    // ========================================
    // 📸 PUBLIC GALLERY API (No Auth)
    // ========================================
    Route::get('/gallery/data', [GalleryController::class, 'index'])->name('gallery.data');
    Route::get('/galleries', [GalleryController::class, 'index'])->name('galleries.list');
    
    // ========================================
    // 🛡️ ADMIN API (Auth Required)
    // ========================================
    Route::middleware(['auth'])->group(function () {
        // Gallery API untuk admin
        Route::get('/admin/galleries', [AdminGalleryController::class, 'index'])->name('admin.galleries.api');
        Route::get('/admin/galleries/search', [AdminGalleryController::class, 'search'])->name('admin.galleries.search');
        
        // News API untuk admin
        Route::get('/admin/news', [AdminNewsController::class, 'apiIndex'])->name('admin.news.api');
        Route::get('/admin/news/search', [AdminNewsController::class, 'apiSearch'])->name('admin.news.search');
        Route::get('/admin/news/filter', [AdminNewsController::class, 'apiFilter'])->name('admin.news.filter');
    });
});

// ==============================
// 🔄 FALLBACK ROUTE
// ==============================
Route::fallback(function () {
    return redirect()->route('home');
});