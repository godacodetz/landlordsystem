<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AuditLog;
use App\Models\SettingLog;

class AuditController extends Controller
{
    // AUDIT LOGS
    public function auditLogs(Request $request)
    {
        $query = AuditLog::with('user'); // connect user

        // Search
        if ($request->filled('q')) {
            $query->where('user_name', 'like', '%'.$request->q.'%')
                  ->orWhere('action', 'like', '%'.$request->q.'%')
                  ->orWhere('details', 'like', '%'.$request->q.'%');
        }

        // Date filters
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $auditLogs = $query->latest()->paginate(20);

        return view('admin.audit.audit_logs', compact('auditLogs'));
    }



    // SETTING LOGS
    public function settingLogs(Request $request)
    {
        $query = SettingLog::with('user'); // connect user

        // Search
        if ($request->filled('q')) {
            $query->where('key', 'like', '%'.$request->q.'%')
                  ->orWhere('value', 'like', '%'.$request->q.'%');
        }

        // Date filters
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $settingLogs = $query->latest()->paginate(20);

        return view('admin.audit.setting_logs', compact('settingLogs'));
    }
}
