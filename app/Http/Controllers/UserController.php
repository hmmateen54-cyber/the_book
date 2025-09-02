<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookOrder;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function request_book($id){
        $book = Book::find($id);
        $book_order = new BookOrder();
        $book_order->userId = Auth::User()->id;
        $book_order->username = Auth::User()->name;
        $book_order->book_id = $book->id;
        $book_order->book_price = $book->price;
        $book_order->book_author = $book->b_author;
        $book_order->save();
        return redirect()->back()->with('success', 'Book requested successfully');
    }
}
