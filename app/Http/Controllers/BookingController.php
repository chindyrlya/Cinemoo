<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Cinema;
use App\Models\Movie;
use App\Models\Booking;
use App\Models\BookedSeat;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;

class BookingController extends Controller
{
    /** Konfigurasi layout kursi: baris A-H, kolom 1-12 */
    private function seatLayout(): array
    {
        $rows = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
        $cols = range(1, 12);
        $vipRows = ['A', 'B']; // baris A & B = VIP (sesuai warna kuning di desain)

        $layout = [];
        foreach ($rows as $row) {
            $seats = [];
            foreach ($cols as $col) {
                $seats[] = [
                    'code' => $row . $col,
                    'is_vip' => in_array($row, $vipRows),
                ];
            }
            $layout[$row] = $seats;
        }
        return $layout;
    }

    /** Halaman pilih kursi: /seats/{movie}/{time} */
    public function seats(Request $request, string $movie, string $time)
    {
        $cinemaName = $request->query('cinema');
        $date = $request->query('date');

        $movieModel = Movie::where('title', $movie)->firstOrFail();
        $cinemaModel = Cinema::where('name', $cinemaName)->firstOrFail();
        $showDate = Carbon::parse($date)->format('Y-m-d');

        $schedule = Schedule::where('movie_id', $movieModel->id)
            ->where('cinema_id', $cinemaModel->id)
            ->where('show_date', $showDate)
            ->whereTime('show_time', $time)
            ->firstOrFail();

        $takenSeats = BookedSeat::where('schedule_id', $schedule->id)
            ->pluck('seat_code')
            ->toArray();

        $layout = $this->seatLayout();

        return view('booking.seats', [
            'movie' => $movieModel,
            'cinema' => $cinemaModel,
            'schedule' => $schedule,
            'layout' => $layout,
            'takenSeats' => $takenSeats,
            'dateLabel' => Carbon::parse($date)->translatedFormat('d F Y'),
            'timeLabel' => $time,
        ]);
    }

    /** Simpan kursi pilihan ke session lalu lanjut ke checkout */
    public function chooseSeats(Request $request)
    {
        $request->validate([
            'movie' => 'required|string',
            'cinema' => 'required|string',
            'date' => 'required|string',
            'time' => 'required|string',
            'seats' => 'required|string', // "E10,E11"
        ]);

        return redirect()->route('checkout.payment', [
            'movie' => $request->movie,
            'cinema' => $request->cinema,
            'date' => $request->date,
            'time' => $request->time,
            'seats' => $request->seats,
        ]);
    }

    /** Halaman checkout: pilih metode pembayaran */
    public function checkout(Request $request)
    {
        $data = $this->resolveBookingContext($request);

        return view('booking.checkout', $data);
    }

    /** Proses checkout -> tampilkan QR pembayaran */
    public function processPayment(Request $request)
    {
        $request->validate([
            'movie' => 'required|string',
            'cinema' => 'required|string',
            'date' => 'required|string',
            'time' => 'required|string',
            'seats' => 'required|string',
            'payment_method' => 'required|string',
        ]);

        return view('booking.qris', $this->resolveBookingContext($request));
    }

    /** Tombol "Saya Sudah Bayar" -> simpan booking ke DB lalu tampilkan e-ticket */
    public function confirmPayment(Request $request)
    {
        $request->validate([
            'movie' => 'required|string',
            'cinema' => 'required|string',
            'date' => 'required|string',
            'time' => 'required|string',
            'seats' => 'required|string',
            'payment_method' => 'required|string',
        ]);

        $context = $this->resolveBookingContext($request);
        $schedule = $context['schedule'];
        $seatCodes = explode(',', $request->seats);

        $invoice = 'INV/' . now()->format('Ymd') . '/' . strtoupper(Str::random(6));
        $ticketCode = 'CM-' . strtoupper(Str::random(8));

        $booking = Booking::create([
            'invoice_number' => $invoice,
            'schedule_id' => $schedule->id,
            'seats' => $request->seats,
            'ticket_count' => count($seatCodes),
            'total_price' => $context['totalPrice'],
            'payment_method' => $request->payment_method,
            'status' => 'paid',
            'ticket_code' => $ticketCode,
            'paid_at' => now(),
        ]);

        foreach ($seatCodes as $code) {
            BookedSeat::firstOrCreate(
                ['schedule_id' => $schedule->id, 'seat_code' => $code],
                ['booking_id' => $booking->id]
            );
        }

        return redirect()->route('checkout.success', ['booking' => $booking->id]);
    }

    /** Halaman sukses dengan e-ticket */
    public function success(Booking $booking)
    {
        $booking->load('schedule.movie', 'schedule.cinema');

        return view('booking.success', compact('booking'));
    }

    /** Helper: bangun context (movie, cinema, schedule, harga) dari query string */
    private function resolveBookingContext(Request $request): array
    {
        $movie = Movie::where('title', $request->movie)->firstOrFail();
        $cinema = Cinema::where('name', $request->cinema)->firstOrFail();
        $showDate = Carbon::parse($request->date)->format('Y-m-d');

        $schedule = Schedule::where('movie_id', $movie->id)
            ->where('cinema_id', $cinema->id)
            ->where('show_date', $showDate)
            ->whereTime('show_time', $request->time)
            ->firstOrFail();

        $seatCodes = explode(',', $request->seats);
        $vipRows = ['A', 'B'];
        $totalPrice = 0;
        foreach ($seatCodes as $code) {
            $row = substr($code, 0, 1);
            $totalPrice += in_array($row, $vipRows) ? $schedule->vip_price : $schedule->price;
        }

        return [
            'movie' => $movie,
            'cinema' => $cinema,
            'schedule' => $schedule,
            'seats' => $request->seats,
            'seatList' => $seatCodes,
            'ticketCount' => count($seatCodes),
            'totalPrice' => $totalPrice,
            'dateLabel' => Carbon::parse($request->date)->translatedFormat('d F Y'),
            'timeLabel' => $request->time,
            'rawDate' => $request->date,
            'rawTime' => $request->time,
        ];
    }
}
