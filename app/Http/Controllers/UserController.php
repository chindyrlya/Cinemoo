<?php

namespace App\Http\Controllers;

use App\Models\EventBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function myBookings()
    {
        $bookings = EventBooking::where('user_id', Auth::id())
            ->latest()
            ->get();

        $notifications = collect();

        return view('user.my-bookings', compact('bookings', 'notifications'));
    }

    public function readNotification()
    {
        return response()->json([
            'success' => true
        ]);
    }

    public function unreadCount()
    {
        return response()->json([
            'count' => 0
        ]);
    }
}