<?php
namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(){
        $products = Product::with('category','sizes')->where('is_active', true)->paginate(12);
        return view('shop.index', compact('products'));
    }

    public function show(Product $product){
        $product->load('sizes');
        return view('shop.show', compact('product'));
    }
}
