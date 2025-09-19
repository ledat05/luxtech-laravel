@extends('layouts.layout')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Thông tin người dùng
    </h2>
@endsection

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <p>Xin chào, {{ Auth::user()->name }}</p>
            </div>
        </div>
    </div>
@endsection
