<?php

namespace App\Services\Weddings\Events;

use App\Models\EventSchedule;

class DeleteEventService
{
    public function handle(EventSchedule $eventSchedule)
    {
     $eventSchedule->delete();
    }
}
