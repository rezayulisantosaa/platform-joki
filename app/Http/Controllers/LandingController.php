<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Layanan;
use Illuminate\Http\Request;

class LandingController extends Controller
{

public function index() {
    $layanans = Layanan::withAvg('reviews', 'rating')
                        ->withCount('reviews')
                        ->get();

    $reviews = Review::with('user')->latest()->take(6)->get();

    return view('landing', compact('layanans','reviews'));
}


}
