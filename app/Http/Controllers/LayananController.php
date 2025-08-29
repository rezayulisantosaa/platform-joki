<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    // Halaman semua layanan
    public function index()
    {
        $layanans = Layanan::withAvg('reviews', 'rating')
                            ->withCount('reviews')
                            ->get();

        return view('user.layanan.index', compact('layanans'));
    }

    // Halaman detail layanan
    public function show(Layanan $layanan)
    {
        $layanan->load('reviews.user'); // ambil review + user
        $ratingAvg = $layanan->reviews->avg('rating');
        $ratingCount = $layanan->reviews->count();

        return view('user.layanan.show', compact('layanan', 'ratingAvg', 'ratingCount'));
    }
}
