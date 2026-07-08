<?php

namespace App\Http\Middleware;

use App\Models\Pos;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyPosToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        abort_if(blank($token), 401, 'Invalid or missing token.');

        $pos = Pos::query()
            ->where('api_token_hash', hash('sha256', $token))
            ->where('is_active', true)
            ->first();

        abort_if(! $pos, 401, 'Invalid or missing token.');

        $request->attributes->set('pos', $pos);

        return $next($request);
    }
}
