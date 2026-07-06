<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use App\Models\Event;
use App\Models\EventBooking;
use App\Models\Booking;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalMovies'        => Movie::count(),
            'totalEvents'        => Event::count(),
            'totalBookings'      => Booking::count(),
            'totalUsers'         => User::where('role', 'user')->count(),
            'totalRevenue'       => Booking::where('status', 'paid')->sum('total_price'),
            'pendingEventBookings' => EventBooking::where('status', 'pending')->count(),
            'recentBookings'     => Booking::with('schedule.movie', 'schedule.cinema')
                                        ->latest()->limit(8)->get(),
        ]);
    }
}