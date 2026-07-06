<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::active()->latest()->get();
        return view('events.index', compact('events'));
    }

    /**
     * Proses form pengajuan booking event
     * — simpan user_id jika user sedang login
     */
    public function book(Request $request)
{
    $validated = $request->validate([
        'name'                 => 'required|string|max:100',
        'email'                => 'required|email|max:100',
        'phone'                => 'required|string|max:20',
        'event_type'           => 'required|string|max:100',
        'event_date'           => 'required|date|after:today',
        'guest_count'          => 'required|integer|min:1',
        'payment_method'       => 'nullable|string|max:50',
        'cinema_preference'    => 'nullable|string|max:100',
        'studio_duration'      => 'nullable|integer|min:2',
        'payment_proof'        => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
        'refund_bank'          => 'nullable|string|max:50',
        'refund_account_name'  => 'nullable|string|max:100',
        'refund_account_number'=> 'nullable|string|max:30',
        'message'              => 'nullable|string|max:1000',
    ], [
        'name.required'        => 'Nama wajib diisi.',
        'email.required'       => 'Email wajib diisi.',
        'email.email'          => 'Format email tidak valid.',
        'phone.required'       => 'Nomor HP wajib diisi.',
        'event_type.required'  => 'Jenis event wajib diisi.',
        'event_date.required'  => 'Tanggal event wajib diisi.',
        'event_date.after'     => 'Tanggal event harus setelah hari ini.',
        'guest_count.required' => 'Jumlah tamu wajib diisi.',
        'guest_count.min'      => 'Jumlah tamu minimal 1 orang.',
        'payment_proof.mimes'  => 'Bukti bayar harus berupa JPG atau PNG.',
        'payment_proof.max'    => 'Ukuran file maksimal 2MB.',
    ]);

    // Hitung total harga berdasarkan studio & durasi
    $studioPrices = [
        'CGV Bandung'            => 1500000,
        'CGV Cimahi'             => 1500000,
        'XXI Braga'              => 1750000,
        'XXI Paris Van Java'     => 1750000,
        'Cinepolis BEC'          => 2000000,
        'Cinepolis Cihampelas Walk' => 2000000,
    ];
    $basePrice    = $studioPrices[$validated['cinema_preference'] ?? ''] ?? 1500000;
    $duration     = (int) ($validated['studio_duration'] ?? 2);
    $extraHours   = max(0, $duration - 2);
    $totalPrice   = $basePrice + ($extraHours * 500000);

    $validated['total_price'] = $totalPrice;

    // Upload bukti bayar
    if ($request->hasFile('payment_proof')) {
        $validated['payment_proof'] = $request->file('payment_proof')
            ->store('payment_proofs', 'public');
    }

    if (Auth::check()) {
        $validated['user_id'] = Auth::id();
    }

    EventBooking::create($validated);

    $message = Auth::check()
        ? 'Pengajuan event berhasil dikirim! Pantau statusnya di halaman My Bookings.'
        : 'Pengajuan event berhasil dikirim! Tim kami akan menghubungi kamu segera.';

    return redirect()->route('events')->with('success', $message);
    }
}