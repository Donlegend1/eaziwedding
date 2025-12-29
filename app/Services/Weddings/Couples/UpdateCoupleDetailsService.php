<?php

namespace App\Services\Weddings\Couples;

use App\Http\Requests\UpdateCoupleDetailsRequest;
use App\Models\Wedding;
use App\Models\CoupleDetail;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Str;
use App\Http\Requests\AddLoveStoryRequest;
use App\Http\Requests\RemoveLoveStoryRequest;

class UpdateCoupleDetailsService
{
    protected ImageManager $imageManager;

    public function __construct()
    {
        $this->imageManager = new ImageManager(new Driver());
    }

    public function handle(Wedding $wedding, UpdateCoupleDetailsRequest $request)
    {
        $coupleDetail = CoupleDetail::firstOrNew([
            'wedding_id' => $wedding->id,
        ]);

        // Text fields
        if ($request->filled('bride_bio')) {
            $coupleDetail->bride_bio = $request->bride_bio;
        }

        if ($request->filled('groom_bio')) {
            $coupleDetail->groom_bio = $request->groom_bio;
        }

        if ($request->filled('hashtag')) {
            $coupleDetail->hashtag = $request->hashtag;
        }

        // Bride image
        if ($request->hasFile('bride_image')) {
            $coupleDetail->bride_image = $this->processImage(
                $request->file('bride_image'),
                'bride'
            );
        }

        // Groom image
        if ($request->hasFile('groom_image')) {
            $coupleDetail->groom_image = $this->processImage(
                $request->file('groom_image'),
                'groom'
            );
        }

        $coupleDetail->wedding_id = $wedding->id;
        $coupleDetail->save();

        return $coupleDetail;
    }

    /**
     * Add one or multiple love stories from the request
     *
     * @param Wedding $wedding
     * @param AddLoveStoryRequest $request
     * @return CoupleDetail
     */
    public function addLoveStories(Wedding $wedding, AddLoveStoryRequest $request): CoupleDetail
    {
        $coupleDetail = CoupleDetail::firstOrCreate([
            'wedding_id' => $wedding->id,
        ]);

        $existingStories = $coupleDetail->love_story ?? [];

        foreach ($request->input('stories', []) as $story) {
            $existingStories[] = [
                'id' => $story['id'] ?? (string) Str::uuid(),
                'title' => $story['title'] ?? null,
                'date' => $story['date'] ?? null,
                'description' => $story['description'] ?? null,
            ];
        }

        $coupleDetail->love_story = $existingStories;
        $coupleDetail->save();

        return $coupleDetail;
    }

    /**
     * Remove one or multiple love stories from the request
     *
     * @param Wedding $wedding
     * @param RemoveLoveStoryRequest $request
     * @return CoupleDetail
     */
    public function removeLoveStory(Wedding $wedding, RemoveLoveStoryRequest $request): CoupleDetail
    {
        $coupleDetail = CoupleDetail::where('wedding_id', $wedding->id)->firstOrFail();

        $storyIdToRemove = $request->input('id');

        $coupleDetail->love_story = collect($coupleDetail->love_story)
            ->reject(fn ($story) => $story['id'] === $storyIdToRemove)
            ->values()
            ->toArray();

        $coupleDetail->save();

        return $coupleDetail;
    }

    private function processImage($image, string $type): string
    {
        $directory = public_path('uploads/couple_images');

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $fileName = time() . "_{$type}.webp";
        $fullPath = $directory . '/' . $fileName;

        $this->imageManager
            ->read($image->getPathname())
            ->cover(600, 600)          // same size for bride & groom
            ->toWebp(80)               // quality
            ->save($fullPath);

        return '/uploads/couple_images/' . $fileName;
    }
}
