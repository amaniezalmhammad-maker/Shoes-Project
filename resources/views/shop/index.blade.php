@extends('layouts.app')
@section('content')
    <h1 class="text-xl mb-4">المنتجات</h1>
    <div class="grid grid-cols-3 gap-4">
        @foreach($products as $product)
            <div class="bg-white p-4 rounded shadow">
                <img src="{{ $product->primary_image_url ?? 'https://via.placeholder.com/300' }}" alt="{{ $product->name }}" class="w-full h-48 object-cover mb-3">
                <h3 class="font-semibold">{{ $product->name }}</h3>
                <p class="text-gray-600">{{ number_format($product->price,2) }} د.إ</p>
                <a href="{{ route('product.show', $product) }}" class="inline-block mt-2 text-blue-600">عرض</a>
            </div>
        @endforeach
    </div>
    <div class="mt-4">{{ $products->links() }}</div>
@endsection
