<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;

class OrderController extends Controller
{
    public function history()
    {
        // Lấy danh sách đơn hàng của user đang đăng nhập
        $orders = Order::where('user_id', Auth::id())->with('items.product')->latest()->get();

        return view('orders.history', compact('orders'));
    }
}
