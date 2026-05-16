@extends('layouts.app')
@section('content')
<style>
    .seat { cursor: pointer; transition: 0.2s; }
    .seat:not(.booked):hover { background-color: #d1d5db; }
    .seat.selected { background-color: #10b981 !important; color: white; border-color: #10b981; }
    .seat.booked { background-color: #ef4444; color: white; border-color: #ef4444; cursor: not-allowed; opacity: 0.5; }
</style>

<div class="max-w-md mx-auto bg-white rounded-xl shadow p-6 border">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-bold text-gray-800">Trợ lý AI Đề xuất</h2>
        <button type="button" onclick="toggleEdit()" class="text-blue-600 text-xs font-bold border border-blue-600 px-2.5 py-1 rounded hover:bg-blue-50 transition">Sửa gợi ý</button>
    </div>

    <form action="/confirm-payment" method="POST" id="booking-form">
        @csrf
        
        <div id="display-mode" class="bg-blue-50 border-2 border-blue-500 rounded-lg p-5 mb-6">
            <h3 class="text-2xl font-black mb-2 text-blue-950" id="txt-movie">{{ $suggestion['movie'] }}</h3>
            <div class="space-y-1 text-sm text-gray-700">
                <p>Rạp: <b id="txt-cinema">{{ $suggestion['cinema'] }}</b></p>
                <p>Giờ: <b id="txt-time">{{ $suggestion['time'] }}</b></p>
                <p>Ghế: <b id="txt-seats" class="text-green-600 font-bold">{{ $suggestion['seats'] }}</b></p>
                <p>Combo: <b id="txt-combo">{{ $suggestion['combo'] }}</b></p>
            </div>
        </div>

        <div id="edit-mode" class="hidden bg-gray-50 border border-gray-300 rounded-lg p-4 mb-6 space-y-4">
            <div>
                <label class="text-xs font-bold text-gray-500 block mb-1">Chọn lại ghế</label>
                <div class="grid grid-cols-8 gap-1 bg-white p-2 border rounded shadow-inner" id="seat-map-edit">
                    @php
                        $rows = ['A','B','C','D','E','F','G'];
                        $suggestedSeats = array_map('trim', explode(',', $suggestion['seats']));
                    @endphp
                    @foreach($rows as $row)
                        @for($i=1; $i<=8; $i++)
                            @php
                                $seatId = $row.$i;
                                // Kiểm tra ghế đã bán từ database truyền ra
                                $classes = in_array($seatId, $bookedSeats) ? 'booked' : (in_array($seatId, $suggestedSeats) ? 'selected' : '');
                            @endphp
                            <div class="seat h-6 border rounded flex items-center justify-center font-bold text-[9px] text-gray-700 {{ $classes }}" data-id="{{ $seatId }}">{{ $i }}</div>
                        @endfor
                    @endforeach
                </div>
                <input type="hidden" name="seats" id="edit-seats-input" value="{{ $suggestion['seats'] }}">
            </div>

            <div>
                <label class="text-xs font-bold text-gray-500">Đổi rạp</label>
                <select name="cinema" class="w-full border rounded p-2 text-xs mt-1 bg-white" onchange="updateText('cinema', this.value)">
                    <option value="CGV Vincom Bình Dương" selected>CGV Vincom Bình Dương</option>
                    <option value="Lotte Cinema Dĩ An">Lotte Cinema Dĩ An</option>
                    <option value="Galaxy Bến Cát">Galaxy Bến Cát</option>
                </select>
            </div>
            
            <input type="hidden" name="movie" value="{{ $suggestion['movie'] }}">
            <input type="hidden" name="time" value="{{ $suggestion['time'] }}">
            <input type="hidden" name="combo" value="{{ $suggestion['combo'] }}">
            <input type="hidden" name="total_price" id="total-price-input" value="{{ $suggestion['total_price'] }}">
        </div>

        <button type="submit" id="btn-submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-xl shadow-md transition">
            CHỐT ĐƠN 1 CHẠM (<span id="price-display-btn">{{ number_format($suggestion['total_price']) }}</span>đ)
        </button>
    </form>
</div>

<script>
    const ticketPrice = 75000;
    let currentSeats = "{{ $suggestion['seats'] }}".split(',').map(s => s.trim()).filter(s => s);

    function toggleEdit() {
        document.getElementById('display-mode').classList.toggle('hidden');
        document.getElementById('edit-mode').classList.toggle('hidden');
    }

    function updateText(id, value) {
        document.getElementById('txt-' + id).innerText = value;
    }

    document.querySelectorAll('#seat-map-edit .seat:not(.booked)').forEach(seat => {
        seat.addEventListener('click', function() {
            this.classList.toggle('selected');
            const seatId = this.getAttribute('data-id');

            if (this.classList.contains('selected')) {
                if (!currentSeats.includes(seatId)) currentSeats.push(seatId);
            } else {
                currentSeats = currentSeats.filter(s => s !== seatId);
            }

            const seatsStr = currentSeats.join(', ');
            document.getElementById('edit-seats-input').value = seatsStr;
            updateText('seats', seatsStr || 'Chưa chọn');

            const newTotal = currentSeats.length * ticketPrice;
            document.getElementById('total-price-input').value = newTotal;
            document.getElementById('price-display-btn').innerText = new Intl.NumberFormat('vi-VN').format(newTotal);
        });
    });
</script>
@endsection