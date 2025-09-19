@extends('layouts.layout')

@section('content')
<div class="container mx-auto py-6">
    <h2 class="text-2xl font-bold mb-4">Lịch sử đặt hàng</h2>

    @if($orders->isEmpty())
        <p>Bạn chưa có đơn hàng nào.</p>
    @else
        <table class="table-auto w-full border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="px-4 py-2">Mã đơn</th>
                    <th class="px-4 py-2">Tên sản phẩm</th>
                    <th class="px-4 py-2">Ngày</th>
                    <th class="px-4 py-2">Tổng tiền</th>
                    <th class="px-4 py-2">Trạng thái</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    @foreach($order->items as $item)
                        <tr class="border-t">
                            <td class="px-4 py-2">#{{ $order->id }}</td>
                            <td class="px-4 py-2">{{ $item->product->name ?? 'Sản phẩm đã xóa' }}</td>
                            <td class="px-4 py-2">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-2">{{ number_format($order->total, 0, ',', '.') }} ₫</td>
                            <td class="px-4 py-2">{{ ucfirst($order->status) }}</td>
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
