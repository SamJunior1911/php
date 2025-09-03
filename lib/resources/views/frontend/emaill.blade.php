<form method="POST" action="{{ route('password.random-reset') }}">
    @csrf
    <div class="form-group">
        <label for="email">Nhập email của bạn:</label>
        <input type="email" name="email" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Gửi mật khẩu mới</button>
</form>
