@extends('layouts.admin')
@section('content')
    <h2 class="text-xl font-bold mb-4">Quản lý đơn hàng</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table class="table-auto w-full border-collapse bg-white shadow rounded-lg">
        <thead>
            <tr class="bg-gray-100 text-left">
                <th class="px-4 py-2">ID</th>
                <th class="px-4 py-2">Người đặt</th>
                <th class="px-4 py-2">Tổng tiền</th>
                <th class="px-4 py-2">Trạng thái</th>
                <th class="px-4 py-2">Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                <tr class="border-b">
                    <td class="px-4 py-2">{{ $order->id }}</td>
                    <td class="px-4 py-2">{{ $order->user->name ?? 'Khách' }}</td>
                    <td class="px-4 py-2">{{ number_format($order->total, 0, ',', '.') }}₫</td>
                    <td class="px-4 py-2">
                        @if($order->status === 'pending')
                            <span class="text-orange-500 font-semibold">Chờ xử lý</span>
                        @elseif($order->status === 'confirmed')
                            <span class="text-green-600 font-semibold">Đã xác nhận</span>
                        @elseif($order->status === 'cancelled')
                            <span class="text-red-600 font-semibold">Đã huỷ</span>
                        @endif
                    </td>
                    <td class="px-4 py-2 flex gap-2">
    @if($order->status === 'pending')
        <!-- Xác nhận -->
        <form action="{{ route('admin.orders.confirm', $order->id) }}" method="POST">
            @csrf
            @method('PUT')
            <button type="submit"
                class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded">
                Xác nhận
            </button>
        </form>

        <!-- Huỷ -->
        <form action="{{ route('admin.orders.cancel', $order->id) }}" method="POST">
            @csrf
            @method('PUT')
            <button type="submit"
                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">
                Huỷ
            </button>
        </form>
    @endif
</td>

                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $orders->links() }}
    </div>
@endsection