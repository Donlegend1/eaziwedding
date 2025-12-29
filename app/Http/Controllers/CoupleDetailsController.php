<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateCoupleDetailsRequest;
use App\Http\Requests\AddLoveStoryRequest;
use App\Http\Requests\RemoveLoveStoryRequest;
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

    public function addLoveStory(Wedding $wedding, AddLoveStoryRequest $request, UpdateCoupleDetailsService $service)
    {
        try {
            $loveStories = $service->addLoveStories($wedding, $request);

            return response()->json([
                'message' => 'Love story added successfully',
                'love_story' => $loveStories,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to add love story',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function removeLoveStory(Wedding $wedding, RemoveLoveStoryRequest $request, UpdateCoupleDetailsService $service)
    {
        try {
            $loveStories = $service->removeLoveStory($wedding, $request);

            return response()->json([
                'message' => 'Selected love story(s) removed successfully',
                'love_story' => $loveStories,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to remove love story',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
