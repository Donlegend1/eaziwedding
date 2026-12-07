<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wedding;

class PublicWeddingController extends Controller
{
    public function showWedding(Wedding $wedding)
    {
        $wedding->load(['weddingColor', 'gallery', 'coupleDetails', 'events', 'weddingCard']);

        return view('wedding.wedding', [
            'wedding' => $wedding,
            'coupleDetails' => $wedding->coupleDetails,
        ]);
    }

    public function getWeddingDetails($slug)
    {
        $wedding = Wedding::where('slug', $slug)
            ->with(['weddingColor', 'gallery', 'coupleDetails', 'events', 'weddingCard'])
            ->firstOrFail();

        return response()->json($wedding);
    }
}
