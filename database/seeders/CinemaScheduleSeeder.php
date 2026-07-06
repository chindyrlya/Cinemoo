<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Movie;
use Carbon\Carbon;

class CinemaScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $cinemas = [
            ['name' => 'Braga XXI',         'group' => 'XXI',      'city' => 'Bandung', 'address' => 'Jl. Braga No. 1, Bandung'],
            ['name' => 'CGV 23 Paskal',     'group' => 'CGV',      'city' => 'Bandung', 'address' => 'Paskal 23 Mall, Bandung'],
            ['name' => 'CGV BEC Mall',      'group' => 'CGV',      'city' => 'Bandung', 'address' => 'BEC Mall, Bandung'],
            ['name' => 'CGV Kings Shopping','group' => 'CGV',      'city' => 'Bandung', 'address' => 'Kings Shopping Centre, Bandung'],
            ['name' => 'Cinepolis Cimahi Mall', 'group' => 'Cinepolis', 'city' => 'Cimahi', 'address' => 'Cimahi Mall, Cimahi'],
        ];

        foreach ($cinemas as $cinema) {
            DB::table('cinemas')->insert(array_merge($cinema, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        $cinemaIds = DB::table('cinemas')->pluck('id');
        $times = ['13:00', '15:00', '17:00', '19:00', '21:00'];
        $dates = collect(range(0, 6))->map(fn ($i) => Carbon::today()->addDays($i)->format('Y-m-d'));

        // Buat jadwal untuk semua film "now_showing" saja (sesuai desain: hanya film tayang yang punya jadwal)
        $movies = Movie::where('status', 'now_showing')->get();

        foreach ($movies as $movie) {
            foreach ($cinemaIds as $cinemaId) {
                foreach ($dates as $date) {
                    foreach ($times as $time) {
                        DB::table('schedules')->insert([
                            'movie_id'     => $movie->id,
                            'cinema_id'    => $cinemaId,
                            'show_date'    => $date,
                            'show_time'    => $time,
                            'studio_label' => 'Studio 1',
                            'studio_type'  => 'Reguler 2D',
                            'price'        => 45000,
                            'vip_price'    => 75000,
                            'created_at'   => now(),
                            'updated_at'   => now(),
                        ]);
                    }
                }
            }
        }
    }
}
