<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\AttachmentController;
use App\Models\Note;
use App\Models\Category;
use App\Models\Tag;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {

    $user = auth()->user();

    $totalNotes = $user->notes()->count();
    $totalCategories = $user->categories()->count();
    $totalTags = $user->tags()->count();

    $totalFavorites = $user->notes()
        ->where('is_favorite', true)
        ->count();

    $recentNotes = $user->notes()
        ->latest()
        ->take(5)
        ->get();

    return view('dashboard', compact(
        'totalNotes',
        'totalCategories',
        'totalTags',
        'totalFavorites',
        'recentNotes'
    ));

})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    Route::patch('/users/{user}/activate', [AdminController::class, 'activate'])->name('users.activate');
    Route::patch('/users/{user}/deactivate', [AdminController::class, 'deactivate'])->name('users.deactivate');
    Route::get('/users/{user}/edit', [AdminController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [AdminController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [AdminController::class, 'destroy'])->name('users.destroy');
    });

require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {

    Route::resource('notes', NoteController::class);

    Route::get('/categories', [CategoryController::class, 'index'])
        ->name('categories.index');

    Route::post('/categories', [CategoryController::class, 'store'])
        ->name('categories.store');

    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])
        ->name('categories.destroy');

    Route::get('/tags', [TagController::class, 'index'])
        ->name('tags.index');

    Route::post('/tags', [TagController::class, 'store'])
        ->name('tags.store');

    Route::delete('/tags/{tag}', [TagController::class, 'destroy'])
        ->name('tags.destroy');

    Route::post('/notes/{note}/attachments', [AttachmentController::class, 'store'])
        ->name('attachments.store');

    Route::delete('/attachments/{attachment}', [AttachmentController::class, 'destroy'])
        ->name('attachments.destroy');
    
    Route::get('/attachments/{attachment}/download', [AttachmentController::class, 'download'])
        ->name('attachments.download');

});