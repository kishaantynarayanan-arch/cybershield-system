<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Controller;
use App\Models\EmployeeFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConfidentialFileController extends Controller
{
    /**
     * Get pending Confidential files for the Administrator.
     */
    public function index(Request $request)
    {
        $files = EmployeeFile::with('user')
            ->where('classification', 'confidential')
            ->where('approval_status', 'Pending')
            ->latest()
            ->get();

        $data = $files->map(function ($file) {
            return [
                'id' => $file->id,
                'file_name' => $file->file_name,
                'uploaded_by' => $file->user->name ?? 'Unknown',
                'file_type' => $file->file_type,
                'uploaded_at' => $file->created_at
                    ? $file->created_at->format('d M Y, h:i A')
                    : null,
                'classification' => $file->classification,
                'classification_confidence' => $file->classification_confidence,
                'approval_status' => $file->approval_status,
                'sensitivity_score' => $file->sensitivity_score,
                'sensitivity_level' => $file->sensitivity_level,
                'ai_finding' => $file->ai_description,
                'ai_recommendation' => $file->ai_recommendation,
                'is_encrypted' => $file->is_encrypted,
            ];
        });

        return response()->json([
            'success' => true,
            'files' => $data,
        ]);
    }

    /**
     * View a Confidential file using the existing Laravel workflow.
     */
    public function view(Request $request, $id)
    {
        $user = $request->user();

        Auth::setUser($user);

        $adminController = app(AdminController::class);

        return $adminController->viewConfidentialFile($id);
    }

    /**
     * Download a Confidential file using the existing Laravel workflow.
     */
    public function download(Request $request, $id)
    {
        $user = $request->user();

        Auth::setUser($user);

        $adminController = app(AdminController::class);

        return $adminController->downloadConfidentialFile($id);
    }

    /**
     * Approve a Confidential file using the existing Laravel workflow.
     */
    public function approve(Request $request, $id)
    {
        $user = $request->user();

        Auth::setUser($user);

        $adminController = app(AdminController::class);

        $adminController->approveFile($id);

        return response()->json([
            'success' => true,
            'message' => 'Confidential file approved successfully.',
        ]);
    }

    /**
     * Reject a Confidential file using the existing Laravel workflow.
     */
    public function reject(Request $request, $id)
    {
        $user = $request->user();

        Auth::setUser($user);

        $adminController = app(AdminController::class);

        $adminController->rejectFile($id);

        return response()->json([
            'success' => true,
            'message' => 'Confidential file rejected successfully.',
        ]);
    }
}