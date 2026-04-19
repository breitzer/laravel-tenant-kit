<?php

namespace Breitzer\TenantKit\Middleware;

use Breitzer\TenantKit\Tenant;
use Breitzer\TenantKit\TenancyManager;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveTenant
{
    public function __construct(protected TenancyManager $tenancy) {}

    public function handle(Request $request, Closure $next): Response
    {
        $host   = $request->getHost();
        $tenant = Tenant::resolveFromHost($host);

        if (!$tenant) {
            $fallback = config('tenancy.fallback');

            if ($fallback === 'abort') {
                abort(404, 'Tenant not found.');
            }

            if ($fallback === 'redirect' && $url = config('tenancy.fallback_url')) {
                return redirect($url);
            }

            // 'ignore' strategy — continue without a tenant context
            return $next($request);
        }

        $this->tenancy->initialize($tenant);

        return $next($request);
    }
}
