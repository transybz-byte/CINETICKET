@extends('layouts.app')
@section('content')
<div class="max-w-7xl mx-auto">
    <div class="bg-blue-600 rounded-2xl p-8 text-white text-center shadow-md mb-8">
        <h1 class="text-3xl font-black mb-2">Hệ thống Đặt Vé CineVerse AI</h1>
        <p class="text-blue-100 text-sm">Trải nghiệm đặt vé siêu tốc với trợ lý trí tuệ nhân tạo.</p>
    </div>

    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-200 mb-8">
        <form action="/" method="GET" class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nhập tên phim bạn muốn xem..." class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
            </div>
            <div class="w-full sm:w-64">
                <select name="category" class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-blue-500 bg-white">
                    <option value="">Tất cả thể loại</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="bg-gray-800 hover:bg-black text-white font-bold py-3 px-8 rounded-lg shadow transition flex items-center justify-center gap-2">
                TÌM KIẾM
            </button>
            @if(request('search') || request('category'))
                <a href="/" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-3 px-6 rounded-lg transition flex items-center justify-center">
                    Hủy
                </a>
            @endif
        </form>
    </div>

    <div class="flex justify-between items-end mb-6 border-b pb-2">
        <h2 class="text-2xl font-bold text-gray-800">
            @if(request('search') || request('category'))
                Kết quả tìm kiếm ({{ $movies->count() }} phim)
            @else
                Phim Đang Chiếu
            @endif
        </h2>
    </div>

    @if($movies->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($movies as $movie)
            <div class="bg-white rounded-xl overflow-hidden shadow border flex flex-col justify-between hover:shadow-lg transition group">
                <a href="/movie/{{ $movie->id }}" class="block">
                    <div class="h-80 bg-gray-200 overflow-hidden relative">
                        <img src="{{ $movie->poster_url ?? $movie->image ?? 'https://placehold.co/400x600?text=No+Image' }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    </div>
                </a>
                <div class="p-4 flex-1 flex flex-col justify-between">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 line-clamp-2">
                        <a href="/movie/{{ $movie->id }}" class="hover:text-blue-600">{{ $movie->title }}</a>
                    </h3>
                    
                    <div class="mt-auto">
                        <a href="/movie/{{ $movie->id }}" class="block w-full text-center bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold py-2.5 rounded transition">
                            XEM CHI TIẾT
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-20 bg-white rounded-xl border border-gray-200 shadow-sm">
            <span class="text-6xl block mb-4 opacity-50">🎬</span>
            <h3 class="text-xl font-bold text-gray-600 mb-2">Không tìm thấy bộ phim nào!</h3>
            <p class="text-gray-400">Thử tìm với từ khóa khác hoặc chọn thể loại khác xem sao.</p>
        </div>
    @endif
</div>
@endsection