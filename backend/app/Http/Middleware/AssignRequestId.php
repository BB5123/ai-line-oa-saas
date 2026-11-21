<?php

namespace App\Http\Middleware;

use App\Support\RequestContext;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * Assigns a correlation id to every request and propagates it (TI-09).
 *
 * A well-formed inbound X-Request-ID is honoured so traces can cross services; anything else
 * is replaced with a fresh UUID rather than trusted. The id is shared with the log context and
 * echoed back on the response.
 */
final class AssignRequestId
{
    public const HEADER = 'X-Request-ID';

    public function __construct(private readonly RequestContext $requestContext) {}

    public function handle(Request $request, Closure $next): Response
    {
        $inbound = $request->header(self::HEADER);

        $requestId = RequestContext::isValidId($inbound) ? $inbound : (string) Str::uuid();

        $this->requestContext->setId($requestId);

        Log::withContext(['request_id' => $requestId]);

        $response = $next($request);

        $response->headers->set(self::HEADER, $requestId);

        return $response;
    }
}
