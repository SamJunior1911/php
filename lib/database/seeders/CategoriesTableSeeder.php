<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class CategoriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $data =[
            [
                'cate_name'=>'Iphone',
                'cate_slug'=>('Iphone'),
            ],

        ];
        DB::table('vp_categories')->insert($data);
    }
}
