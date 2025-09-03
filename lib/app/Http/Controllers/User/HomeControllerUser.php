<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Category;
use App\Models\Comment;
class HomeControllerUser extends Controller

{
    //
    public function getHome()
    {
        $data['product'] = Product::with('category', 'images')->paginate(8);
        $data['news'] = Product::with(['category', 'images'])->orderBy('id', 'desc')->paginate(8);
        $data['categories'] = Category::all();
        return view('frontend.home',$data);
    }
    public function getLogoutt()
    {
        Auth::logout();
        return redirect()->intended('/');//chuyen trang
    }
    public function getDetails($id)
    {
        $data['product'] = Product::with('images')->where('id', $id)->firstOrFail();
        $data['categories'] = Category::all();
        $data['comments'] = Comment::where('com_product',$id)->get();
        return view('frontend.details',$data);
    }
    public function getCategory($id)
    {
        $data['catea'] = Category::all();
        $data['cateName'] = Category::find($id);
        $data['items'] = Product::where('cate_id',$id)->orderBy('id','desc')->paginate(8);
        $data['product'] = Product::with('category', 'images')->get();
        return view('frontend.category',$data);
    }
    public function postComment(Request $request,$id)
    {
        $comment = new Comment();

        $comment->email = $request->email;
        $comment->content = $request->content;
        $comment->com_product = $id;
        $comment->save();
        return back();
    }
}
