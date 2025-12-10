@extends('layouts.app')
@section('content')
    <div class="grid grid-cols-3 gap-6">
        <div>
            <img src="{{ $product->primary_image_url ?? 'https://via.placeholder.com/600' }}" class="w-full h-96 object-cover">
        </div>
        <div class="col-span-2">
            <h1 class="text-2xl font-bold">{{ $product->name }}</h1>
            <p class="text-gray-700 mt-2">{{ $product->description }}</p>
            <p class="mt-4 font-semibold">السعر: {{ number_format($product->price,2) }} د.إ</p>
            <form action="{{ route('cart.add', $product) }}" method="POST" class="mt-4">
                @csrf
                <label>المقاس</label>
                <select name="size_id" required class="block border p-2 mb-2">
                    @foreach($product->sizes as $size)
                        <option value="{{ $size->id }}">{{ $size->label }} (مخزون: {{ $size->pivot->quantity }})</option>
                    @endforeach
                </select>
                <label>الكمية</label>
                <input type="number" name="quantity" value="1" min="1" class="block border p-2 mb-2" />
                <button class="bg-blue-600 text-white px-4 py-2 rounded">أضف إلى السلة</button>
            </form>
        </div>
    </div>
@endsection
