<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Product; use App\Models\Category; use App\Models\Size;

class DatabaseSeeder extends Seeder
{
    public function run(){
        $cat = Category::create(['name'=>'أحذية رياضية','slug'=>'sport']);
        $sizes = collect(['40 EU','41 EU','42 EU','43 EU','44 EU'])->map(fn($label)=>Size::create(['label'=>$label]));
        $p = Product::create(['sku'=>'SH-1001','name'=>'حذاء رياضي موديل X','description'=>'حذاء مريح وعملي','price'=>99.99,'category_id'=>$cat->id,'is_active'=>true]);
        foreach($sizes as $s) $p->sizes()->attach($s->id, ['quantity'=>10]);
    }
}
