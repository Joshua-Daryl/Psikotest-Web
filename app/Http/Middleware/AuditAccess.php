<?php

namespace App\Http\Middleware;

use App\Services\AuditService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuditAccess
{
    public function __construct(
        private readonly AuditService $audit,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->user()) {
            $this->audit->log(
                'http.access',
                null,
                $request->method().' '.$request->path(),
                ['status' => $response->getStatusCode()]
            );
        }

        return $response;
    }
}
