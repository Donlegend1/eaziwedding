<?php

namespace App\Http\Controllers;
use App\Http\Requests\SaveWeddingColorsRequest;
use App\Models\WeddingColor;
use App\Models\Wedding;

class WeddingColorsController extends Controller
{
    public function saveColors(SaveWeddingColorsRequest $request, Wedding $slug)
    {
        WeddingColor::updateOrCreate(
            [
                'wedding_id' => $slug->id,
            ],
            [
                'primary_color'   => $request->primary_color,
                'secondary_color' => $request->secondary_color,
                'tertiary_color'  => $request->tertiary_color,
                'other_color'     => $request->other_color,
            ]
        );

        return response()->json('Colors saved successfully', 200);
    }

    public function getWeddingColors(Wedding $slug): WeddingColor
    {
        return WeddingColor::where('wedding_id', $slug->id)->first();
    }
}

