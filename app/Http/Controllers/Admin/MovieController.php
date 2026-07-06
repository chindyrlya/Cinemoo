<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function index()
    {
        $movies = Movie::latest()->paginate(15);
        return view('admin.movies.index', compact('movies'));
    }

    public function create()
    {
        return view('admin.movies.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:200',
            'genre'        => 'required|string|max:100',
            'duration'     => 'required|integer|min:1',
            'status'       => 'required|in:now_showing,coming_soon,ended',
            'synopsis'     => 'nullable|string',
            'poster'       => 'nullable|string|max:500',
            'rating'       => 'nullable|numeric|min:0|max:10',
            'release_date' => 'nullable|date',
            'director'     => 'nullable|string|max:200',
            'writer'       => 'nullable|string|max:200',
            'production'   => 'nullable|string|max:200',
            'cast'         => 'nullable|string',
        ]);

        Movie::create($validated);

        return redirect()->route('admin.movies.index')
            ->with('success', 'Film berhasil ditambahkan.');
    }

    public function edit(Movie $movie)
    {
        return view('admin.movies.form', compact('movie'));
    }

    public function update(Request $request, Movie $movie)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:200',
            'genre'        => 'required|string|max:100',
            'duration'     => 'required|integer|min:1',
            'status'       => 'required|in:now_showing,coming_soon,ended',
            'synopsis'     => 'nullable|string',
            'poster'       => 'nullable|string|max:500',
            'rating'       => 'nullable|numeric|min:0|max:10',
            'release_date' => 'nullable|date',
            'director'     => 'nullable|string|max:200',
            'writer'       => 'nullable|string|max:200',
            'production'   => 'nullable|string|max:200',
            'cast'         => 'nullable|string',
        ]);

        $movie->update($validated);

        return redirect()->route('admin.movies.index')
            ->with('success', 'Film berhasil diperbarui.');
    }

    public function destroy(Movie $movie)
    {
        $movie->delete();
        return redirect()->route('admin.movies.index')
            ->with('success', 'Film berhasil dihapus.');
    }
}