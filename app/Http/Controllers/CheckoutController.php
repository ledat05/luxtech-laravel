<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        // Lấy sản phẩm từ request (ví dụ khi bấm "Mua")
        $product = Product::findOrFail($request->product_id);

        return view('checkout', compact('product'));
    }

    public function submit(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);
        $quantity = $request->quantity;
        $total = $product->price * $quantity;

        // Lưu order
        $order = Order::create([
            'user_id' => auth()->id(), // hoặc null nếu chưa login
            'total' => $total,
            'status' => 'pending',
        ]);

        // Lưu chi tiết đơn
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => $quantity,
            'price' => $product->price,
        ]);

        return view('checkout_success', compact('order'));
    }
}