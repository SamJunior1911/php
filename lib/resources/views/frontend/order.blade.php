<div id="order" class="container">
    <h3 class="text-center">Xác nhận mua hàng</h3>

    <!-- Hiển thị thông báo thành công hoặc lỗi -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('order.submit') }}" method="POST">
        @csrf
        <!-- Trường ẩn lưu product_id -->
        @if(isset($product))
    <input type="hidden" name="product_id" value="{{ $product->id }}">
@else
    <p class="text-danger">Sản phẩm không tồn tại!</p>
@endif

        <div class="form-group">
            <label for="email">Email:</label>
            <input required type="email" class="form-control" id="email" name="email" placeholder="Nhập email của bạn">
        </div>

        <div class="form-group">
            <label for="name">Họ và tên:</label>
            <input required type="text" class="form-control" id="name" name="name" placeholder="Nhập họ và tên">
        </div>

        <div class="form-group">
            <label for="phone">Số điện thoại:</label>
            <input required type="text" class="form-control" id="phone" name="phone" placeholder="Nhập số điện thoại">
        </div>

        <div class="form-group">
            <label for="shipping_address">Địa chỉ giao hàng:</label>
            <input required type="text" class="form-control" id="shipping_address" name="shipping_address" placeholder="Nhập địa chỉ giao hàng">
        </div>

        <div class="form-group">
            <label for="quantity">Số lượng:</label>
            <input required type="number" class="form-control" id="quantity" name="quantity" value="1" min="1">
        </div>

        <div class="form-group text-right">
            <button type="submit" class="btn btn-primary">Thực hiện đơn hàng</button>
        </div>
    </form>
</div>
