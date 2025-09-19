<?php

namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Order;
class AdminController extends Controller
{
    public function dashboard()
    {
        return view('Admin.dashboard'); // resources/views/Admin/dashboard.blade.php
    }
    public function index()
    {
        $products = Product::paginate(10);
        return view('Admin/ManagerProduct', compact('products'));
    }
   // Form thêm
    public function create()
    {
        $categories = Category::all();
        return view('Admin.AddProduct', compact('categories'));
    }

    // Lưu sản phẩm
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'quantity'    => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'      => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $imageName = null;
        if ($request->hasFile('image')) {
            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('productimg'), $imageName);
        }

        Product::create([
            'name'        => $request->name,
            'price'       => $request->price,
            'quantity'    => $request->quantity,
            'category_id' => $request->category_id,
            'status'      => $request->status,
            'description' => $request->description,
            'image'       => $imageName,
        ]);

return redirect()->route('admin.products')
    ->with('success', 'Thêm sản phẩm thành công!');

    }

    // Form sửa
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('Admin.EditProduct', compact('product', 'categories'));
    }

    // Cập nhật
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'price'    => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'image'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $product = Product::findOrFail($id);

        $imageName = $product->image;
        if ($request->hasFile('image')) {
            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('productimg'), $imageName);
        }

        $product->update([
            'name'     => $request->name,
            'price'    => $request->price,
            'quantity' => $request->quantity,
            'image'    => $imageName,
        ]);

  return redirect()->route('admin.products')
    ->with('success', 'Cập nhật sản phẩm thành công!');
    }

    // Xóa
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('admin.products')
    ->with('success', 'Xóa sản phẩm thành công!');
    }

    // Trang shop hiển thị cho khách
    public function shop()
    {
        $products = Product::paginate(9);
        return view('Product', compact('products'));
    }
public function orders()
{
    $orders = Order::with('user')->latest()->paginate(10);
    return view('Admin.orders', compact('orders'));
}


public function confirmOrder($id)
{
    $order = Order::findOrFail($id);
    $order->status = 'confirmed';
    $order->save();

    return redirect()->route('admin.orders')->with('success', 'Đơn hàng đã được xác nhận ✅');
}

public function cancelOrder($id)
{
    $order = Order::findOrFail($id);
    $order->status = 'cancelled';
    $order->save();

    return redirect()->route('admin.orders')->with('success', 'Đơn hàng đã bị hủy ❌');
}

    public function users()
    {
        return view('Admin.users');
    }
}
