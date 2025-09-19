<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <title>Thanh toán</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 font-sans">

  <div class="container mx-auto mt-10">
    <h1 class="text-2xl font-bold text-center mb-6">Trang Thanh Toán</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

      <!-- Form thanh toán -->
      <form action="{{ route('checkout.submit') }}" method="POST" class="bg-white p-6 rounded-2xl shadow md:col-span-2 space-y-6">
        @csrf
        <input type="hidden" name="product_id" value="{{ $product->id }}">

        <!-- Thông tin sản phẩm -->
        <div class="bg-gray-50 p-4 rounded-lg flex items-center gap-4">
          <img src="{{ asset('productimg/' . $product->image) }}" alt="{{ $product->name }}"
            class="w-24 h-24 object-cover rounded-lg border">
          <div>
            <h3 class="font-bold text-lg">{{ $product->name }}</h3>
            <p class="text-gray-600">{{ number_format($product->price, 0, ',', '.') }}₫</p>
            <label class="block mt-2">Số lượng:</label>
            <input type="number" name="quantity" value="1" min="1" class="border p-2 rounded w-24">
          </div>
        </div>

        <!-- Thông tin thanh toán -->
        <div class="space-y-4">
          <div>
            <label class="block text-gray-700 mb-1">Họ và tên</label>
            <input type="text" name="name" class="w-full border rounded-lg px-4 py-2">
          </div>

          <div>
            <label class="block text-gray-700 mb-1">Email</label>
            <input type="email" name="email" class="w-full border rounded-lg px-4 py-2">
          </div>

          <div>
            <label class="block text-gray-700 mb-1">Số điện thoại</label>
            <input type="text" name="phone" class="w-full border rounded-lg px-4 py-2">
          </div>

          <div>
            <label class="block text-gray-700 mb-1">Địa chỉ giao hàng</label>
            <textarea name="address" class="w-full border rounded-lg px-4 py-2"></textarea>
          </div>

          <div>
            <label class="block text-gray-700 mb-1">Phương thức thanh toán</label>
            <select name="payment_method" class="w-full border rounded-lg px-4 py-2">
              <option value="cod">Thanh toán khi nhận hàng (COD)</option>
              <option value="credit_card">PayPal (Chưa hỗ trợ)</option>
            </select>
          </div>
        </div>

        <!-- Nút submit -->
        <div class="flex justify-end">
          <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">
            Thanh toán
          </button>
        </div>
      </form>

    </div>
  </div>

</body>

</html>
