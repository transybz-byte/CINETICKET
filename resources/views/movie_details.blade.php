@extends('layouts.app')
@section('content')
<style>
    .seat { cursor: pointer; transition: 0.2s; }
    .seat:not(.booked):hover { background-color: #d1d5db; }
    .seat.selected { background-color: #10b981 !important; color: white; border-color: #10b981; }
    .seat.booked { background-color: #ef4444; color: white; border-color: #ef4444; cursor: not-allowed; opacity: 0.5; }
</style>

<div class="max-w-6xl mx-auto">
    <a href="/" class="inline-flex items-center text-blue-600 hover:underline mb-4 font-medium">
        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        Trở về trang chủ
    </a>

    <div class="bg-gray-900 text-white rounded-2xl shadow-xl overflow-hidden mb-8">
        <div class="flex flex-col md:flex-row">
            <div class="w-full md:w-1/3 lg:w-1/4">
                <img src="{{ $movie->poster_url ?? $movie->image ?? 'https://placehold.co/400x600?text=No+Image' }}" alt="{{ $movie->title }}" class="w-full h-full object-cover">
            </div>

            <div class="w-full md:w-2/3 lg:w-3/4 p-8 flex flex-col justify-center">
                <div class="flex items-center gap-3 mb-4">
                    <span class="bg-blue-600 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">{{ $categoryName }}</span>
                    @if($movie->rating)
                        <span class="flex items-center text-yellow-400 font-bold text-sm">⭐ {{ $movie->rating }}/10</span>
                    @endif
                </div>
                
                <h1 class="text-4xl font-black text-white mb-6">{{ $movie->title ?? $movie->name }}</h1>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-4 gap-x-8 text-sm mb-6 text-gray-300">
                    <p><span class="font-bold text-gray-400 block mb-1">Năm phát hành</span> {{ $movie->release_year ?? 'Đang cập nhật' }}</p>
                    <p><span class="font-bold text-gray-400 block mb-1">Thời lượng</span> {{ $movie->duration ?? '120' }} phút</p>
                    <p><span class="font-bold text-gray-400 block mb-1">Đạo diễn</span> {{ $movie->director ?? 'Đang cập nhật' }}</p>
                    <p><span class="font-bold text-gray-400 block mb-1">Diễn viên</span> {{ $movie->cast ?? 'Đang cập nhật' }}</p>
                </div>

                <div>
                    <h3 class="text-lg font-bold text-gray-100 mb-2">Nội dung phim</h3>
                    <p class="text-gray-400 leading-relaxed text-sm text-justify">
                        {{ $movie->description ?? 'Chưa có thông tin nội dung cho bộ phim này.' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow border border-gray-200 p-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-4">Lịch Chiếu & Đặt Vé</h2>

        <form action="/confirm-payment" method="POST" id="bookingForm" class="space-y-6">
            @csrf
            <input type="hidden" name="movie" value="{{ $movie->title ?? $movie->name }}">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">1. Chọn Cụm Rạp</label>
                    <select name="cinema" class="w-full border border-gray-300 p-3 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500">
                        <option value="CGV Vincom Bình Dương">CGV Vincom Bình Dương</option>
                        <option value="Lotte Cinema Dĩ An">Lotte Cinema Dĩ An</option>
                        <option value="Galaxy Bến Cát">Galaxy Bến Cát</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">2. Chọn Suất Chiếu</label>
                    <select name="time" class="w-full border border-gray-300 p-3 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500">
                        <option value="19:00 Hôm nay">19:00 Hôm nay</option>
                        <option value="21:30 Hôm nay">21:30 Hôm nay</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">3. Mua Combo Bắp Nước</label>
                    <select name="combo" id="combo-select" class="w-full border border-gray-300 p-3 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500" onchange="calculateTotal()">
                        <option value="Không lấy combo" data-price="0">Không lấy combo (+0đ)</option>
                        <option value="1 Bắp + 1 Nước" data-price="65000">1 Bắp + 1 Nước (+65.000đ)</option>
                        <option value="1 Bắp + 2 Nước" data-price="85000">1 Bắp + 2 Nước (+85.000đ)</option>
                    </select>
                </div>
            </div>

            <div class="mt-8 border-t pt-8">
                <label class="block text-sm font-bold text-gray-700 mb-4 text-center">4. Chọn Ghế Ngồi</label>
                
                <div class="w-full max-w-xl mx-auto bg-gray-300 text-gray-600 text-center py-2 rounded-t-lg text-xs font-bold tracking-[0.3em] mb-8 shadow-inner">
                    MÀN HÌNH CHIẾU
                </div>

                <div class="flex flex-col items-center gap-2 mb-6" id="seat-map">
                    @php $rows = ['A','B','C','D','E','F','G']; @endphp
                    @foreach($rows as $row)
                        <div class="flex gap-2 items-center">
                            <span class="w-4 font-bold text-gray-400 text-xs">{{ $row }}</span>
                            <div class="flex gap-1.5">
                                @for($i=1; $i<=4; $i++)
                                    @php $seatId = $row.$i; @endphp
                                    <div class="seat w-8 h-8 border border-gray-300 rounded flex items-center justify-center font-bold text-xs text-gray-700 {{ in_array($seatId, $bookedSeats) ? 'booked' : '' }}" data-id="{{ $seatId }}">{{ $i }}</div>
                                @endfor
                            </div>
                            <div class="w-8"></div> <div class="flex gap-1.5">
                                @for($i=5; $i<=8; $i++)
                                    @php $seatId = $row.$i; @endphp
                                    <div class="seat w-8 h-8 border border-gray-300 rounded flex items-center justify-center font-bold text-xs text-gray-700 {{ in_array($seatId, $bookedSeats) ? 'booked' : '' }}" data-id="{{ $seatId }}">{{ $i }}</div>
                                @endfor
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="flex justify-center gap-6 mb-8 text-xs font-bold text-gray-600">
                    <div class="flex items-center gap-2"><div class="w-4 h-4 border border-gray-300 rounded"></div> Trống</div>
                    <div class="flex items-center gap-2"><div class="w-4 h-4 bg-green-500 rounded"></div> Đang chọn</div>
                    <div class="flex items-center gap-2"><div class="w-4 h-4 bg-red-500 rounded opacity-50"></div> Đã bán</div>
                </div>
            </div>

            <div class="bg-gray-50 border border-gray-200 p-6 rounded-xl flex flex-col md:flex-row justify-between items-center gap-4">
                <input type="hidden" name="seats" id="seats-input" required>
                <input type="hidden" name="total_price" id="total-price-input" value="0">

                <div class="text-center md:text-left">
                    <p class="text-sm text-gray-500 mb-1">Ghế đang chọn:</p>
                    <p id="seats-display" class="font-bold text-blue-600 text-lg">Chưa chọn</p>
                </div>
                
                <div class="text-center md:text-left">
                    <p class="text-sm text-gray-500 mb-1">Tổng thanh toán:</p>
                    <p id="price-display" class="font-black text-red-600 text-3xl">0đ</p>
                </div>

                <button type="button" onclick="submitBooking()" class="w-full md:w-auto px-10 py-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg shadow-lg transition">
                    TIẾP TỤC THANH TOÁN
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const SEAT_PRICE = 75000;
    let selectedSeats = [];

    document.querySelectorAll('.seat:not(.booked)').forEach(seat => {
        seat.addEventListener('click', function() {
            this.classList.toggle('selected');
            const seatId = this.getAttribute('data-id');

            if (this.classList.contains('selected')) {
                selectedSeats.push(seatId);
            } else {
                selectedSeats = selectedSeats.filter(s => s !== seatId);
            }

            document.getElementById('seats-input').value = selectedSeats.join(', ');
            document.getElementById('seats-display').innerText = selectedSeats.length > 0 ? selectedSeats.join(', ') : 'Chưa chọn';
            calculateTotal();
        });
    });

    function calculateTotal() {
        const comboSelect = document.getElementById('combo-select');
        const comboPrice = parseInt(comboSelect.options[comboSelect.selectedIndex].getAttribute('data-price') || 0);
        // Chỉ tính tiền khi đã chọn ghế
        const total = selectedSeats.length > 0 ? (selectedSeats.length * SEAT_PRICE) + comboPrice : 0;

        document.getElementById('total-price-input').value = total;
        document.getElementById('price-display').innerText = new Intl.NumberFormat('vi-VN').format(total) + 'đ';
    }

    function submitBooking() {
        if(selectedSeats.length === 0) {
            alert("Vui lòng click chọn ít nhất 1 ô ghế trống trên sơ đồ!");
            return;
        }
        document.getElementById('bookingForm').submit();
    }
</script>
@endsection