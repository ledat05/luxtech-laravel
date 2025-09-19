@extends('layouts.admin')
@section('content')
<h2 class="text-2xl font-bold mb-6">Quản lý người dùng</h2>

<a href="{{ route('admin.users.create') }}" 
   class="bg-yellow-500 text-black px-4 py-2 rounded mb-4 inline-block">
   ➕ Thêm user
</a>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 mb-4 rounded">
        {{ session('success') }}
    </div>
@endif

<table class="w-full border text-left">
    <thead class="bg-gray-200">
        <tr>
            <th class="p-2">ID</th>
            <th class="p-2">Tên</th>
            <th class="p-2">Email</th>
            <th class="p-2">Hành động</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $user)
        <tr class="border-b">
            <td class="p-2">{{ $user->id }}</td>
            <td class="p-2">{{ $user->name }}</td>
            <td class="p-2">{{ $user->email }}</td>
            <td class="p-2 space-x-2">
                <a href="{{ route('admin.users.edit', $user->id) }}" 
                   class="bg-blue-500 text-white px-3 py-1 rounded">✏️ Sửa</a>
                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Xóa user này?')" 
                            class="bg-red-500 text-white px-3 py-1 rounded">🗑️ Xóa</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="mt-4">
    {{ $users->links() }}
</div>
@endsection
