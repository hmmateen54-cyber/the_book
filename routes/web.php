<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\UserController;
use App\Models\Book;
use App\Models\BookOrder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
 */

Route::get("/add_author", [AdminController::class, 'add_author']);
Route::get("/all_authors", [AdminController::class, 'all_authors']);
Route::get("/all_books_admin", [AdminController::class, 'all_books']);
Route::get("/all_users", [AdminController::class, 'all_users']);
Route::post("/upload_author", [AdminController::class, 'upload_author']);
Route::post("/update_user/{id}", [AdminController::class, 'update_user']);
Route::get("/edit_user/{id}", [AdminController::class, 'edit_user']);
Route::get("/delete_user/{id}", [AdminController::class, 'delete_user']);
Route::get("/all_pending_req", [AdminController::class, 'all_pending_req']);
Route::get("/all_approved_req", [AdminController::class, 'all_approved_req']);
Route::get("/all_cancelled_req", [AdminController::class, 'all_cancelled_req']);
Route::get("/app_req/{id}", [AdminController::class, 'app_req']);
Route::get("/can_req/{id}", [AdminController::class, 'can_req']);

Route::get("/add_book", [AuthorController::class, 'add_book']);
Route::get("/all_books", [AuthorController::class, 'all_books']);
Route::post("/upload_book", [AuthorController::class, 'upload_book']);

Route::get("/request_book/{id}", [UserController::class, 'request_book']);

Route::get('/', function () {
    $books = Book::all();
    $br = BookOrder::all();
    return view('users.index', compact('books', 'br'));
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        if (Auth::id()) {
            if (Auth::User()->usertype == "0") {
                $books = Book::all();
                $br = BookOrder::all();
                return view('users.index', compact('books', 'br'));
            } else if (Auth::User()->usertype == "1") {
                return view('author.index');
            } else {
                return view('admin.index');
            }
        } else {
            return redirect()->back();
        }
    })->name('dashboard')->middleware('auth', 'verified');
});
