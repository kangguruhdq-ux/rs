<?php

namespace App\Http\Middleware;

use App\Models\AuditLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class TrackWebActivity
{
    public function handle(Request $request, Closure $next): Response
    {
        // Reset the recorded flag for this request
        AuditLog::$recordedInRequest = false;

        $response = $next($request);

        // Track state-altering HTTP methods: POST, PUT, PATCH, DELETE
        if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            // Only log if response is successful (< 400) and not already recorded by a specific model/service audit
            if ($response->getStatusCode() < 400 && ! AuditLog::$recordedInRequest) {
                $this->recordActivity($request);
            }
        }

        return $response;
    }

    protected function recordActivity(Request $request): void
    {
        $routeName = $request->route()?->getName() ?? '';
        $path = $request->path();
        $method = $request->method();

        // Generate human-readable action name
        $action = $this->determineActionName($method, $routeName, $path);

        // Sanitize payload: exclude sensitive fields
        $payload = $request->except([
            'password',
            'password_confirmation',
            '_token',
            '_method',
            'current_password',
        ]);

        // Truncate long string values in payload
        foreach ($payload as $key => $value) {
            if (is_string($value) && strlen($value) > 250) {
                $payload[$key] = Str::limit($value, 250);
            }
        }

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'auditable_type' => null,
            'auditable_id' => null,
            'old_values' => null,
            'new_values' => ! empty($payload) ? $payload : ['path' => $path, 'method' => $method],
            'ip_address' => $request->ip(),
            'user_agent' => substr($request->userAgent() ?? '', 0, 500),
            'created_at' => now(),
        ]);
    }

    protected function determineActionName(string $method, string $routeName, string $path): string
    {
        if ($routeName) {
            $parts = explode('.', $routeName);
            $last = end($parts);
            $resource = count($parts) > 1 ? $parts[count($parts) - 2] : 'web';
            $resource = Str::upper(Str::singular(str_replace('-', '_', $resource)));

            return match ($last) {
                'store' => "{$resource}_CREATED",
                'update' => "{$resource}_UPDATED",
                'destroy' => "{$resource}_DELETED",
                'toggle' => "{$resource}_TOGGLED",
                'check-in', 'checkin' => "{$resource}_CHECKED_IN",
                'cancel' => "{$resource}_CANCELLED",
                default => Str::upper(str_replace(['.', '-'], '_', $routeName)),
            };
        }

        return "WEB_REQUEST: {$method} /" . ltrim($path, '/');
    }
}
