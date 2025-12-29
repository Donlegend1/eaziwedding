<?php

namespace App\Services\Weddings\Events;

use App\Models\Wedding;
use App\Http\Requests\IndexEventRequest;
use App\Models\EventSchedule;

class IndexEventsService
{
    public function getAll(Wedding $wedding, IndexEventRequest $request)
    {
        $query = EventSchedule::where('wedding_id', $wedding->id)
            ->orderBy('time'); 

        // If pagination is requested
        if ($request->filled('per_page')) {
            return $query->paginate(
                (int) $request->per_page
            );
        }

        // Otherwise return all
        return $query->get();
    }
}
