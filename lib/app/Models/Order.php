<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{  // Xác định primary key của bảng orders

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function isCancelable()
    {
        return $this->order_status === 'pending'; // Chỉ cho phép hủy khi đơn hàng đang chờ xác nhận
    }
    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class, 'order_id');
    }

    protected $table = 'orders';
    protected $primaryKey = 'order_id';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $fillable = [
        'user_id',
        'order_date',
        'order_status',
        'total_amount',
        'payment_status',
        'shipping_address',
        'shipping_method',
        'phone',
        'name',
        'email',
    'created_at',
    'updated_at'

    ];
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($order) {
            $order->orderDetails()->delete();
        });
    }
// App\Models\Order.php
public function cancelStatus()
{
    $status = strtolower($this->order_status); // Đảm bảo không bị sai hoa/thường

    if ($status === 'cancelled') {
        return 'cancelled_by_user';
    }

    if ($status === 'pending') {
        return 'can_cancel';
    }

    return 'cannot_cancel_anymore';
}


}

