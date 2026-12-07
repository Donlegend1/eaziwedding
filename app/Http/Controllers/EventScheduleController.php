<?php

namespace App\Http\Controllers;

use App\Models\EventSchedule;
use App\Models\Wedding;
use App\Http\Requests\StoreEventScheduleRequest;
use App\Http\Requests\UpdateEventScheduleRequest;
use App\Http\Requests\IndexEventRequest;
use App\Services\Weddings\Events\IndexEventsService;
use App\Services\Weddings\Events\StoreEventService;
use App\Services\Weddings\Events\DeleteEventService;

class EventScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Wedding $wedding)
    {
        $events = $wedding->events()->orderBy('time')->get();

        return view('couplespages.event-schedule.index', compact('wedding', 'events'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEventScheduleRequest $request, Wedding $wedding, StoreEventService $service)
    {
        $eventSchedule = $service->store($request, $wedding);
        return response()->json(['data' => $eventSchedule], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(EventSchedule $eventSchedule)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EventSchedule $eventSchedule)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEventScheduleRequest $request, EventSchedule $eventSchedule)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EventSchedule $eventSchedule, DeleteEventService $service)
    {
        if (!$eventSchedule->wedding || $eventSchedule->wedding->user_id !== auth()->id()) {
            return response()->json([
                'message' => 'Unauthorized action. You do not own this event schedule.'
            ], 403);
        }

        $service->handle($eventSchedule);

        return response()->json([
            'message' => 'Event deleted successfully',
        ]);
    }

    public function getAll(Wedding $wedding, IndexEventRequest $request, IndexEventsService $service)
    {
        return response()->json($service->getAll($wedding, $request));
    }

}
