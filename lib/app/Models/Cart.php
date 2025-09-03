<?php

namespace App\Models;
use App\Models\Product;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $table = 'carts';
    protected $primaryKey = 'id';
    protected $guarded = [];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    public function images()
{
    return $this->hasMany(Image::class); // or hasOne depending on your relationship
}
public function category()
{
    return $this->hasMany(Category::class); // or hasOne depending on your relationship
}
}
