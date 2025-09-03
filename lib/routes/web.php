<?php
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\HomeControllerUser;
use App\Http\Controllers\User\LoginControllerUser;
use App\Http\Controllers\User\InvoiceController;
use App\Http\Controllers\User\ProductControllerUser;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\User\ProfileController;
//Backend
Route::group(['namespace' => 'Admin'], function () {
    Route::group(['prefix' => 'login', 'Middleware' => 'CheckLogedIn'], function () {
        Route::get('/', [LoginController::class, 'getLogin']);
        Route::post('/', [LoginController::class, 'postLogin']);
    });
    Route::get('/search', [HomeController::class, 'searchs'])->name('backend.searchss');
    Route::get('logout', [HomeController::class, 'getLogout']); 
    Route::prefix('admin')->group(function () {
        Route::get('/user', [UserController::class, 'index'])->name('admin.user.index');
        });
Route::group(['prefix' => 'admin', 'Middleware' => 'CheckLogedOut'], function () {
        Route::get('home', [HomeController::class, 'getHome'])->name('admin.index');


Route::group(['prefix'=>'category'],function(){
            Route::get('/', [CategoryController::class, 'getCate'])->name('category.home');
            Route::post('/add', [CategoryController::class, 'postCate'])->name('category.store');

            Route::get('edit/{id}', [CategoryController::class, 'getEditCate'])->name('category.edit');
            Route::post('update/{id}', [CategoryController::class, 'getPostCate'])->name('category.update');

            Route::get('delete/{id}', [CategoryController::class, 'getDeleteCate']);
        });
Route::group(['prefix'=>'product'], function()
        {
            Route::get('/addadd', [ProductController::class, 'getAddProduct'])->name('admin.product');
            Route::post('/addproduct', [ProductController::class, 'PostAddProduct'])->name('product.add');
            Route::get('/', [ProductController::class, 'getProduct'])->name('product.home');
            Route::get('edit/{id}', [ProductController::class, 'productEdit']);
            Route::post('update/{id}', [ProductController::class, 'productUpdate'])->name('product.update');
            Route::get('delete/{id}', [ProductController::class, 'productDelete']);
        });
        Route::get('/searchpro', [ProductController::class, 'searchpro'])->name('admin.product.index');
        Route::get('/orders', [OrderController::class, 'index'])->name('admin.orders.index'); // Danh sách hóa đơn
        Route::get('/orders/{id}', [OrderController::class, 'show'])->name('admin.orders.show'); // Xem chi tiết
        Route::get('/orders/{id}/edit', [OrderController::class, 'edit'])->name('admin.orders.edit'); // Form sửa
        Route::put('/orders/{id}', [OrderController::class, 'update'])->name('admin.orders.update'); // Cập nhật
        Route::delete('/orders/{id}', [OrderController::class, 'destroy'])->name('admin.orders.destroy'); // Xóa
    });
});
//Frontend
    Route::get('/', [LoginControllerUser::class, 'getLogin'])->name('ilogin');
    Route::post('/', [LoginControllerUser::class, 'postLogin']);

    Route::group(['prefix' => 'user'], function () {
        Route::get('home', [HomeControllerUser::class, 'getHome'])->name('user.index');
        Route::get('logout', [HomeControllerUser::class, 'getLogoutt']);
    });

    Route::get('detail/{id}', [HomeControllerUser::class, 'getDetails'])->name('user.details');

    Route::get('category/{id}/{slug}', [HomeControllerUser::class, 'getCategory']);
    
    Route::post('detail/{id}', [HomeControllerUser::class, 'postComment']);

//Search
    Route::get('/search', [ProductControllerUser::class, 'search'])->name('frontend.search');
    Route::get('detail/{id}', [HomeControllerUser::class, 'getDetails'])->name('user.details');
    Route::get('category/{id}/{slug}', [HomeControllerUser::class, 'getCategory']);



//Cart
    Route::post('/cart/add/{productId}', [CartController::class, 'addToCart'])->name('cart.add');
    Route::get('/cart', [CartController::class, 'showCart'])->name('frontend.cart');
    Route::post('/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
    Route::get('/cart/remove/{productId}', [CartController::class, 'removeFromCart'])->name('cart.remove');
    Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::post('/orders/{order}/cancel', [CartController::class, 'cancel'])->name('orders.cancel');





//Mua Hag
Route::get('buy/{id}', [CartController::class, 'buy'])->name('buynow');
Route::post('/checkoutbuy', [CartController::class, 'checkoutbuy'])->name('buy.checkout');

//Hoa Don
    Route::get('/invoice', [InvoiceController::class, 'showInvoice'])->name('frontend.invoice');
    Route::get('/invoice/{orderId}', [InvoiceController::class, 'showInvoiceDetails'])->name('frontend.invoice.details');
//DangKi
Route::get('/register', [LoginControllerUser::class, 'getRegister'])->name('register');
Route::post('/register/send-otp', [LoginControllerUser::class, 'sendOtp'])->name('register.sendOtp');
Route::post('/register/verify-otp', [LoginControllerUser::class, 'verifyOtp'])->name('register.verifyOtp');
Route::post('/check-email', [LoginControllerUser::class, 'checkEmail'])->name('register.checkEmail');



Route::get('/profile', [ProfileController::class, 'index'])->name('frontend.profile');
Route::post('/profile/update', [ProfileController::class, 'update'])->name('frontend.profile.update');






    //quenmk

    Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetCode'])->name('password.email');
    
    Route::get('/reset-password', [ForgotPasswordController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])->name('password.update');
    
    

?>