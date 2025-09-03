<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
class ProductControllerUser extends Controller
{
    public function search(Request $request)
    {
        $query = strtolower($request->input('query'));
    
        if (!$query) {
            // AJAX request trả JSON
            if ($request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Vui lòng nhập từ khóa!'
                ]);
            }
    
            // Request thường redirect như cũ
            return redirect()->route('user.index')->with('error', 'Vui lòng nhập từ khóa!');
        }
    
        $products = Product::where('name', 'LIKE', "%{$query}%")
            ->orWhereHas('category', function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%");
            })
            ->paginate(8);
    
        // Nếu là AJAX thì trả HTML nhỏ về
        if ($request->ajax()) {
            $html = view('frontend.partials.product_list', compact('products'))->render();
    
            return response()->json([
                'status' => 'success',
                'html' => $html
            ]);
        }
    
        // Request thường thì load view đầy đủ
        return view('frontend.search', compact('products', 'query'));
    }
    
}


