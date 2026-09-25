<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\AdminFileController as WebAdminFileController;
use App\Models\AdminFile;
use App\Models\EmployeeFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminFileController extends Controller
{
    public function upload(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        if ($user->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Administrator access is required.',
            ], 403);
        }

        $request->validate([
            'file' => [
                'required',
                'file',
                'max:5120',
                'mimes:pdf,doc,docx,txt,ppt,pptx,xls,xlsx,csv,jpg,jpeg,png,gif,zip',
            ],
        ]);

        Auth::setUser($user);

        $existingFileIds = AdminFile::where(
            'admin_id',
            $user->id
        )->pluck('id')->toArray();

        try {
            $webController = new WebAdminFileController();
            $webController->store($request);
        } catch (\Throwable $e) {
            logger()->error(
                'Flutter Admin File Upload Error: ' . $e->getMessage(),
                [
                    'user_id' => $user->id,
                    'file' => $request->file('file')?->getClientOriginalName(),
                ]
            );

            return response()->json([
                'success' => false,
                'message' => 'The file could not be uploaded.',
                'error' => $e->getMessage(),
            ], 500);
        }

        $newFile = AdminFile::where(
            'admin_id',
            $user->id
        )
            ->whereNotIn('id', $existingFileIds)
            ->latest('id')
            ->first();

        if (!$newFile) {
            return response()->json([
                'success' => false,
                'message' => 'The file was processed but the uploaded file record could not be found.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => $this->getSuccessMessage($newFile),
            'file' => [
                'id' => $newFile->id,
                'file_name' => $newFile->file_name,
                'file_type' => $newFile->file_type,
                'classification' => $newFile->classification,
                'is_encrypted' => (bool) $newFile->is_encrypted,
                'sensitivity_score' => (float) $newFile->sensitivity_score,
                'sensitivity_level' => $newFile->sensitivity_level,
                'ai_description' => $newFile->ai_description,
                'ai_recommendation' => $newFile->ai_recommendation,
                'classification_confidence' => (float) $newFile->classification_confidence,
                'created_at' => $newFile->created_at,
            ],
        ], 200);
    }

    public function systemList(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        if ($user->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Administrator access is required.',
            ], 403);
        }

        $adminFiles = AdminFile::with('admin:id,name')
            ->where('admin_id', $user->id)
            ->latest('id')
            ->take(50)
            ->get()
            ->map(function (AdminFile $file) {
                return [
                    'id' => $file->id,
                    'file_name' => $file->file_name,
                    'file_type' => $file->file_type,
                    'classification' => $file->classification,
                    'is_encrypted' => (bool) $file->is_encrypted,
                    'sensitivity_level' => $file->sensitivity_level,
                    'uploader_name' => $file->admin?->name ?? 'Administrator',
                    'created_at' => $file->created_at,
                ];
            })
            ->values();

        return response()->json([
            'success' => true,
            'admin_files' => $adminFiles,
        ]);
    }

    public function view(Request $request, $id)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        if ($user->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Administrator access is required.',
            ], 403);
        }

        Auth::setUser($user);

        try {
            $webController = new WebAdminFileController();
            return $webController->view($id);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Admin file not found.',
            ], 404);
        } catch (\Throwable $e) {
            logger()->error(
                'Flutter Admin File View Error: ' . $e->getMessage(),
                [
                    'user_id' => $user->id,
                    'file_id' => $id,
                ]
            );

            return response()->json([
                'success' => false,
                'message' => 'The admin file could not be opened.',
            ], 500);
        }
    }

    public function destroy(Request $request, $id)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        if ($user->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Administrator access is required.',
            ], 403);
        }

        Auth::setUser($user);

        try {
            $webController = new WebAdminFileController();
            $webController->destroy($id);

            return response()->json([
                'success' => true,
                'message' => 'Admin file moved to History successfully.',
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Admin file not found.',
            ], 404);
        } catch (\Throwable $e) {
            logger()->error(
                'Flutter Admin File Delete Error: ' . $e->getMessage(),
                [
                    'user_id' => $user->id,
                    'file_id' => $id,
                ]
            );

            return response()->json([
                'success' => false,
                'message' => 'The admin file could not be deleted.',
            ], 500);
        }
    }

    private function getSuccessMessage(AdminFile $file): string
    {
        $classification = strtolower(
            (string) $file->classification
        );

        if ($classification === 'public') {
            return 'File uploaded successfully and classified as Public.';
        }

        if ($classification === 'internal') {
            return 'File uploaded successfully, encrypted and classified as Internal.';
        }

        return 'File uploaded successfully, encrypted and classified as Confidential.';
    }
}
