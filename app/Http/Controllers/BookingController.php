<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\Movie;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function home(Request $request) { 
        $query = Movie::query();

        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $query->where('title', 'LIKE', '%' . $searchTerm . '%');
        }

        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }

        $movies = $query->get();
        $categories = DB::table('categories')->get();

        return view('welcome', compact('movies', 'categories')); 
    }

    // --- HÀM CHI TIẾT PHIM GỘP LUÔN LOGIC ĐẶT VÉ ---
    public function movieDetails($id) {
        $movie = Movie::findOrFail($id);
        
        $category = Category::find($movie->category_id);
        $categoryName = $category ? $category->name : 'Đang cập nhật';

        // Logic chặn ghế trùng
        $movieName = $movie->title ?? $movie->name;
        $soldTickets = Ticket::where('movie', $movieName)->pluck('seats')->toArray();
        $bookedSeats = [];
        
        foreach($soldTickets as $seatsStr) {
            if ($seatsStr) {
                $seatsArray = array_map('trim', explode(',', $seatsStr));
                $bookedSeats = array_merge($bookedSeats, $seatsArray);
            }
        }

        return view('movie_details', compact('movie', 'categoryName', 'bookedSeats'));
    }

    public function autoBook($movie_id = null) {
        $movie = $movie_id ? Movie::find($movie_id) : Movie::first();
        $movieName = $movie->title ?? $movie->name ?? 'Phim gợi ý';

        $soldTickets = Ticket::where('movie', $movieName)->pluck('seats')->toArray();
        $bookedSeats = [];
        foreach($soldTickets as $seatsStr) {
            if ($seatsStr) {
                $seatsArray = array_map('trim', explode(',', $seatsStr));
                $bookedSeats = array_merge($bookedSeats, $seatsArray);
            }
        }
        
        $suggestion = [
            'movie' => $movieName, 
            'cinema' => 'CGV Vincom Bình Dương',
            'time' => '19:00',
            'seats' => 'G4, G5',
            'combo' => '1 Bắp + 2 Nước',
            'total_price' => 150000
        ];
        return view('one_touch_booking', compact('suggestion', 'bookedSeats'));
    }

    public function confirmPayment(Request $request) {
        $qrCode = 'QR_' . Str::random(10);
        
        Ticket::create([
            'movie' => $request->movie,
            'cinema' => $request->cinema,
            'time' => $request->time,
            'seats' => $request->seats,
            'combo' => $request->combo ?? 'Không lấy combo',
            'total_price' => $request->total_price ?? 150000, 
            'qr_code' => $qrCode,
            'status' => 'paid'
        ]);

        return redirect('/my-tickets')->with('success', 'Thanh toán thành công! Vé đã được lưu.');
    }

    public function myTickets() {
        $tickets = Ticket::orderBy('created_at', 'desc')->get();
        return view('tickets', compact('tickets'));
    }

    public function processChat(Request $request) {
        $userMessage = mb_strtolower($request->input('message'), 'UTF-8');
        $movies = Movie::all();
        $foundMovie = null;

        foreach ($movies as $movie) {
            $movieName = mb_strtolower($movie->title, 'UTF-8');
            if (str_contains($userMessage, $movieName)) {
                $foundMovie = $movie;
                break;
            }
        }

        if ($foundMovie) {
            $movieTitle = $foundMovie->title;
            
            $html = '<div class="bg-blue-50 p-3 rounded-lg border border-blue-200 mt-2 text-sm text-gray-800 shadow-sm">';
            $html .= '<p class="mb-2">Dạ em thấy anh muốn xem phim <b>' . $movieTitle . '</b>. Trợ lý AI đã chuẩn bị sẵn suất chiếu và ghế đẹp nhất cho mình rồi ạ!</p>';
            $html .= '<a href="/auto-book/' . $foundMovie->id . '" class="inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition w-full shadow text-center">⚡ XEM GỢI Ý 1 CHẠM</a>';
            $html .= '</div>';

            return response()->json(['reply' => $html]);
        }

        return response()->json([
            'reply' => '<div class="bg-gray-100 p-3 rounded-lg text-sm text-gray-800">Dạ em là trợ lý CineVerse AI. Anh muốn đặt vé phim gì hôm nay ạ? (Ví dụ: "Mình muốn xem phim Mai")</div>'
        ]);
    }
}