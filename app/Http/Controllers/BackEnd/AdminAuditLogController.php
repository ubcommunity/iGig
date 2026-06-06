<?php

namespace App\Http\Controllers\BackEnd;

use App\Http\Controllers\Controller;
use App\Models\AdminAuditLog;
use Illuminate\Http\Request;

class AdminAuditLogController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('info');

        $logs = AdminAuditLog::query()
            ->when($search, function ($query, $search) {
                return $query->where('admin_username', 'like', '%'.$search.'%')
                    ->orWhere('action', 'like', '%'.$search.'%')
                    ->orWhere('ip_address', 'like', '%'.$search.'%');
            })
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('backend.admin.audit-logs.index', compact('logs'));
    }
}
