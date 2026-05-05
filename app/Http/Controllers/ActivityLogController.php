<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $logs = ActivityLog::query()
            ->with('user:id,name,email')
            ->when($request->module, fn ($query, $module) => $query->where('module', $module))
            ->when($request->action, fn ($query, $action) => $query->where('action', $action))
            ->when($request->user_id, fn ($query, $userId) => $query->where('user_id', $userId))
            ->latest()
            ->limit(1000)
            ->get();

        return view('activity-logs.index', [
            'logs' => $logs,
            'users' => User::orderBy('name')->get(['id', 'name']),
            'modules' => ActivityLog::query()->select('module')->distinct()->orderBy('module')->pluck('module'),
            'actions' => ActivityLog::query()->select('action')->distinct()->orderBy('action')->pluck('action'),
        ]);
    }
}
