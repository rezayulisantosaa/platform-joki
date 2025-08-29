<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Tampilkan daftar review
     */
    public function index()
    {
        // ambil review terbaru, dengan data user & layanan
        $reviews = Review::with(['user', 'layanan'])->latest()->paginate(10);

        return view('admin.reviews.index', compact('reviews'));
    }

    /**
     * Hapus review
     */
    public function destroy(Review $review)
    {
        $review->delete();

        return redirect()->route('reviews.index')
                         ->with('success', 'Review berhasil dihapus');
    }
}
