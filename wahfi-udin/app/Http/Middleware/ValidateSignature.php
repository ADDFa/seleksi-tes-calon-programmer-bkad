<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Routing\Exceptions\InvalidSignatureException;
use Symfony\Component\HttpFoundation\Response;

class ValidateSignature
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->hasValidSignature()) {
            throw new InvalidSignatureException('Invalid signature.');
        }

        return $next($request);
    }
}