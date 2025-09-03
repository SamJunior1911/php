<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function getHome()
    {

            // Tổng sản phẩm
            $totalProducts = Product::count();
    
            // Tổng đơn hàng
            $totalOrders = Order::count();
    
            // Tổng khách hàng
            $totalUsers = User::count();
    
            // Tổng doanh thu (đơn hàng đã hoàn thành)
            $totalRevenue = Order::where('order_status', 'Completed')->sum('total_amount');
    
            // Đơn hàng mới nhất (top 5 hoặc 10)
            $latestOrders = Order::with('user')
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();

            // Biểu đồ doanh thu (6 tháng gần nhất)
            $monthlyRevenue = Order::select(
                    DB::raw('MONTH(created_at) as month'),
                    DB::raw('SUM(total_amount) as revenue')
                )
                ->where('order_status', 'Completed')
                ->whereYear('created_at', Carbon::now()->year)
                ->groupBy('month')
                ->orderBy('month')
                ->get();
    
            // Đưa dữ liệu về view
            return view('backend.index', [
                'totalProducts'  => $totalProducts,
                'totalOrders'    => $totalOrders,
                'totalUsers'     => $totalUsers,
                'totalRevenue'   => $totalRevenue,
                'latestOrders'   => $latestOrders,
                'monthlyRevenue' => $monthlyRevenue,
            ]);
        
    }

    public function getLogout()
    {
        Auth::logout();
        return redirect()->intended('login');//chuyen trang
    }
}
