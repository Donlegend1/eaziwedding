<?php

namespace App\Http\Middleware;

use App\Models\Wedding;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureWeddingVisible
{
    public function handle(Request $request, Closure $next): Response
    {
        $wedding = $this->resolveWedding($request);

        if (!$wedding) {
            abort(404);
        }

        if ($wedding->isOwnedBy($request->user())) {
            return $next($request);
        }

        if (!$wedding->isPubliclyVisible()) {
            if ($request->expectsJson() || $request->is('api/*')) {
                abort(404);
            }

            $redirect = redirect()->route('weddings.unpublished');

            if ($wedding->isExpired()) {
                $redirect->with('error', 'This wedding page has expired.');
            }

            return $redirect;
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

        return null;
    }
}
