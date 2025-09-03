<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\Image;
use App\Models\Comment;
class Product extends Model
{
    protected $table = 'products'; 
    protected $primaryKey = 'id'; 
    protected $guarded = []; 

    public function category()
    {
        return $this->belongsTo(Category::class, 'cate_id', 'cate_id'); 
    }

    public function images()
    {
        return $this->hasMany(Image::class, 'product_id', 'id');  
    }
    public function comment()
    {
        return $this->belongsTo(Comment::class, 'com_product', 'com_product'); 
    }
    public function cart()
    {
        return $this->hasMany(Image::class, 'product_id', 'id');  
    }
    public function firstImage()
    {
        return $this->hasOne(Image::class, 'product_id')->latestOfMany();
    }
}
