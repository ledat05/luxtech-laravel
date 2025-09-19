@extends('layouts.layout')

@section('content')
<div class="container mx-auto py-6">
    <h2 class="text-2xl font-bold mb-6">Thông tin người dùng</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow-md rounded-lg p-6 max-w-lg mx-auto">
        <form action="{{ route('user.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Avatar -->
            <div class="flex items-center space-x-4 mb-4">
                <img src="{{ $user->avatar ? asset('storage/avatars/'.$user->avatar) : asset('img/default-avatar.png') }}"
                     class="w-16 h-16 rounded-full border">
                <input type="file" name="avatar" class="border rounded p-2">
            </div>

            <!-- Tên -->
            <div class="mb-4">
                <label class="block font-medium">Tên</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                       class="w-full border rounded p-2">
            </div>

            <!-- Email -->
            <div class="mb-4">
                <label class="block font-medium">Email</label>
                <input type="text" value="{{ $user->email }}" class="w-full border rounded p-2 bg-gray-100" disabled>
            </div>

            <!-- Ngày tạo -->
            <p class="text-gray-600 mb-4">
                <strong>Ngày tạo:</strong> {{ $user->created_at->format('d/m/Y H:i') }}
            </p>

            <!-- Submit -->
            <button type="submit"
                class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                Cập nhật
            </button>
        </form>
    </div>
</div>
@endsection
