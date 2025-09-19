<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function info()
    {
        $user = Auth::user();
        return view('user.info', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        // Validate dữ liệu
        $request->validate([
            'name' => 'required|string|max:255',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Cập nhật tên
        $user->name = $request->name;

        // Nếu có upload ảnh mới
        if ($request->hasFile('avatar')) {
            // Xóa avatar cũ nếu có
            if ($user->avatar && Storage::exists('public/avatars/'.$user->avatar)) {
                Storage::delete('public/avatars/'.$user->avatar);
            }

            // Lưu avatar mới
            $file = $request->file('avatar');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->storeAs('public/avatars', $filename);

            $user->avatar = $filename;
        }

        $user->save();

        return back()->with('success', 'Cập nhật thông tin thành công!');
    }
}
