<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Sửa sản phẩm</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
  <main class="container mx-auto px-6 py-10">
    <h2 class="text-2xl font-bold mb-6">Sửa sản phẩm</h2>

    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data"
          class="bg-white p-6 rounded-xl shadow-md space-y-4">
      @csrf
      @method('PUT')

      <div>
        <label class="block text-gray-700 font-medium mb-2">Tên sản phẩm</label>
        <input type="text" name="name" value="{{ old('name', $product->name) }}" 
               class="w-full border rounded-lg px-4 py-2">
      </div>

      <div>
        <label class="block text-gray-700 font-medium mb-2">Giá</label>
        <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" 
               class="w-full border rounded-lg px-4 py-2">
      </div>

      <div>
        <label class="block text-gray-700 font-medium mb-2">Số lượng</label>
        <input type="number" name="quantity" value="{{ old('quantity', $product->quantity) }}" 
               class="w-full border rounded-lg px-4 py-2">
      </div>

      <div>
        <label class="block text-gray-700 font-medium mb-2">Hình ảnh</label>
        <input type="file" name="image" class="w-full border rounded-lg px-4 py-2">

        @if($product->image)
          <div class="mt-2">
            <img src="{{ asset('productimg/' . $product->image) }}" 
                 alt="Ảnh sản phẩm hiện tại" 
                 class="h-24 rounded">
          </div>
        @endif
      </div>

     <div class="flex justify-between">
    <a href="{{ route('admin.products') }}" class="bg-gray-400 text-white px-4 py-2 rounded-lg">Quay lại</a>
    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg">Cập nhật</button>
</div>

    </form>
  </main>
</body>
</html>
