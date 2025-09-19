@extends('layouts.layout')
@section('content')

  <!-- Main Content -->
  <main class="container mx-auto py-12 flex flex-col md:flex-row gap-8 px-6">

    <!-- Sidebar Filter -->
    <aside class="w-full md:w-1/4 bg-white p-6 rounded shadow-md">
      <h2 class="text-xl font-bold mb-4">Bộ lọc</h2>

      <div class="mb-6">
        <h3 class="font-semibold mb-2">Danh mục</h3>
        <ul class="space-y-1">
          <li><input type="checkbox" id="laptop" class="mr-2"><label for="laptop">Laptop</label></li>
          <li><input type="checkbox" id="phone" class="mr-2"><label for="phone">Điện thoại</label></li>
          <li><input type="checkbox" id="accessories" class="mr-2"><label for="accessories">Phụ kiện</label></li>
        </ul>
      </div>

      <aside>
        <form action="{{ route('products.filter') }}" method="GET">
          <div class="mb-6">
            <h3 class="font-semibold mb-2">Giá</h3>
            <input type="range" name="maxPrice" min="0" max="50000000" step="500000" value="{{ request('maxPrice', 0) }}"
              class="w-full accent-indigo-600" id="priceRange"
              oninput="priceValue.textContent = new Intl.NumberFormat('vi-VN').format(this.value) + '₫'">

            <div class="flex justify-between text-sm mt-1">
              <span>0₫</span>
              <span id="priceValue">
                {{ number_format(request('maxPrice', 0), 0, ',', '.') }}₫
              </span>
            </div>
          </div>

          <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700">
            Áp dụng lọc
          </button>
        </form>
      </aside>


    </aside>

    <!-- Product Grid -->
    <section class="w-full md:w-3/4">
      <h2 class="text-2xl font-bold mb-6">Tất cả sản phẩm</h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

        @foreach($products as $product)
          <div class="bg-white shadow-md rounded-xl overflow-hidden hover:shadow-xl transition duration-300 flex flex-col">
            <!-- Ảnh -->
            <div class="relative">
              <img src="{{ asset('productimg/' . $product->image) }}" alt="{{ $product->name }}"
                class="w-full aspect-[4/3] object-cover">
            </div>

            <!-- Nội dung -->
            <div class="p-4 flex flex-col flex-grow">
              <!-- Tên -->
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

              <!-- Hành động -->
              <div class="mt-auto flex gap-2">
                <button onclick="addToCart({{ $product->id }}, this)"
                  class="bg-gray-800 text-white px-3 py-1 rounded hover:bg-black flex items-center">
                  <i class="bi bi-cart-plus"></i> Thêm vào giỏ
                </button>

                <a href="{{ route('checkout', ['product_id' => $product->id]) }}"
                  class="flex-1 bg-green-600 text-white py-2 rounded-lg text-sm font-medium hover:bg-green-700 transition flex items-center justify-center gap-1">
                  <i class="bi bi-bag-check"></i> Mua ngay
                </a>
              </div>
            </div>
          </div>
        @endforeach

      </div>

      <!-- Phân trang -->
      <div class="mt-6">
        {{ $products->links() }}
      </div>
    </section>


  </main>
@endsection