<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    // Danh sách
    public function index()
    {
        $products = Product::paginate(10);
        return view('ManagerProduct', compact('products'));
    }
    public function home()
    {
        $products = Product::paginate(10);
        return view('home', compact('products'));
    }
    public function pay()
    {
        $products = Product::paginate(10);
        return view('Payment', compact('products'));
    }

    // Form thêm
    public function create()
    {
        $categories = Category::all();
        return view('AddProduct', compact('categories'));
    }



    // Lưu sản phẩm
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id', 
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'nullable|string',
            'description' => 'nullable|string',
        ]);


        $imageName = null;
        if ($request->hasFile('image')) {
            // tạo tên file duy nhất
            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
            // move file vào public/productimg
            $request->file('image')->move(public_path('productimg'), $imageName);
        }

        Product::create([
            'name' => $request->name,
            'price' => $request->price,
            'quantity' => $request->quantity,
            'category_id' => $request->category_id, // ✅ sửa lại
            'status' => $request->status,
            'description' => $request->description,
            'image' => $imageName,
        ]);


        return redirect()->route('products.index')
            ->with('success', 'Thêm sản phẩm thành công!');
    }


    // Form sửa
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('EditProduct', compact('product'));
    }

    // Cập nhật
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $product = Product::findOrFail($id);

        $imageName = $product->image; // giữ ảnh cũ
        if ($request->hasFile('image')) {
            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('productimg'), $imageName);
        }

        $product->update([
            'name' => $request->name,
            'price' => $request->price,
            'quantity' => $request->quantity,
            'image' => $imageName,
        ]);

        return redirect()->route('products.index')
            ->with('success', 'Cập nhật sản phẩm thành công!');
    }

    // Xóa
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Xóa sản phẩm thành công!');
    }

    // Trang shop hiển thị cho khách
    public function shop()
    {
        $products = Product::paginate(9);
        return view('Product', compact('products'));
    }
    // Lọc sản phẩm theo giá
    public function filter(Request $request)
    {
        $maxPrice = $request->input('maxPrice', 0);
        $products = Product::when($maxPrice > 0, function ($query) use ($maxPrice) {
            $query->where('price', '<=', $maxPrice);
        })->paginate(12);

        return view('Product', compact('products', 'maxPrice'));
    }
    public function byCategory($id)
{
    $category = Category::findOrFail($id);
    $products = Product::where('category_id', $id)->get();

    return view('products.by-category', compact('category', 'products'));
}

}
