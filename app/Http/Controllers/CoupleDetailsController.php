<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateCoupleDetailsRequest;
use App\Models\Wedding;
use App\Services\Weddings\Couples\UpdateCoupleDetailsService;

class CoupleDetailsController extends Controller
{
    public function update(Wedding $wedding, UpdateCoupleDetailsRequest $request, UpdateCoupleDetailsService $service)
    {
        try {
            $service->handle($wedding, $request);

            return response()->json([
                'message' => 'Details Updated',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update details',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
