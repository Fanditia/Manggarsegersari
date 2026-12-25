<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

$artikel = collect([
    ['slug' => 'gula-semut-di-indonesia', 'judul' => 'Gula Semut di Indonesia: Manisnya Tradisi dan Kearifan Lokal', 'tanggal' => 'January 3, 2024',
     'ringkasan' => 'Indonesia dengan kekayaan alamnya yang melimpah tidak hanya dikenal dengan keindahan alamnya, tetapi juga dengan keanekaragaman kuliner tradisionalnya.'],
    ['slug' => 'manfaat-gula-semut', 'judul' => 'Manfaat Gula Semut: Gizi Alamiah untuk Kesehatan Optimal', 'tanggal' => 'January 2, 2024',
     'ringkasan' => 'Gula semut mungkin belum begitu populer seperti saudaranya, gula tebu, tetapi jangan lewatkan manfaat dan kenikmatan yang bisa ditawarkannya.'],
]);

Route::view('/', 'landing')->name('home');
Route::view('/varian-menu', 'publik.varian')->name('varian');
Route::view('/tentang-kami', 'publik.tentang')->name('tentang');
Route::view('/kontak', 'publik.kontak')->name('kontak');

Route::get('/artikel', function (Request $request) use ($artikel) {
    $q = trim((string) $request->query('q'));
    $hasil = $q === '' ? $artikel : $artikel->filter(fn ($a) => str_contains(strtolower($a['judul']), strtolower($q)));

    return view('publik.artikel', ['artikel' => $hasil, 'terbaru' => $artikel]);
})->name('artikel');

Route::get('/artikel/{slug}', function (string $slug) use ($artikel) {
    $a = $artikel->firstWhere('slug', $slug);
    abort_if(! $a, 404);

    return view('publik.artikel-detail', compact('a'));
})->name('artikel.show');