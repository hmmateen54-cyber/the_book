<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookOrder;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function add_author()
    {
        if(Auth::id()){
            if (Auth::User()->usertype == "2") {
                return view("admin.add_author");
            } else {
                return redirect()->back();
            }
        }else{
            return redirect()->back();
        }
        

    }

    public function upload_author(Request $request)
    {
        if(Auth::id()){
            if (Auth::User()->usertype == "2") {
                $author = new User();
                $image = $request->image;
                $imagename = time() . '.' . $image->getClientOriginalExtension();
                $request->image->move('authorimage', $imagename);
                $author->image = $imagename;
    
                $author->name = $request->author_name;
                $author->email = $request->author_email;
                $author->phone = $request->author_phone;
                $author->address = $request->address;
                $author->password = bcrypt('Wellcom3');
                $author->usertype = "1";
                $author->save();
                return redirect()->back();
            }else {
                return redirect()->back();
            }
        }else{
            return redirect()->back();
        }
    }

    public function all_authors()
    {
        if(Auth::id()){
            if (Auth::User()->usertype == "2") {
                // $authors = User::all();
                $authors = User::where('usertype', "1")->get();
                return view("admin.all_authors", compact('authors'));
            }else {
                return redirect()->back();
            }
        }else{
            return redirect()->back();
        }
    }

    public function all_books()
    {
        if(Auth::id()){
            if (Auth::User()->usertype == "2") {
                $books = Book::all();
                return view("admin.all_books", compact('books'));
            }else {
                return redirect()->back();
            }
        }else{
            return redirect()->back();
        }
    }

    public function all_users()
    {
        if(Auth::id()){
            if (Auth::User()->usertype == "2") {
                $users = User::paginate(4);
                return view("admin.all_users", compact('users'));
            }else {
                return redirect()->back();
            }
        }else{
            return redirect()->back();
        }
    }

    public function edit_user($id)
    {
        if(Auth::id()){
            if (Auth::User()->usertype == "2") {
                $user = User::find($id);
                return view('admin.edit_user', compact('user'));
            } else {
                return redirect()->back();
            }
        }else{
            return redirect()->back();
        }
        
    }

    public function delete_user($id)
    {
        if(Auth::id()){
            if(Auth::User()->usertype == "2") {
                $user = User::find($id)->delete();
                return redirect()->back();
            }else {
                return redirect()->back();
            }
        }else{
            return redirect()->back(); 
        }
    }

    public function update_user(Request $request, $id)
    {
        if(Auth::id()){
            if(Auth::User()->usertype == "2") {
                $user = User::find($id);
                $image = $request->image;
                $imagename = time() . '.' . $image->getClientOriginalExtension();
                $request->image->move('authorimage', $imagename);
                $user->image = $imagename;
    
                $user->name = $request->user_name;
                $user->phone = $request->user_phone;
                $user->address = $request->address;
                $user->save();
                return redirect('/all_users');
            }else {
                return redirect()->back();
            }
        }else{
            return redirect()->back();
        }
    }

    public function all_cancelled_req(){
        if(Auth::id()){
            if(Auth::User()->usertype == "2") {
                $books_req = BookOrder::where('req_status' , 'Canceled')->get();
                return view('admin.all_cancelled_req' , compact('books_req'));
            }else{
                return redirect()->back();
            }
        }else{
            return redirect()->back();
        }
    }

    public function all_approved_req(){
        if(Auth::id()){
            if(Auth::User()->usertype == "2") {
                $books_req = BookOrder::where('req_status' , 'Approved')->get();
                return view('admin.all_approved_req' , compact('books_req'));
            }else{
                return redirect()->back();
            }
        }else{
            return redirect()->back();
        }
    }

    public function all_pending_req(){
        if(Auth::id()){
            if(Auth::User()->usertype == "2") {
                $books_req = BookOrder::where('req_status' , 'Pending')->get();
                return view('admin.all_pending_req' , compact('books_req'));
            }else{
                return redirect()->back();
            }
        }else{
            return redirect()->back();
        }
    }

    public function app_req($id){
        if(Auth::id()){
            if(Auth::User()->usertype == "2") {
                $books_req = BookOrder::find($id); 
                $books_req->req_status = "Approved";
                $books_req->save();
                return redirect()->back();
            }else{
                return redirect()->back();
            }
        }else{
            return redirect()->back();
        }
    }

    public function can_req($id){
        if(Auth::id()){
            if(Auth::User()->usertype == "2") {
                $books_req = BookOrder::find($id); 
                $books_req->req_status = "Canceled";
                $books_req->save();
                return redirect()->back();
            }else{
                return redirect()->back();
            }
        }else{
            return redirect()->back();
        }
    }

}
