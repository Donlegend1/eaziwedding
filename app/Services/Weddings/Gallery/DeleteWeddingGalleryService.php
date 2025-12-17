<?php

namespace App\Services\Weddings\Gallery;

use App\Models\Gallery;
use Illuminate\Support\Facades\File;

class DeleteWeddingGalleryService
{
    /**
     * Delete a gallery image.
     */
    public function handle(Gallery $gallery): void
    {
        // Delete the image file from public folder
        if (File::exists(public_path($gallery->image))) {
            File::delete(public_path($gallery->image));
        }

        // Delete the DB record
        $gallery->delete();
    }
}
