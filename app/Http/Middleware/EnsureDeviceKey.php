<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureDeviceKey
{
    public function handle(Request $request, Closure $next): Response
    {
        $key = config('services.device.key');

        abort_unless(
            $key && hash_equals($key, (string) $request->header('X-Device-Key')),
            401,
            'Device key tidak valid.'
        );

        return $next($request);
    }
}