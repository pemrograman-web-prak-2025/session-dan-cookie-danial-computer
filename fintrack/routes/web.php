<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;

// --- Welcome Page ---
Route::get('/', function () { return view('welcome'); })->name('welcome');

// --- Auth Routes ---
Route::get('/login', [AuthController::class,'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class,'login'])->name('login.submit');

Route::get('/register', [AuthController::class,'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class,'register'])->name('register.submit');

Route::post('/logout', [AuthController::class,'logout'])->name('logout')->middleware('auth');

// --- User Routes ---
Route::middleware('auth')->group(function(){
    Route::get('/dashboard', [UserController::class,'dashboard'])->name('dashboard');

   // Transaksi
    Route::get('/transactions', [UserController::class,'viewTransactions'])->name('transactions.view');
    Route::post('/transaction/add', [UserController::class,'addTransaction'])->name('transaction.add');
    Route::delete('/transaction/{id}', [UserController::class,'deleteTransaction'])->name('transaction.delete');

    // Wishlist
    Route::get('/wishlists', [UserController::class,'viewWishlists'])->name('wishlists.view');
    Route::post('/wishlist/add', [UserController::class,'addWishlist'])->name('wishlist.add');
    Route::patch('/wishlist/{id}', [UserController::class,'updateWishlist'])->name('wishlist.update');
    Route::delete('/wishlist/{id}', [UserController::class,'deleteWishlist'])->name('wishlist.delete');

    // Feedback
    Route::get('/feedbacks', [UserController::class,'viewFeedbacks'])->name('feedbacks.view');
    Route::post('/feedback/add', [UserController::class,'sendFeedback'])->name('feedback.add');
    Route::delete('/feedback/{id}', [UserController::class,'deleteFeedback'])->name('feedback.delete');
});

// --- Admin Routes ---
Route::middleware(['auth', 'admin'])->group(function(){
    Route::get('/admin', [AdminController::class,'dashboard'])->name('admin.dash');
    Route::post('/admin/user/block', [AdminController::class,'blockUser'])->name('admin.user.block');
    Route::post('/admin/user/delete', [AdminController::class,'deleteUser'])->name('admin.user.delete');
    Route::post('/admin/feedback/reply', [AdminController::class,'replyFeedback'])->name('admin.feedback.reply');
});

