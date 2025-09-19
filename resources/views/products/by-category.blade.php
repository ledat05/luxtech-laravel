@extends('layouts.layout')

@section('content')
<div class="container mx-auto py-8">
    <h2 class="text-2xl font-bold mb-6">Thể loại: {{ $category->name }}</h2>

    @if($products->isEmpty())
        <p class="text-gray-500">Không có sản phẩm nào trong thể loại này.</p>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($products as $product)
                <div class="border rounded-lg bg-white shadow hover:shadow-lg transition p-4">
                    <img src="{{ asset('productimg/' . $product->image) }}" 
                         class="w-full h-40 object-cover mb-3 rounded" 
                         alt="{{ $product->name }}">
                    <h3 class="font-semibold mb-1">{{ $product->name }}</h3>
                    <p class="text-red-500 font-bold mb-2">
                        {{ number_format($product->price, 0, ',', '.') }}₫
                    </p>
                    <button onclick="addToCart({{ $product->id }}, this)" 
                            class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                        Thêm giỏ hàng
                    </button>
                </div>
            @endforeach
        </div>

        <!-- Phân trang -->
        <div class="mt-6">
            {{ $products->links() }}
        </div>
    @endif
</div>
@endsection
