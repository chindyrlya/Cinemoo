<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Cinema;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Carbon\Carbon;

class MovieController extends Controller
{
    /** Halaman daftar film */
    public function index()
    {
        $nowShowing = Movie::where('status', 'now_showing')->get();
        $comingSoon = Movie::where('status', 'coming_soon')
            ->orderBy('release_date')
            ->get();

        return view('movies.index', compact('nowShowing', 'comingSoon'));
    }

    /** Detail film + jadwal tayang */
    public function show(Movie $movie)
    {
        $dates = collect(range(0, 6))
            ->map(fn($i) => Carbon::today()->addDays($i));

        $dateStrings = $dates->map(
            fn($d) => $d->format('Y-m-d')
        );

        $schedules = Schedule::with('cinema')
            ->where('movie_id', $movie->id)
            ->whereIn('show_date', $dateStrings)
            ->orderBy('show_date')
            ->orderBy('show_time')
            ->get()
            ->groupBy([
                fn($s) => $s->show_date->format('Y-m-d'),
                fn($s) => $s->cinema->name,
            ]);

        $cinemas = Schedule::with('cinema')
            ->where('movie_id', $movie->id)
            ->get()
            ->pluck('cinema')
            ->unique('id');

        return view('movies.show', compact(
            'movie',
            'dates',
            'schedules',
            'cinemas'
        ));
    }
}