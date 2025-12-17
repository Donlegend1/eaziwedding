<?php

namespace App\Services\Weddings\Couples;

use App\Http\Requests\UpdateCoupleDetailsRequest;
use App\Models\Wedding;
use App\Models\CoupleDetail;

class UpdateCoupleDetailsService
{
    public function handle(Wedding $wedding, UpdateCoupleDetailsRequest $request)
    {
        // Fetch existing couple detail or create new
        $coupleDetail = CoupleDetail::firstOrNew([
            'wedding_id' => $wedding->id,
        ]);

        if ($request->input('bride_bio')) {
            $coupleDetail->bride_bio = $request->input('bride_bio');
        }

        if ($request->hasFile('bride_image')) {
            $brideImage = $request->file('bride_image');
            $brideImageName = time() . '_bride.' . $brideImage->getClientOriginalExtension();
            $brideImage->move(public_path('uploads/couple_images'), $brideImageName);
            $coupleDetail->bride_image = '/uploads/couple_images/' . $brideImageName;
        }

          if ($request->input('groom_bio')) {
           $coupleDetail->groom_bio = $request->input('groom_bio');
       }

        if ($request->hasFile('groom_image')) {
            $groomImage = $request->file('groom_image');
            $groomImageName = time() . '_groom.' . $groomImage->getClientOriginalExtension();
            $groomImage->move(public_path('uploads/couple_images'), $groomImageName);
            $coupleDetail->groom_image = '/uploads/couple_images/' . $groomImageName;
        }

        // Update love story (JSON)
        // if ($request->filled('love_story')) {
        //     $coupleDetail->love_story = $request->input('love_story');
        // }

        if ($request->input('hashtage')) {
          $coupleDetail->hashtage = $request->input('hashtage');
        }
    

        // Associate with wedding
        $coupleDetail->wedding_id = $wedding->id;

        $coupleDetail->save();

        return $coupleDetail;
    }
}
