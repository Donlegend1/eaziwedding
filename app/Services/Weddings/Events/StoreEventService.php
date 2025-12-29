<?php

namespace App\Services\Weddings\Events;

use App\Models\Wedding;
use App\Http\Requests\StoreEventScheduleRequest;
use App\Models\EventSchedule;

class StoreEventService
{
    public function store(StoreEventScheduleRequest $request, Wedding $wedding)
    {
        return EventSchedule::create([
            'wedding_id' => $wedding->id,
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'time' => $request->input('time'),
            'created_by' => auth()->id() ?? 1,
        ]);
    }
}
