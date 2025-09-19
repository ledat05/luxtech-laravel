<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - LUXTECH</title>    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 text-gray-900">
    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-64 h-screen bg-black text-yellow-400 p-6 flex flex-col">
            <h1 class="text-2xl font-bold mb-10 text-center">LUXTECH Admin</h1>
            <nav class="space-y-3">
                <a href="{{ route('admin.trangchu') }}" class="block px-3 py-2 rounded hover:bg-yellow-500 hover:text-black transition">Dashboard</a>
                <a href="{{ route('admin.products') }}" class="block px-3 py-2 rounded hover:bg-yellow-500 hover:text-black transition">Quản lý sản phẩm</a>
                <a href="{{ route('admin.categories.index') }}" class="block px-3 py-2 rounded hover:bg-yellow-500 hover:text-black transition">Danh sách thể loại</a>
                <a href="{{ route('admin.orders') }}" class="block px-3 py-2 rounded hover:bg-yellow-500 hover:text-black transition">Đơn hàng</a>
                <a href="{{ route('admin.users') }}" class="block px-3 py-2 rounded hover:bg-yellow-500 hover:text-black transition">Người dùng</a>
            </nav>
        </aside>

        <!-- Main content -->
        <main class="flex-1 p-8">
            <h2 class="text-2xl font-bold mb-6 text-center">Trang quản trị</h2>
            <div class="bg-white shadow-lg rounded-xl p-6">
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
