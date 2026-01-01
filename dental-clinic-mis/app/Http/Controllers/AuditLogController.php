<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuditLogController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:view audit logs');
    }

    public function index(Request $request)
    {
        $query = AuditLog::with('user')
            ->orderBy('created_at', 'desc');

        // Filter by user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by action
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        // Filter by model type
        if ($request->filled('model_type')) {
            $query->where('model_type', $request->model_type);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Filter by IP address
        if ($request->filled('ip_address')) {
            $query->where('ip_address', 'like', '%' . $request->ip_address . '%');
        }

        $auditLogs = $query->paginate(20);

        // Get unique users for filter dropdown
        $users = \App\Models\User::whereHas('auditLogs')
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        // Get unique model types for filter dropdown
        $modelTypes = AuditLog::select('model_type')
            ->distinct()
            ->pluck('model_type')
            ->filter()
            ->sort();

        // Get unique actions for filter dropdown
        $actions = AuditLog::select('action')
            ->distinct()
            ->pluck('action')
            ->filter()
            ->sort();

        return view('audit-logs.index', compact(
            'auditLogs',
            'users',
            'modelTypes',
            'actions'
        ));
    }

    public function show(AuditLog $auditLog)
    {
        $this->authorize('view', $auditLog);

        return view('audit-logs.show', compact('auditLog'));
    }
}