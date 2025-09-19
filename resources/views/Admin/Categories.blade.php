@extends('layouts.Admin')

@section('content')
<div class="container mx-auto p-6">
    <!-- Header: tiêu đề + nút thêm mới -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Danh sách thể loại</h2>
        <a href="{{ route('admin.categories.create') }}" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">+
        Thêm danh mục</a>
    </div>
    </div>

    <!-- Bảng danh sách -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full border text-left">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-3 border">#</th>
                    <th class="p-3 border">Tên thể loại</th>
                    <th class="p-3 border">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $cat)
                    <tr class="hover:bg-gray-50">
                        <td class="p-3 border">{{ $cat->id }}</td>
                        <td class="p-3 border">{{ $cat->name }}</td>
                        <td class="p-3 border flex gap-2">
                            <!-- Nút sửa -->
                            <a href="{{ route('admin.categories.edit', $cat->id) }}" 
                               class="bg-yellow-400 text-black px-3 py-1 rounded hover:bg-yellow-500">
                                Sửa
                            </a>

                            <!-- Nút xoá -->
                            <form action="{{ route('admin.categories.destroy', $cat->id) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('Xoá thể loại này?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">
                                    Xoá
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center p-4 text-gray-500">Chưa có thể loại nào</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
