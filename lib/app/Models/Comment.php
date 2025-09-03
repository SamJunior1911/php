<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Product;
class Comment extends Model
{
    protected $table = 'vp_comment';
    protected $primaryKey = 'com_id';
    protected $guarded = [];
    public function products()
    {
        return $this->hasMany(Product::class, 'cate_id', 'cate_id');
    }

}
