<?php

namespace Tests\Feature;

use App\Http\Middleware\LogAdminActivity;
use App\Models\Admin;
use App\Models\AdminAuditLog;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * The admin activity middleware records state-changing actions (mutating
 * methods + sensitive GETs) and ignores ordinary page views.
 */
class AdminAuditLogTest extends TestCase
{
    use DatabaseTransactions;

    private function admin(): Admin
    {
        return Admin::create([
            'role_id' => null,
            'first_name' => 'Audit',
            'last_name' => 'Tester',
            'username' => 'qa_audit_'.uniqid(),
            'email' => 'qa_audit_'.uniqid().'@example.test',
            'password' => Hash::make('Password123'),
            'status' => 1,
        ]);
    }

    private function pass(string $method, string $routeName, ?Admin $admin): ?AdminAuditLog
    {
        if ($admin) {
            Auth::guard('admin')->login($admin);
        }

        $request = Request::create('/admin/x', $method);
        $request->setRouteResolver(fn () => new Route($method, 'admin/x', ['as' => $routeName]));

        (new LogAdminActivity())->handle($request, fn ($r) => new Response('ok', 200));

        return AdminAuditLog::where('action', $routeName)->latest('id')->first();
    }

    public function test_mutating_request_is_recorded(): void
    {
        $admin = $this->admin();
        $log = $this->pass('POST', 'admin.update_profile', $admin);

        $this->assertNotNull($log);
        $this->assertSame($admin->id, $log->admin_id);
        $this->assertSame('POST', $log->method);
        $this->assertSame(200, $log->status_code);
    }

    public function test_sensitive_get_is_recorded(): void
    {
        $admin = $this->admin();
        $this->assertNotNull($this->pass('GET', 'admin.witdraw.approve_withdraw', $admin));
    }

    public function test_ordinary_page_view_is_not_recorded(): void
    {
        $admin = $this->admin();
        $this->assertNull($this->pass('GET', 'admin.dashboard', $admin));
    }

    public function test_unauthenticated_request_is_not_recorded(): void
    {
        Auth::guard('admin')->logout();
        $this->assertNull($this->pass('POST', 'admin.some_unique_action_'.uniqid(), null));
    }
}
