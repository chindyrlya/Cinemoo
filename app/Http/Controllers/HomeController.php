<?php

namespace App\Http\Controllers;

use App\Models\Movie;

class HomeController extends Controller
{
    // Halaman Home
    public function index()
    {
        $heroMovie  = Movie::where('status', 'now_showing')->first();
        $nowShowing = Movie::where('status', 'now_showing')->get();
        $comingSoon = Movie::where('status', 'coming_soon')->get();

        return view('home', compact('heroMovie', 'nowShowing', 'comingSoon'));
    }

    // Halaman Movies
    public function movies()
    {
        $nowShowing = Movie::where('status', 'now_showing')->get();
        $comingSoon = Movie::where('status', 'coming_soon')->get();

        return view('movies', compact('nowShowing', 'comingSoon'));
    }

    // Detail Film
    public function movieDetail($id)
    {
        $movie = Movie::findOrFail($id);

        return view('user.movie-detail', compact('movie'));
    }

    // Halaman Booking
    public function booking($movie, $cinema, $time)
    {
        return view(
            'user.booking',
            compact('movie', 'cinema', 'time')
        );
    }
}