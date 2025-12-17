<?php

namespace App\Services\Weddings\Gallery;

use App\Models\Wedding;
use App\Models\Gallery;
use Illuminate\Support\Collection;

class IndexWeddingGalleryService
{
    public function getByWedding(Wedding $wedding): Collection
    {
     logger()->info(['' =>$wedding]);
        return Gallery::where('wedding_id', $wedding->id)->get();
    }
}
