<?php
namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function show(){
        $cart = session()->get('cart', []);
        return view('cart.show', compact('cart'));
    }

    public function add(Request $request, Product $product){
        $request->validate(['size_id' => 'required|exists:sizes,id', 'quantity' => 'required|integer|min:1']);
        $sizeId = $request->input('size_id');
        $quantity = (int)$request->input('quantity');
        $key = $product->id . ':' . $sizeId;
        $cart = session()->get('cart', []);
        if(isset($cart[$key])){ $cart[$key]['quantity'] += $quantity; }
        else { $cart[$key] = ['product_id'=>$product->id,'size_id'=>$sizeId,'quantity'=>$quantity,'price'=>$product->price,'name'=>$product->name,'image'=>$product->primary_image_url ?? null]; }
        session()->put('cart', $cart);
        return back()->with('success', 'تمت إضافة المنتج إلى السلة');
    }

    public function update(Request $request){
        $data = $request->input('quantities', []);
        $cart = session()->get('cart', []);
        foreach($data as $key => $qty){ if(isset($cart[$key])){ $cart[$key]['quantity'] = max(1,(int)$qty); } }
        session()->put('cart', $cart);
        return back()->with('success','تم تحديث السلة');
    }

    public function checkout(Request $request){
        $cart = session()->get('cart', []);
        if(empty($cart)) return redirect()->route('home')->with('error','السلة فارغة');
        $total = 0; foreach($cart as $item) $total += $item['price'] * $item['quantity'];
        DB::beginTransaction();
        try{
            $order = Order::create(['user_id'=>auth()->id(),'status'=>'pending','total'=>$total,'payment_status'=>'unpaid']);
            foreach($cart as $item){
                OrderItem::create(['order_id'=>$order->id,'product_id'=>$item['product_id'],'size_id'=>$item['size_id'],'quantity'=>$item['quantity'],'unit_price'=>$item['price']]);
                $product = Product::find($item['product_id']);
                if($product){
                    $product->sizes()->updateExistingPivot($item['size_id'], ['quantity' => DB::raw('GREATEST(quantity - '.(int)$item['quantity'].', 0)')]);
                }
            }
            DB::commit();
            session()->forget('cart');
            return redirect()->route('home')->with('success','تم إنشاء الطلب — تابع الدفع');
        } catch(\Exception $e){ DB::rollBack(); return back()->with('error','حدث خطأ أثناء إنشاء الطلب: '.$e->getMessage()); }
    }
}
