@extends('layouts.app')
@section('content')
<style>
    .seat { cursor: pointer; transition: 0.2s; }
    .seat:not(.booked):hover { background-color: #d1d5db; }
    .seat.selected { background-color: #10b981 !important; color: white; border-color: #10b981; }
    .seat.booked { background-color: #ef4444; color: white; border-color: #ef4444; cursor: not-allowed; opacity: 0.5; }
</style>

<div class="max-w-3xl mx-auto bg-white rounded-xl shadow p-6 border">
    <div class="mb-6 border-b pb-2">
        <span class="text-xs font-bold text-blue-600 uppercase">Đang tiến hành đặt vé</span>
        <h2 class="text-2xl font-black text-gray-900">{{ $movie->title ?? $movie->name }}</h2>
    </div>

    <div class="w-full bg-gray-700 text-white text-center py-1.5 rounded text-xs font-bold tracking-[0.3em] mb-8 shadow-inner">
        MÀN HÌNH CHIẾU
    </div>

    <div class="flex flex-col items-center gap-2 mb-6" id="seat-map">
        @php
            $rows = ['A','B','C','D','E','F','G'];
        @endphp
        @foreach($rows as $row)
            <div class="flex gap-2 items-center">
                <span class="w-4 font-bold text-gray-400 text-xs">{{ $row }}</span>
                <div class="flex gap-1.5">
                    @for($i=1; $i<=4; $i++)
                        @php $seatId = $row.$i; @endphp
                        <div class="seat w-8 h-8 border border-gray-300 rounded flex items-center justify-center font-bold text-xs text-gray-700 {{ in_array($seatId, $bookedSeats) ? 'booked' : '' }}" data-id="{{ $seatId }}">{{ $i }}</div>
                    @endfor
                </div>
                <div class="w-6"></div>
                <div class="flex gap-1.5">
                    @for($i=5; $i<=8; $i++)
                        @php $seatId = $row.$i; @endphp
                        <div class="seat w-8 h-8 border border-gray-300 rounded flex items-center justify-center font-bold text-xs text-gray-700 {{ in_array($seatId, $bookedSeats) ? 'booked' : '' }}" data-id="{{ $seatId }}">{{ $i }}</div>
                    @endfor
                </div>
            </div>
        @endforeach
    </div>

    <div class="flex justify-center gap-6 mb-8 text-xs font-bold text-gray-600">
        <div class="flex items-center gap-2"><div class="w-4 h-4 border border-gray-300 rounded"></div> Ghế trống</div>
        <div class="flex items-center gap-2"><div class="w-4 h-4 bg-green-500 rounded"></div> Đang chọn</div>
        <div class="flex items-center gap-2"><div class="w-4 h-4 bg-red-500 rounded opacity-50"></div> Đã bán</div>
    </div>

    <form action="/confirm-payment" method="POST" id="bookingForm" class="space-y-4 pt-4 border-t">
        @csrf
        <input type="hidden" name="movie" value="{{ $movie->title ?? $movie->name }}">
        
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-gray-500 mb-1">CỤM RẠP</label>
                <select name="cinema" class="w-full border p-2 rounded text-sm bg-gray-50">
                    <option value="CGV Vincom Bình Dương">CGV Vincom Bình Dương</option>
                    <option value="Lotte Cinema Dĩ An">Lotte Cinema Dĩ An</option>
                    <option value="Galaxy Bến Cát">Galaxy Bến Cát</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-500 mb-1">SUẤT CHIẾU</label>
                <select name="time" class="w-full border p-2 rounded text-sm bg-gray-50">
                    <option value="19:00 Hôm nay">19:00 Hôm nay</option>
                    <option value="21:30 Hôm nay">21:30 Hôm nay</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-gray-500 mb-1">COMBO BẮP NƯỚC</label>
            <select name="combo" id="combo-select" class="w-full border p-2 rounded text-sm bg-gray-50" onchange="calculateTotal()">
                <option value="Không lấy combo" data-price="0">Không lấy combo (+0đ)</option>
                <option value="1 Bắp + 1 Nước" data-price="65000">1 Bắp + 1 Nước (+65.000đ)</option>
                <option value="1 Bắp + 2 Nước" data-price="85000">1 Bắp + 2 Nước (+85.000đ)</option>
            </select>
        </div>

        <input type="hidden" name="seats" id="seats-input" required>
        <input type="hidden" name="total_price" id="total-price-input" value="0">

        <div class="bg-blue-50 p-4 rounded-lg flex justify-between items-center text-sm font-bold text-gray-700 mt-4">
            <p>Ghế chọn: <span id="seats-display" class="text-blue-600">Chưa chọn</span></p>
            <p>Tổng tiền: <span id="price-display" class="text-red-500 text-lg">0đ</span></p>
        </div>

        <button type="button" onclick="submitBooking()" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg shadow transition mt-2">
            XÁC NHẬN MUA VÉ
        </button>
    </form>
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
        const total = (selectedSeats.length * SEAT_PRICE) + comboPrice;

        document.getElementById('total-price-input').value = total;
        document.getElementById('price-display').innerText = new Intl.NumberFormat('vi-VN').format(total) + 'đ';
    }

    function submitBooking() {
        if(selectedSeats.length === 0) {
            alert("Vui lòng click chọn ít nhất 1 ô ghế trống!");
            return;
        }
        document.getElementById('bookingForm').submit();
    }
</script>
@endsection