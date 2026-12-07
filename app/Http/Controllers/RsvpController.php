<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRsvpRequest;
use App\Models\Rsvp;
use App\Models\Wedding;
use Illuminate\Http\JsonResponse;

class RsvpController extends Controller
{
    public function store(StoreRsvpRequest $request, $slug): JsonResponse
    {
        $wedding = Wedding::where('slug', $slug)->firstOrFail();

        if ($wedding->rsvp_deadline && now()->startOfDay()->greaterThan($wedding->rsvp_deadline)) {
            return response()->json([
                'message' => 'The RSVP deadline for this wedding has passed.',
            ], 422);
        }

        $data = $request->validated();
        $attendance = $data['attendance'];
        $guests = $attendance === 'no' ? 0 : (int) ($data['guests'] ?? 1);

        $rsvp = Rsvp::updateOrCreate(
            [
                'wedding_id' => $wedding->id,
                'email' => strtolower($data['email']),
            ],
            [
                'name' => $data['name'],
                'attendance' => $attendance,
                'guests' => $guests,
                'message' => $data['message'] ?? null,
            ]
        );

        return response()->json([
            'message' => 'RSVP received. Thank you!',
            'data' => $rsvp,
        ], 201);
    }
}
