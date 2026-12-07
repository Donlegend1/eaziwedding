<?php

namespace App\Http\Controllers;

use App\Models\Wedding;
use App\Http\Requests\StoreWeddingGalleryRequest;
use App\Services\Weddings\Gallery\IndexWeddingGalleryService;
use App\Services\Weddings\Gallery\StoreWeddingGalleryService;
use App\Services\Weddings\Gallery\DeleteWeddingGalleryService;
use App\Models\Gallery;

class WeddingGalleryController extends Controller
{
    public function getWeddingGallery(
        Wedding $wedding,
        IndexWeddingGalleryService $galleryService
    ) {
        return response()->json(
            $galleryService->getByWedding($wedding)
        );
    }

    public function store(
        StoreWeddingGalleryRequest $request,
        Wedding $wedding,
        StoreWeddingGalleryService $service
    ) {
        $gallery = $service->handle($request, $wedding);

        return response()->json([
            'message' => 'Gallery image uploaded successfully',
            'data' => $gallery,
        ]);
    }

    public function destroy(Gallery $gallery, DeleteWeddingGalleryService $service)
    {
        if (!$gallery->wedding || $gallery->wedding->user_id !== auth()->id()) {
            return response()->json([
                'message' => 'Unauthorized action. You do not own this gallery image.'
            ], 403);
        }

        try {
            $service->handle($gallery);

            return response()->json([
                'message' => 'Gallery image deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete gallery image',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
