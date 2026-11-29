<?php

use App\Models\Book;
use App\Models\Member;
use App\Models\Borrowing;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/categories', function () {
    return view('categories.index');
});

Route::get('/books', function () {
    return view('books.index');
});

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $totalBooks = Book::count();
    $totalStock = Book::sum('stock');
    $totalMembers = Member::count();
    $activeBorrowings = Borrowing::where('status', 'borrowed')->count();

    return view('dashboard', compact(
        'totalBooks',
        'totalStock',
        'totalMembers',
        'activeBorrowings'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/borrowings', [BorrowingController::class, 'index'])->name('borrowings.index');
    Route::get('/borrowings/create', [BorrowingController::class, 'create'])->name('borrowings.create');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/borrowings/{borrowing}/return', [BorrowingController::class, 'returnBook'])->name('borrowings.return');
    Route::post('/borrowings', [BorrowingController::class, 'store'])->name('borrowings.store');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('members', MemberController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('books', BookController::class);

    Route::middleware(['role:admin'])->group(function () {
        Route::resource('users', UserController::class);
    });
});

require __DIR__.'/auth.php';