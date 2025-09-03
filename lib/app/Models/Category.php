<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Product;

class Category extends Model
{
    protected $table = 'vp_categories';
    protected $primaryKey = 'cate_id';
    protected $guarded = [];

    public function products()
    {
        return $this->hasMany(Product::class, 'cate_id', 'cate_id');
    }
}
