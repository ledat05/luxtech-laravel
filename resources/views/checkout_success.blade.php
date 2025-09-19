<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Thanh toán thành công</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

  <div class="bg-white p-8 rounded-2xl shadow-md text-center space-y-6">
    <!-- Dấu tích xanh -->
    <div class="flex justify-center">
      <svg class="w-24 h-24 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M9 12l2 2l4-4m6 2a9 9 0 11-18 0a9 9 0 0118 0z" />
      </svg>
    </div>

    <!-- Thông báo -->
    <h1 class="text-3xl font-bold text-green-600">Đặt hàng thành công!</h1>
    <p class="text-gray-600">Cảm ơn bạn đã mua sắm tại <b>LUXTECH</b>.  
       Chúng tôi sẽ liên hệ để xác nhận đơn hàng sớm nhất.</p>

    <!-- Nút quay lại -->
    <div class="mt-6">
      <a href="/Product"
         class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
        Tiếp tục mua sắm
      </a>
    </div>
  </div>

</body>
</html>
