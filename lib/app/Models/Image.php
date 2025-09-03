<?php

namespace App\Models;
use HasFactory;
use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    // app/Models/Image.php
public function product()
{
    return $this->belongsTo(Product::class);  // Một hình ảnh thuộc về một sản phẩm
}
// In Image model
public function cart()
{
    return $this->belongsTo(Cart::class);
}


    protected $table = 'images'; // Tên bảng trong database
    protected $fillable = [
        'product_id',
        'image_path',
    ];

}
