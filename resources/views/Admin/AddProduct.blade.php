<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Thêm sản phẩm</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 font-sans">

  <!-- Header -->
  <header class="bg-white shadow-md">
    <div class="container mx-auto flex justify-between items-center py-4 px-6">
      <h1 class="text-2xl font-bold text-indigo-600">LUX-TECH</h1>
      <nav class="space-x-6">
        <a href="/" class="text-gray-700 hover:text-indigo-600">Trang chủ</a>
        <a href="{{ route('admin.products') }}" class="text-gray-700 hover:text-indigo-600">Quản lý sản phẩm</a>
        <a href="#" class="text-gray-700 hover:text-indigo-600">Sản phẩm</a>
      </nav>
    </div>
  </header>

  <!-- Form thêm sản phẩm -->
  <main class="container mx-auto px-6 py-10">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Thêm sản phẩm mới</h2>

    <!-- Hiển thị lỗi -->
    @if ($errors->any())
      <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
        <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

<form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data"
      class="bg-white p-6 rounded-xl shadow-md space-y-4">
      @csrf

      <div>
        <label class="block text-gray-700 font-medium mb-2">Tên sản phẩm</label>
        <input type="text" name="name" value="{{ old('name') }}"
          class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-indigo-200">
      </div>

      <div>
        <label class="block text-gray-700 font-medium mb-2">Giá</label>
        <input type="number" step="0.01" name="price" value="{{ old('price') }}"
          class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-indigo-200">
      </div>

      <div>
        <label class="block text-gray-700 font-medium mb-2">Số lượng</label>
        <input type="number" name="quantity" value="{{ old('quantity') }}"
          class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-indigo-200">
      </div>
      <div>
        <label class="block text-gray-700 font-medium mb-2">Danh mục</label>
        <select name="category_id" class="w-full border rounded-lg px-4 py-2">
          @foreach($categories as $category)
            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
              {{ $category->name }}
            </option>
          @endforeach
        </select>
      </div>
      <div>
        <label class="block text-gray-700 font-medium mb-2">Trạng thái</label>
        <select name="status" class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-indigo-200">
          <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>Còn hàng</option>
          <option value="low" {{ old('status') == 'low' ? 'selected' : '' }}>Sắp hết</option>
          <option value="out" {{ old('status') == 'out' ? 'selected' : '' }}>Hết hàng</option>
        </select>
      </div>
      <div>
        <label class="block">Ảnh sản phẩm</label>
        <input type="file" name="image" class="w-full border px-4 py-2">
      </div>

      <div>
        <label class="block text-gray-700 font-medium mb-2">Mô tả</label>
        <textarea name="description" rows="4"
          class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-indigo-200">{{ old('description') }}</textarea>
      </div>

      <div class="flex justify-between">
        <a href="{{ route('admin.products') }}"
          class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500">Quay lại</a>
        <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">Lưu sản
          phẩm</button>
      </div>
    </form>
  </main>

</body>

</html>