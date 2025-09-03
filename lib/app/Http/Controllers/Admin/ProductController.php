<?php
namespace App\Http\Controllers\Admin;
use App\Models\Image;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use GuzzleHttp\Handler\Proxy;
use Illuminate\Http\Request;
use App\Http\Requests\productEdit;
use App\Http\Requests\AddProductRequest;
class ProductController extends Controller
{
    public function getProduct(Request $request)
    {
        $data['product'] = Product::with('category', 'images')->paginate(6);
        return view('backend.product', $data);
    }
    public function getAddProduct()
    {
        $data['product'] = Product::with('category', 'images')->get();
        return view('backend.addproduct');
    }
    public function PostAddProduct(AddProductRequest $request)
    {
        try {
            $product = new Product();
            $product->name = $request->name;
            $product->price = $request->price;
            $product->description = $request->description;
            $product->cate_id = $request->cate;
            $product->quantity = $request->quantity;
            $product->status = $request->status;
            $product->cpu = $request->cpu;
            $product->ram = $request->ram;
            $product->ocung = $request->ocung;
            $product->card = $request->card;
            $product->manhinh = $request->manhinh;

            $product->save();
            if ($request->hasFile('img')) {
                $file = $request->file('img');
                $filename = time() . '_' . $file->getClientOriginalName();

                $path = public_path('layout/img/'); 
                if (!file_exists($path)) {
                    mkdir($path, 0777, true);
                }
                if ($file->move($path, $filename)) {
                    $image = new Image();
                    $image->product_id = $product->id;
                    $image->image_path = 'layout/img/' . $filename; 
                    $image->save();
                } else {
                    return redirect()->back()->with('error', 'Không thể lưu ảnh!');
                }
            }
    
            return redirect()->route('product.home')->with('success', 'Thêm sản phẩm thành công!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Lỗi: ' . $e->getMessage());
        }
    }
    
    
    public function productEdit(Request $request, $id)
    {
        $data['pro'] = Product::with('category')->findOrFail($id); 
        return view('backend.editproduct', $data);
    }
    
    public function productUpdate(Request $request, $id)
{
    $product = Product::findOrFail($id);
    $product->name = $request->name;
    $product->price = (float) str_replace(',', '', $request->price);
    $product->quantity = $request->quantity;
    $product->cpu = $request->cpu;
    $product->ram = $request->ram;
    $product->ocung = $request->ocung;
    $product->card = $request->card;
    $product->manhinh = $request->manhinh;

    // Nếu có file ảnh mới được tải lên
    if ($request->hasFile('img')) {
        $file = $request->file('img');
        $filename = time() . '_' . $file->getClientOriginalName();

        $path = public_path('layout/img/');
        if (!file_exists($path)) {
            mkdir($path, 0777, true);
        }

        if ($file->move($path, $filename)) {
            // Xóa ảnh cũ nếu có
            if ($product->images->count() > 0) {
                $oldImagePath = public_path($product->images->first()->image_path);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
                $product->images()->delete();
            }

            // Lưu ảnh mới vào database
            $image = new Image();
            $image->product_id = $product->id;
            $image->image_path = 'layout/img/' . $filename;
            $image->save();
        } else {
            return redirect()->back()->with('error', 'Không thể lưu ảnh!');
        }
    }

    $product->save();
    return redirect()->route('product.home')->with('success', 'Đã cập nhật sản phẩm!');
}


    public function productDelete(Request $request,$id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return back()->with('success','Xoa thanh cong');
    }
    public function searchpro(Request $request)
    {
        $query = Product::query();

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where('name', 'like', '%' . $keyword . '%');
        }
    
        $product = $query->with(['category', 'images'])->orderBy('id', 'desc')->paginate(10);
    
        return view('backend.searchpro', compact('product'));
    }
    
}
