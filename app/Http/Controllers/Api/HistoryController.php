<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AdminFile;
use App\Models\AuditLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HistoryController extends Controller
{
    // ================================================================
    // GET HISTORY
    // ================================================================

    public function index(Request $request): JsonResponse
    {
        $admin = $request->user();

        if (!$admin) {
            return response()->json([
                'success' => false,
                'message' => 'Authenticated administrator not found.',
            ], 401);
        }

        $employees = User::onlyTrashed()
            ->where('role', 'employee')
            ->latest('deleted_at')
            ->get()
            ->map(function ($employee) {
                return [
                    'id' => $employee->id,
                    'name' => $employee->name,
                    'email' => $employee->email,
                    'role' => $employee->role,
                    'deleted_at' => $employee->deleted_at?->toISOString(),
                ];
            });

        $files = AdminFile::onlyTrashed()
            ->where('admin_id', $admin->id)
            ->latest('deleted_at')
            ->get()
            ->map(function ($file) {
                return [
                    'id' => $file->id,
                    'file_name' => $file->file_name,
                    'file_path' => $file->file_path,
                    'deleted_at' => $file->deleted_at?->toISOString(),
                ];
            });

        return response()->json([
            'success' => true,
            'employees' => $employees,
            'files' => $files,
            'employee_count' => $employees->count(),
            'file_count' => $files->count(),
        ]);
    }

    // ================================================================
    // RESTORE EMPLOYEE
    // ================================================================

    public function restoreEmployee(
        Request $request,
        $id
    ): JsonResponse {
        $admin = $request->user();

        if (!$admin) {
            return response()->json([
                'success' => false,
                'message' => 'Authenticated administrator not found.',
            ], 401);
        }

        $employee = User::onlyTrashed()
            ->where('role', 'employee')
            ->findOrFail($id);

        $employee->restore();

        AuditLog::create([
            'user_id' => $admin->id,
            'action' => 'Restore Employee',
            'module' => 'History',
            'description' =>
                'Restored employee: ' .
                $employee->name .
                ' (' .
                $employee->email .
                ')',
            'status' => 'Success',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Employee restored successfully.',
            'employee' => [
                'id' => $employee->id,
                'name' => $employee->name,
                'email' => $employee->email,
            ],
        ]);
    }

    // ================================================================
    // PERMANENTLY DELETE EMPLOYEE
    // ================================================================

    public function forceDeleteEmployee(
        Request $request,
        $id
    ): JsonResponse {
        $admin = $request->user();

        if (!$admin) {
            return response()->json([
                'success' => false,
                'message' => 'Authenticated administrator not found.',
            ], 401);
        }

        $employee = User::onlyTrashed()
            ->where('role', 'employee')
            ->findOrFail($id);

        $employeeName = $employee->name;
        $employeeEmail = $employee->email;

        AuditLog::create([
            'user_id' => $admin->id,
            'action' => 'Permanently Delete Employee',
            'module' => 'History',
            'description' =>
                'Permanently deleted employee: ' .
                $employeeName .
                ' (' .
                $employeeEmail .
                ')',
            'status' => 'Success',
        ]);

        $employee->forceDelete();

        return response()->json([
            'success' => true,
            'message' => 'Employee permanently deleted.',
        ]);
    }

    // ================================================================
    // RESTORE ADMIN FILE
    // ================================================================

    public function restoreFile(
        Request $request,
        $id
    ): JsonResponse {
        $admin = $request->user();

        if (!$admin) {
            return response()->json([
                'success' => false,
                'message' => 'Authenticated administrator not found.',
            ], 401);
        }

        $file = AdminFile::onlyTrashed()
            ->where('admin_id', $admin->id)
            ->findOrFail($id);

        $file->restore();

        AuditLog::create([
            'user_id' => $admin->id,
            'action' => 'Restore Admin File',
            'module' => 'History',
            'description' =>
                'Restored admin file: ' .
                $file->file_name,
            'status' => 'Success',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Admin file restored successfully.',
            'file' => [
                'id' => $file->id,
                'file_name' => $file->file_name,
            ],
        ]);
    }

    // ================================================================
    // PERMANENTLY DELETE ADMIN FILE
    // ================================================================

    public function forceDeleteFile(
        Request $request,
        $id
    ): JsonResponse {
        $admin = $request->user();

        if (!$admin) {
            return response()->json([
                'success' => false,
                'message' => 'Authenticated administrator not found.',
            ], 401);
        }

        $file = AdminFile::onlyTrashed()
            ->where('admin_id', $admin->id)
            ->findOrFail($id);

        $fileName = $file->file_name;

        if (
            $file->file_path &&
            Storage::exists($file->file_path)
        ) {
            Storage::delete($file->file_path);
        }

        AuditLog::create([
            'user_id' => $admin->id,
            'action' => 'Permanently Delete Admin File',
            'module' => 'History',
            'description' =>
                'Permanently deleted admin file: ' .
                $fileName,
            'status' => 'Success',
        ]);

        $file->forceDelete();

        return response()->json([
            'success' => true,
            'message' => 'Admin file permanently deleted.',
        ]);
    }
}