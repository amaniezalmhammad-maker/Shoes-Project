@extends('layouts.app')
@section('content')
    <h1 class="text-xl mb-4">سلة المشتريات</h1>
    @if(empty($cart))
        <p>السلة فارغة</p>
    @else
        <form action="{{ route('cart.update') }}" method="POST">@csrf
        <table class="w-full bg-white rounded shadow">
            <thead><tr><th>المنتج</th><th>مقاس</th><th>سعر الوحدة</th><th>كمية</th><th>المجموع</th></tr></thead>
            <tbody>
                @php $grand = 0; @endphp
                @foreach($cart as $key => $item)
                    @php $subtotal = $item['price'] * $item['quantity']; $grand += $subtotal; @endphp
                    <tr>
                        <td>{{ $item['name'] }}</td>
                        <td>{{ \App\Models\Size::find($item['size_id'])->label ?? '-' }}</td>
                        <td>{{ number_format($item['price'],2) }}</td>
                        <td><input type="number" name="quantities[{{ $key }}]" value="{{ $item['quantity'] }}" min="1" class="border p-1" /></td>
                        <td>{{ number_format($subtotal,2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4"><button type="submit" class="bg-yellow-500 px-4 py-2 rounded">تحديث الكميات</button></div>
        </form>
        <div class="mt-6 p-4 bg-white rounded shadow"><p>المجموع الكلي: {{ number_format($grand,2) }} د.إ</p>
        <form action="{{ route('checkout') }}" method="POST">@csrf
            <button class="bg-green-600 text-white px-4 py-2 rounded mt-2">الدفع وإنشاء الطلب</button>
        </form></div>
    @endif
@endsection
