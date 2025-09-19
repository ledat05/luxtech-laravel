<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>LUX-TECH</title>
  <base href="{{ asset('') }}">
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body class="flex flex-col min-h-screen bg-gray-100 font-sans">
  <!-- Header -->
  <header class="bg-white shadow">
    <div class="container mx-auto flex items-center justify-between py-4 px-6">
      
      <!-- Logo -->
      <a href="{{ route('home') }}" class="text-2xl font-bold text-yellow-600">LUX-TECH</a>
      
      <!-- Danh mục -->
      <div x-data="{ open: false }" class="relative">
        <button @click="open = !open"
                class="bg-yellow-500 text-black px-4 py-2 rounded flex items-center space-x-2 hover:bg-yellow-600">
          <i class="bi bi-list"></i>
          <span>Danh mục</span>
          <i class="bi bi-chevron-down"></i>
        </button>

        <div x-show="open" @click.away="open = false" x-transition
             class="absolute left-0 mt-2 w-64 bg-white rounded-lg shadow-lg border z-50">
          <ul class="divide-y divide-gray-200">
            @foreach(\App\Models\Category::all() as $cat)
              <li>
                <a href="{{ route('categories.products', $cat->id) }}"
                   class="flex items-center px-4 py-3 hover:bg-gray-100 transition">
                  <i class="bi bi-folder text-lg mr-3"></i>
                  <span>{{ $cat->name }}</span>
                  <i class="bi bi-chevron-right ml-auto text-gray-400"></i>
                </a>
              </li>
            @endforeach
          </ul>
        </div>
      </div>

      <!-- Menu chính -->
      <nav class="hidden md:flex space-x-6">
        <a href="{{ route('home') }}" class="text-gray-700 hover:text-indigo-600">Trang chủ</a>
        <a href="{{ route('products.shop') }}" class="text-gray-700 hover:text-indigo-600">Sản phẩm</a>
        <a href="{{ route('contact') }}" class="text-gray-700 hover:text-indigo-600">Liên hệ</a>
      </nav>

      <!-- User & Cart -->
      <div class="flex items-center space-x-4">
        @auth
          <a href="{{ route('cart.index') }}" 
             class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 flex items-center space-x-2">
            <i class="bi bi-cart-fill"></i>
            <span>Giỏ hàng (<span id="cart-count">{{ session('cart') ? count(session('cart')) : 0 }}</span>)</span>
          </a>

          <div class="dropdown">
            <a class="dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
              @if(Auth::user()->avatar)
                <img src="{{ asset('public/avatars/' . Auth::user()->avatar) }}" class="rounded-circle" width="32" height="32" alt="avatar">
              @else
                <img src="{{ asset('img/default-avatar.png') }}"
                     onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=random&color=fff'"
                     class="rounded-circle" width="32" height="32" alt="avatar">
              @endif
              <span class="ms-2">{{ Auth::user()->name }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow">
              <li><a class="dropdown-item" href="{{ url('/user/info') }}">Thông tin người dùng</a></li>
              <li><a class="dropdown-item" href="{{ url('/orders/history') }}">Lịch sử đặt hàng</a></li>
              <li><a class="dropdown-item" href="{{ url('/password/change') }}">Đổi mật khẩu</a></li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="submit" class="dropdown-item text-danger">Đăng xuất</button>
                </form>
              </li>
            </ul>
          </div>
        @endauth

        @guest
          <a href="{{ route('login') }}" class="text-gray-700 hover:text-indigo-600">Đăng nhập</a>
          <a href="{{ route('register') }}" class="text-gray-700 hover:text-indigo-600">Đăng ký</a>
        @endguest
      </div>
    </div>
  </header>

  <!-- Main -->
  <main class="flex-1">
    @yield('content')
  </main>

  <!-- Footer -->
  <footer class="bg-gray-800 text-white py-10 mt-auto">
    <div class="container mx-auto text-center">
      <p>&copy; 2025 LUX-TECH Shop. All rights reserved.</p>
      <div class="mt-4 space-x-4">
        <a href="#" class="hover:text-indigo-400">Facebook</a>
        <a href="#" class="hover:text-indigo-400">Instagram</a>
        <a href="#" class="hover:text-indigo-400">Twitter</a>
      </div>
    </div>
  </footer>

  <script src="//unpkg.com/alpinejs" defer></script>
</body>
</html>
