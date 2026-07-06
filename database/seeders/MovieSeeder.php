<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MovieSeeder extends Seeder
{
    public function run(): void
    {
        // ============================================================
        // SEDANG TAYANG (now_showing)
        // Ganti nilai 'poster' dengan nama file gambarmu, contoh:
        // 'poster' => 'img1.jpg'   → file: public/images/posters/img1.jpg
        // ============================================================
        $nowShowing = [
            [
                'title'        => 'Tiba-Tiba Setan',
                'genre'        => 'Horror',
                'duration'     => '115',
                'synopsis'     => 'Sekelompok sahabat mengalami teror supranatural setelah tanpa sengaja membangkitkan roh jahat yang telah lama terkunci.',
                'poster'       => 'detailmovie1.jpg',
                'status'       => 'now_showing',
                'release_date' => '2026-04-16',
                'rating'       => '13+',
            ],
            [
                'title'        => 'The Devil Wears Prada 2',
                'genre'        => 'Drama',
                'duration'     => '118',
                'synopsis'     => 'Miranda Priestly kembali dengan lebih banyak drama mode yang mengguncang dunia fashion.',
                'poster'       => 'detailmovie2.jpg',
                'status'       => 'now_showing',
                'release_date' => '2026-05-15',
                'rating'       => '13+',
            ],
            [
                'title'        => 'Ghost In The Cell',
                'genre'        => 'Thriller',
                'duration'     => '118',
                'synopsis'     => 'Seorang detektif menemukan bahwa penjara yang ia selidiki dihantui oleh jiwa-jiwa yang belum tenang.',
                'poster'       => 'detailmovie3.jpg',
                'status'       => 'now_showing',
                'release_date' => '2026-04-20',
                'rating'       => '17+',
            ],
            [
                'title'        => 'The Mummy',
                'genre'        => 'Horror',
                'duration'     => '124',
                'synopsis'     => 'Mumi bangkit dari tidur panjangnya untuk menuntut balas kepada mereka yang mengganggunya.',
                'poster'       => 'detailmovie4.jpg',
                'status'       => 'now_showing',
                'release_date' => '2026-04-17',
                'rating'       => '13+',
            ],
            [
                'title'        => 'Salmokji',
                'genre'        => 'Horror',
                'duration'     => '130',
                'synopsis'     => 'Air yang berbisik membawa teror yang tak terduga bagi sebuah desa terpencil.',
                'poster'       => 'detailmovie5.jpg',
                'status'       => 'now_showing',
                'release_date' => '2026-06-01',
                'rating'       => '17+',
            ],
            [
                'title'        => 'Shaka Oh Shaka',
                'genre'        => 'Comedy',
                'duration'     => '115',
                'synopsis'     => 'Kisah lucu seorang pemuda yang berusaha mewujudkan mimpinya menjadi penyanyi terkenal.',
                'poster'       => 'detailmovie6.jpg',
                'status'       => 'now_showing',
                'release_date' => '2026-05-20',
                'rating'       => 'SU',
            ],
        ];

        // ============================================================
        // AKAN DATANG (coming_soon)
        // ============================================================
        $comingSoon = [
            [
                'title'        => 'CLBK: Cinta Lama Babak Kedua',
                'genre'        => 'Drama',
                'duration'     => '112',
                'synopsis'     => 'Raka dan Ambar menghadapi ujian cinta menghadapi pernikahan.',
                'poster'       => 'cooming1.jpg',
                'status'       => 'coming_soon',
                'release_date' => '2026-07-02',
                'rating'       => 'SU',
            ],
            [
                'title'        => '402 Rumah Sakit Angker Korea',
                'genre'        => 'Horror',
                'duration'     => '125',
                'synopsis'     => 'Seorang jurnalis investigasi memutuskan untuk mengungkap misteri di balik 402 rumah sakit angker.',
                'poster'       => 'cooming2.jpg',
                'status'       => 'coming_soon',
                'release_date' => '2026-07-09',
                'rating'       => '17+',
            ],
            [
                'title'        => 'Perumahan Laddaland',
                'genre'        => 'Horror',
                'duration'     => '138',
                'synopsis'     => 'Sebuah keluarga muda pindah ke perumahan baru yang ternyata dibangun di atas tanah kuburan.',
                'poster'       => 'cooming3.jpg',
                'status'       => 'coming_soon',
                'release_date' => '2026-08-13',
                'rating'       => '17+',
            ],
            [
                'title'        => 'Harusnya Horror',
                'genre'        => 'Comedy',
                'duration'     => '119',
                'synopsis'     => 'Seorang penulis naskah film horror yang mengalami writer\'s block secara tidak sengaja menciptakan kekacauan nyata.',
                'poster'       => 'cooming4.jpg',
                'status'       => 'coming_soon',
                'release_date' => '2026-07-25',
                'rating'       => '13+',
            ],
            [
                'title'        => 'Gak Ada Matinya',
                'genre'        => 'Comedy',
                'duration'     => '145',
                'synopsis'     => 'Seorang pria yang merasa hidupnya membosankan secara tidak sengaja menemukan cara untuk membuat hidupnya lebih berwarna.',
                'poster'       => 'cooming5.jpg',
                'status'       => 'coming_soon',
                'release_date' => '2026-08-01',
                'rating'       => 'SU',
            ],
            [
                'title'        => 'Cek Khodam',
                'genre'        => 'Comedy',
                'duration'     => '105',
                'synopsis'     => 'Seorang dukun yang kehilangan khodamnya harus bekerja sama dengan seorang pemuda skeptis.',
                'poster'       => 'cooming6.jpg',
                'status'       => 'coming_soon',
                'release_date' => '2026-08-08',
                'rating'       => '13+',
            ],
        ];

        foreach (array_merge($nowShowing, $comingSoon) as $movie) {
            DB::table('movies')->insert(array_merge($movie, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}