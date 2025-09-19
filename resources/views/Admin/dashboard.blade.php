@extends('layouts.admin')

@section('content')
    <h3 class="text-xl font-semibold mb-4">Dashboard</h3>

    <div class="grid grid-cols-4 gap-6">
        <div class="bg-yellow-400 text-black rounded-xl shadow p-4 text-center">
            <p class="text-sm">Tổng sản phẩm</p>
            <h2 class="text-2xl font-bold">120</h2>
        </div>
        <div class="bg-green-400 text-black rounded-xl shadow p-4 text-center">
            <p class="text-sm">Đơn hàng</p>
            <h2 class="text-2xl font-bold">45</h2>
        </div>
        <div class="bg-blue-400 text-black rounded-xl shadow p-4 text-center">
            <p class="text-sm">Người dùng</p>
            <h2 class="text-2xl font-bold">78</h2>
        </div>
        <div class="bg-red-400 text-black rounded-xl shadow p-4 text-center">
            <p class="text-sm">Doanh thu</p>
            <h2 class="text-2xl font-bold">25,000,000₫</h2>
        </div>
    </div>
@endsection
