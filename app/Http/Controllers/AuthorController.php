<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class AuthorController extends Controller
{
    public function add_book(){
        if(Auth::id()){
            if (Auth::User()->usertype == "1") {
                return view('author.add_book');
            }else{
                return redirect()->back();
            }
        }else{
            return redirect()->back();
        }
    }

    public function upload_book(Request $request){
        if(Auth::id()){
            if (Auth::User()->usertype == "1") {
                $book = new Book();
            
                $image = $request->b_image;
                $imagename = time().'.'.$image->getClientOriginalExtension();
                $request->b_image->move('bookimage' , $imagename);
                $book->b_image = $imagename;
    
                $file = $request->b_file;
                $filename = time().'.'.$file->getClientOriginalExtension();
                $request->b_file->move('bookfile' , $filename);
                $book->b_file = $filename;
    
                $book->b_title = $request->b_title;
                $book->b_desc = $request->b_desc;
                $book->price = $request->b_price;
                $book->b_author = Auth::User()->name;
                $book->save();
                return redirect()->back();
            }else{
                return redirect()->back();
            }
        }else{
            return redirect()->back();
        }
    }

    public function all_books(){
        if(Auth::id()){
            if (Auth::User()->usertype == "1") {
            
                // $books = Book::all();
                $books = Book::where('b_author' , Auth::User()->name)->get();
                return view('author.all_books' , compact('books'));
            }else{
                return redirect()->back();
            } 
        }else{
            return redirect()->back();
        }
    }
}
