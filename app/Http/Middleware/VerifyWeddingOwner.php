<?php

namespace App\Http\Middleware;

use App\Models\EventSchedule;
use App\Models\Gallery;
use App\Models\Wedding;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyWeddingOwner
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        $wedding = $this->resolveWedding($request);

        if (!$wedding || !$wedding->isOwnedBy($request->user())) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Unauthorized action. You do not own this wedding.',
                ], 403);
            }

            abort(403, 'Unauthorized action. You do not own this wedding.');
        }

        return $next($request);
    }

    private function resolveWedding(Request $request): ?Wedding
    {
        $param = $request->route('wedding') ?? $request->route('slug');

        if ($param instanceof Wedding) {
            return $param;
        }

        if (is_string($param) || is_numeric($param)) {
            return Wedding::where('slug', $param)
                ->orWhere('id', $param)
                ->first();
        }

        $gallery = $request->route('gallery');
        if ($gallery) {
            if (!$gallery instanceof Gallery) {
                $gallery = Gallery::find($gallery);
            }

            return $gallery?->wedding;
        }

        $eventSchedule = $request->route('eventSchedule');
        if ($eventSchedule) {
            if (!$eventSchedule instanceof EventSchedule) {
                $eventSchedule = EventSchedule::find($eventSchedule);
            }

            return $eventSchedule?->wedding;
        }

        return null;
    }
}
