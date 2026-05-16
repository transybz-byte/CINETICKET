@extends('layouts.app')
@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6 border-b pb-4">
        <h2 class="text-2xl font-bold text-gray-800">Lịch sử đặt vé</h2>
        <p class="text-gray-500 text-sm">Các vé mới đặt sẽ hiển thị trên cùng</p>
    </div>

    @if(session('success'))
    <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg font-bold">
        {{ session('success') }}
    </div>
    @endif

    <div class="space-y-4">
        @forelse($tickets as $ticket)
        <div class="bg-white border border-gray-200 rounded-lg p-5 shadow-sm hover:shadow-md transition">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center border-b border-gray-100 pb-3 mb-3 gap-2">
                <div>
                    <h3 class="text-xl font-bold text-blue-700">{{ $ticket->movie }}</h3>
                    <p class="text-sm text-gray-600">{{ $ticket->cinema }}</p>
                </div>
                <div class="flex flex-col items-end">
                    <span class="bg-green-100 text-green-700 text-xs font-bold px-3 py-1 rounded-full">✓ Đã thanh toán</span>
                    <span class="text-xs text-gray-400 mt-1" title="{{ $ticket->created_at->format('d/m/Y H:i:s') }}">
                        Đặt {{ $ticket->created_at->diffForHumans() }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
                <div>
                    <p class="text-gray-400 text-xs mb-1">GIỜ CHIẾU</p>
                    <p class="font-semibold text-gray-800">{{ $ticket->time }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-xs mb-1">GHẾ NGỒI</p>
                    <p class="font-bold text-green-600">{{ $ticket->seats }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-xs mb-1">TỔNG TIỀN</p>
                    <p class="font-bold text-red-500">{{ number_format($ticket->total_price) }}đ</p>
                </div>
                <div>
                    <p class="text-gray-400 text-xs mb-1">MÃ QR</p>
                    <p class="font-mono font-bold bg-gray-100 px-2 py-1 rounded text-center inline-block">{{ $ticket->qr_code }}</p>
                </div>
            </div>
            
            @if($ticket->combo && $ticket->combo !== 'Không' && $ticket->combo !== 'Không lấy combo')
            <div class="mt-3 pt-3 border-t border-gray-50 border-dashed text-sm">
                <span class="text-gray-500">🍿 Combo:</span> <span class="font-medium">{{ $ticket->combo }}</span>
            </div>
            @endif
        </div>
        
        @empty
        <div class="text-center py-10 bg-white rounded-lg border border-gray-200">
            <p class="text-gray-500 mb-4">Bạn chưa có lịch sử đặt vé nào.</p>
            <a href="/" class="bg-blue-600 text-white px-6 py-2 rounded font-bold hover:bg-blue-700">Đặt vé ngay</a>
        </div>
        @endforelse
    </div>
</div>
@endsection