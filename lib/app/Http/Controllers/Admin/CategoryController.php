<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\User;
use App\Http\Requests;
use App\Http\Requests\AddCateRequest;
use App\Http\Requests\EditCateRequest;

class CategoryController extends Controller
{
    public function getCate(Request $request)
    {
        $data['cateList'] = Category::all();
        return view('backend.category',$data);
    }
    public function postCate(AddCateRequest $request)
    {
        $category = new Category();
        $category->cate_name = $request->name;
        $category->cate_slug = Str::slug($request->name);
        $category->save();
        return back();
    }
    
    public function getEditCate(Request $request,$id)
    {
        $data['cate'] = Category::find($id);
        return view('backend.editcategory',$data);
    }
    public function getPostCate(EditCateRequest $request, $id)
    {
        $category = Category::findOrFail($id);
        $category->cate_name = $request->name;
        $category->cate_slug = Str::slug($request->name);
        $category->save();
        return redirect()->intended('admin/category');

    }
    public function getDeleteCate(Request $request,$id)
    {
        $category = Category::findOrFail($id);
        $category->delete();
        return back();
    }
}
