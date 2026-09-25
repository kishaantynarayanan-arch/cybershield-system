<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\JsonResponse;

class AuditLogController extends Controller
{
    public function index(): JsonResponse
    {
        $logs = AuditLog::with('user')
            ->latest()
            ->get()
            ->map(function ($log) {
                return [
                    'id' => $log->id,
                    'action' => $log->action,
                    'module' => $log->module,
                    'description' => $log->description,
                    'status' => $log->status,

                    'user' => [
                        'id' => $log->user?->id,
                        'name' => $log->user?->name ?? 'System',
                        'role' => $log->user?->role ?? 'system',
                    ],

                    'created_at' => $log->created_at?->toISOString(),
                ];
            });

        return response()->json([
            'success' => true,
            'count' => $logs->count(),
            'logs' => $logs,
        ]);
    }
}