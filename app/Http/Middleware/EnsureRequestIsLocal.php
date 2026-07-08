<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\IpUtils;
use Symfony\Component\HttpFoundation\Response;

class EnsureRequestIsLocal
{
    private const LOCAL_RANGES = [
        '127.0.0.0/8',
        '::1/128',
        '10.0.0.0/8',
        '172.16.0.0/12',
        '192.168.0.0/16',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        abort_unless(IpUtils::checkIp($request->ip(), self::LOCAL_RANGES), 403, 'This endpoint only accepts requests from the local network.');

        return $next($request);
    }
}
