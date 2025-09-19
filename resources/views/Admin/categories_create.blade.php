@extends('layouts.Admin')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-2xl font-bold mb-6">Thêm thể loại mới</h2>

    <div class="bg-white p-6 rounded-lg shadow">
        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf

            <!-- Tên thể loại -->
            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Tên thể loại</label>
                <input type="text" name="name" value="{{ old('name') }}" 
                       class="border rounded px-3 py-2 w-full" required>
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Icon -->
           

            <!-- Buttons -->
            <div class="flex justify-between">
                <a href="{{ route('admin.categories.index') }}" 
                   class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                    Quay lại
                </a>
                <button type="submit" 
                        class="px-4 py-2 bg-gray-600 text-black rounded hover:bg-gray-700">
                    Lưu thể loại
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
