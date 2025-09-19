@extends('layouts.layout')

@section('content')
<section class="bg-indigo-600 text-white py-16">
  <div class="container mx-auto text-center">
    <h2 class="text-4xl font-bold mb-4">Liên hệ với chúng tôi</h2>
    <p class="text-lg">Hãy gửi tin nhắn nếu bạn cần hỗ trợ hoặc tư vấn sản phẩm</p>
  </div>
</section>

<section class="py-12 bg-gray-100">
  <div class="container mx-auto grid grid-cols-1 md:grid-cols-2 gap-8 px-6">

    <!-- Form liên hệ -->
    <div class="bg-white shadow-md rounded-xl p-6">
      <h3 class="text-2xl font-bold mb-6 text-gray-800">Gửi tin nhắn</h3>
      <form action="#" method="POST" class="space-y-4">
        @csrf
        <div>
          <label class="block text-gray-700 mb-1">Họ và tên</label>
          <input type="text" name="name" required
                 class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-indigo-200">
        </div>
        <div>
          <label class="block text-gray-700 mb-1">Email</label>
          <input type="email" name="email" required
                 class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-indigo-200">
        </div>
        <div>
          <label class="block text-gray-700 mb-1">Tin nhắn</label>
          <textarea name="message" rows="5" required
                    class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-indigo-200"></textarea>
        </div>
        <button type="submit"
                class="w-full bg-indigo-600 text-white py-2 rounded-lg font-semibold hover:bg-indigo-700 transition">
          Gửi tin nhắn
        </button>
      </form>
    </div>

    <!-- Thông tin liên hệ -->
    <div class="bg-white shadow-md rounded-xl p-6 space-y-4">
      <h3 class="text-2xl font-bold mb-6 text-gray-800">Thông tin liên hệ</h3>
      <p><i class="bi bi-geo-alt-fill text-indigo-600"></i> Địa chỉ: 58a Dương Đình Hội, TP.HCM</p>
      <p><i class="bi bi-telephone-fill text-indigo-600"></i> Điện thoại: 0967 037 906</p>
      <p><i class="bi bi-envelope-fill text-indigo-600"></i> Email: support@luxtech.com</p>

      <div class="mt-6">
        <iframe 
          src="https://www.google.com/maps/place/58a+D%C6%B0%C6%A1ng+%C4%90%C3%ACnh+H%E1%BB%99i,+Ph%C6%B0%E1%BB%9Bc+Long+B,+Th%E1%BB%A7+%C4%90%E1%BB%A9c,+H%E1%BB%93+Ch%C3%AD+Minh+71210,+Vi%E1%BB%87t+Nam/@10.8189445,106.774873,17z/data=!3m1!4b1!4m6!3m5!1s0x317526fa3d79991f:0xc53b4124f5646019!8m2!3d10.8189392!4d106.7774479!16s%2Fg%2F11vywjq876?entry=ttu&g_ep=EgoyMDI1MDgyNS4wIKXMDSoASAFQAw%3D%3D"
          width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy">
        </iframe>
      </div>
    </div>

  </div>
</section>
@endsection
