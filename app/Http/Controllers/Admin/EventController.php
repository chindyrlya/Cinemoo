<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index()
    {
        $events        = Event::latest()->get();
        $eventBookings = EventBooking::with('user')->latest()->paginate(15);
        return view('admin.events.index', compact('events', 'eventBookings'));
    }

    public function create()
    {
        return view('admin.events.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required|string|max:200',
            'category'     => 'required|string|max:100',
            'features_raw' => 'nullable|string',
            'description'  => 'nullable|string',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = [
            'title'       => $request->title,
            'category'    => $request->category,
            'features'    => $this->parseFeatures($request->features_raw),
            'description' => $request->description,
            'is_active'   => $request->boolean('is_active'),
        ];

        // Upload gambar jika ada
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('events', 'public');
        }

        Event::create($data);

        return redirect()->route('admin.events.index')
            ->with('success', 'Event berhasil ditambahkan.');
    }

    public function edit(Event $event)
    {
        return view('admin.events.form', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $request->validate([
            'title'        => 'required|string|max:200',
            'category'     => 'required|string|max:100',
            'features_raw' => 'nullable|string',
            'description'  => 'nullable|string',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = [
            'title'       => $request->title,
            'category'    => $request->category,
            'features'    => $this->parseFeatures($request->features_raw),
            'description' => $request->description,
            'is_active'   => $request->boolean('is_active'),
        ];

        // Upload gambar baru & hapus gambar lama
        if ($request->hasFile('image')) {
            if ($event->image && Storage::disk('public')->exists($event->image)) {
                Storage::disk('public')->delete($event->image);
            }
            $data['image'] = $request->file('image')
                ->store('events', 'public');
        }

        // Hapus gambar tanpa upload baru
        if ($request->boolean('remove_image') && $event->image) {
            if (Storage::disk('public')->exists($event->image)) {
                Storage::disk('public')->delete($event->image);
            }
            $data['image'] = null;
        }

        $event->update($data);

        return redirect()->route('admin.events.index')
            ->with('success', 'Event berhasil diperbarui.');
    }

    public function destroy(Event $event)
    {
        // Hapus gambar dari storage saat event dihapus
        if ($event->image && Storage::disk('public')->exists($event->image)) {
            Storage::disk('public')->delete($event->image);
        }

        $event->delete();

        return redirect()->route('admin.events.index')
            ->with('success', 'Event berhasil dihapus.');
    }

// ===== KONFIRMASI BOOKING EVENT =====

public function confirmBooking(EventBooking $booking)
{
    $booking->update([
        'status' => 'confirmed'
    ]);

    return back()->with(
        'success',
        'Pengajuan event berhasil dikonfirmasi.'
    );
}

public function rejectBooking(EventBooking $booking)
{
    $booking->update([
        'status' => 'rejected'
    ]);

    return back()->with(
        'success',
        'Pengajuan event berhasil ditolak.'
    );
}

// ===== HELPER =====

private function parseFeatures(?string $raw): array
{
    if (!$raw) {
        return [];
    }

    return array_map('trim', explode(',', $raw));
}
}