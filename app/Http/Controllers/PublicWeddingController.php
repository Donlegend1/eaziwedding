<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wedding;

class PublicWeddingController extends Controller
{
    public function showWedding(Wedding $wedding)
    {  
        if (!$wedding->is_published) {
            return redirect()->route('weddings.unpublished');
        }
        $wedding->load(['weddingColor', 'gallery', 'coupleDetails']);

        return view('wedding.wedding', [
            'wedding' => $wedding,
            'coupleDetails'  => $wedding->coupleDetails
        ]);
    }

    public function getWeddingDetails($slug)
    {
        $wedding = Wedding::where('slug', $slug)->with(['weddingColor', 'gallery', 'coupleDetails'])->firstOrFail();

        return response()->json($wedding);
    }
}
