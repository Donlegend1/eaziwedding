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

        // Basic Plan link expiration (3 days after the wedding)
        if ($wedding->plan === 'basic' && $wedding->wedding_date) {
            $weddingDate = \Carbon\Carbon::parse($wedding->wedding_date);
            if (\Carbon\Carbon::now()->greaterThan($weddingDate->addDays(3))) {
                return redirect()->route('weddings.unpublished')->with('error', 'This wedding page has expired.');
            }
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

        // Basic Plan link expiration (3 days after the wedding)
        if ($wedding->plan === 'basic' && $wedding->wedding_date) {
            $weddingDate = \Carbon\Carbon::parse($wedding->wedding_date);
            if (\Carbon\Carbon::now()->greaterThan($weddingDate->addDays(3))) {
                return response()->json([
                    'error' => 'This wedding page has expired.',
                    'expired' => true
                ], 403);
            }
        }

        return response()->json($wedding);
    }
}
