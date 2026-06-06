<?php

namespace App\Http\Middleware;

use App\Models\AdminAuditLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * Records state-changing admin actions to admin_audit_logs: every non-idempotent
 * request (POST/PUT/PATCH/DELETE) plus sensitive GET actions (approve, decline,
 * delete, secret-login, status toggles). Page views are not logged. Only request
 * metadata is stored — never the body — so passwords/PII never reach the trail.
 */
class LogAdminActivity
{
    /** Keywords in a GET route name that mark it as an auditable action. */
    private const SENSITIVE_GET = [
        'approve', 'decline', 'delete', 'destroy', 'secret_login', 'secret-login',
        'status', 'disable', 'enable', 'remove', 'reset',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        try {
            $this->record($request, $response);
        } catch (\Throwable $e) {
            // Auditing must never break the action it is recording.
        }

        return $response;
    }

    private function record(Request $request, Response $response): void
    {
        if (! $this->shouldLog($request)) {
            return;
        }

        $admin = Auth::guard('admin')->user();

        if (! $admin) {
            return;
        }

        AdminAuditLog::create([
            'admin_id' => $admin->id,
            'admin_username' => $admin->username,
            'action' => optional($request->route())->getName(),
            'method' => $request->method(),
            'url' => Str::limit($request->fullUrl(), 2040, ''),
            'status_code' => $response->getStatusCode(),
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 500, ''),
            'created_at' => now(),
        ]);
    }

    private function shouldLog(Request $request): bool
    {
        if (! in_array($request->method(), ['GET', 'HEAD'], true)) {
            return true;
        }

        $name = (string) optional($request->route())->getName();

        foreach (self::SENSITIVE_GET as $keyword) {
            if ($name !== '' && str_contains($name, $keyword)) {
                return true;
            }
        }

        return false;
    }
}
