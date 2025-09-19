@extends('layouts.admin')
@section('content')

  <!-- Main -->
  <main class="container mx-auto px-6 py-10">
    <div class="flex justify-between items-center mb-6">
      <h2 class="text-2xl font-bold text-gray-800">Quản lý sản phẩm</h2>
      <a href="{{ route('products.create') }}" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">+
        Thêm sản phẩm</a>
    </div>

    <!-- Bảng sản phẩm -->
    <div class="overflow-x-auto bg-white rounded-xl shadow-md">
      <table class="min-w-full text-left border-collapse">
        <thead>
          <tr class="bg-gray-100">
            <th class="py-3 px-4">ID</th>
            <th class="py-3 px-4">Tên sản phẩm</th>
            <th class="py-3 px-4">Giá</th>
            <th class="py-3 px-4">Số lượng</th>
            <th class="py-3 px-4">Trạng thái</th>
            <th class="py-3 px-4">Hình ảnh</th>
            <th class="py-3 px-4 text-center">Hành động</th>
          </tr>
        </thead>
        <tbody>
          @foreach($products as $product)
        <tr class="border-t">
        <td class="py-3 px-4">{{ $product->id }}</td>
        <td class="py-3 px-4">{{ $product->name }}</td>
        <td class="py-3 px-4">{{ number_format($product->price, 0, ',', '.') }}₫</td>
        <td class="py-3 px-4">{{ $product->quantity }}</td>
        <td class="py-3 px-4">
          @if($product->quantity > 10)
        <span class="bg-green-100 text-green-600 px-2 py-1 rounded-lg">Còn hàng</span>
      @elseif($product->quantity > 0)
        <span class="bg-yellow-100 text-yellow-600 px-2 py-1 rounded-lg">Sắp hết</span>
      @else
        <span class="bg-red-100 text-red-600 px-2 py-1 rounded-lg">Hết hàng</span>
      @endif
        </td>
        <td class="py-3 px-4">
          @if($product->image)
        <img src="{{ asset('productimg/' . $product->image) }}" alt="{{ $product->name }}"
        class="w-16 h-16 object-cover rounded">
      @else
        <span class="text-gray-400 italic">Chưa có ảnh</span>
      @endif
        </td>
        <td class="py-3 px-4 text-center space-x-2">
          <a href="{{ route('products.edit', $product->id) }}" class="text-blue-500 hover:underline">Sửa</a>
          <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline">
          @csrf
          @method('DELETE')
          <button type="submit" class="text-red-500 hover:underline"
            onclick="return confirm('Bạn có chắc muốn xóa?')">Xóa</button>
          </form>
        </td>
        </tr>
      @endforeach
        </tbody>
      </table>
    </div>

    <!-- Phân trang -->
    <div class="flex justify-end mt-6">
      {{ $products->links() }}
    </div>
  </main>
@endsection