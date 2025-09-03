<?php

namespace Database\Seeders;
use App\Models\Product;
use App\Models\Image;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductImageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $products = [
            1 => ['layout/backend/img/anhlaptop.jpg'],
            2 => ['layout/backend/img/lenovo-legion-5-man-hinh-5a457450-76c3-4a83-8027-deea0c9fc983.webp'],
            3 => ['layout/backend/img/laptop3_2.jpg'],
            4 => ['layout/backend/img/laptop4_2.jpg'],
            5 => ['layout/backend/img/laptop5_2.jpg'],
            6 => ['layout/backend/img/laptop6_2.jpg'],
            7 => ['layout/backend/img/laptop7_2.jpg'],
            8 => ['layout/backend/img/laptop8_2.jpg'],
            9 => ['layout/backend/img/laptop9_2.jpg'],
            10 => ['layout/backend/img/laptop10_2.jpg'],
        ];
        foreach ($products as $productId => $images) {
            $product = Product::find($productId);
            if ($product) {
                foreach ($images as $index => $imagePath) {
                    Image::create([
                        'product_id' => $product->id,
                        'image_path' => $imagePath,
                    ]);
                }
            }
        }
    }
}
