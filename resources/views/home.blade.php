@extends('layouts.layout')
@section('content')
  <!-- Hero Banner -->
  <section class="bg-indigo-600 text-white py-20">
    <div class="container mx-auto text-center">
      <h2 class="text-4xl font-bold mb-4">Sản phẩm điện tử chất lượng cao</h2>
      <p class="text-lg mb-6">Laptop, điện thoại, phụ kiện chính hãng – giá tốt nhất</p>
      <a href="#products" class="bg-white text-indigo-600 px-6 py-3 rounded font-semibold hover:bg-gray-200">Xem sản
        phẩm</a>
    </div>
  </section>

  <!-- Products Section -->
  <section id="products" class="py-16">
    <div class="container mx-auto">
      <h3 class="text-3xl font-bold text-center mb-10">Sản phẩm nổi bật</h3>
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">

        <!-- Product Card -->
        @foreach ($products as $product)

          <div class="bg-white shadow-md rounded-xl overflow-hidden hover:shadow-xl transition duration-300 flex flex-col">
            <!-- Ảnh sản phẩm -->
            <img src="{{ asset('productimg/' . $product->image) }}" alt="{{ $product->name }}"
              class="w-full h-56 object-cover">

            <!-- Nội dung -->
            <div class="p-4 flex flex-col flex-grow">
              <!-- Tên sản phẩm -->
              <h4 class="font-semibold text-lg text-gray-800 mb-1 truncate">
                {{ $product->name }}
              </h4>
              <!-- Mô tả -->
              <p class="text-gray-500 text-sm line-clamp-2 mb-3">
                {{ $product->description }}
              </p>
              <!-- Giá -->
              <div class="mb-4">
                <span class="text-xl font-bold text-red-600">
                  {{ number_format($product->price, 0, ',', '.') }}₫
                </span>
              </div>
              <!-- Nút hành động -->
              <div class="mt-auto">
                <a href="{{ route('checkout', ['product_id' => $product->id]) }}"
                  class="block text-center bg-indigo-600 text-white py-2 rounded-lg font-semibold hover:bg-indigo-700 transition">
                  <i class="bi bi-bag-check"></i> Mua ngay
                </a>
              </div>
            </div>
          </div>

        @endforeach


      </div>
    </div>
  </section>
@endsection