<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWeddingCardRequest;
use App\Models\Wedding;
use App\Models\WeddingCard;
use Illuminate\Http\JsonResponse;

class WeddingCardController extends Controller
{
    public function index(Wedding $wedding)
    {
        $wedding->load('weddingCard');

        return view('couplespages.wedding-card.index', compact('wedding'));
    }

    public function store(StoreWeddingCardRequest $request, Wedding $wedding): JsonResponse
    {
        $card = WeddingCard::updateOrCreate(
            ['wedding_id' => $wedding->id],
            [
                'theme' => $request->validated('theme'),
                'invitation_text' => $request->validated('invitation_text'),
            ]
        );

        return response()->json([
            'message' => 'Wedding card saved.',
            'data' => $card,
        ]);
    }
}
