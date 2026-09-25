<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AdminFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminFileController as WebAdminFileController;

class AdminFileController extends Controller
{
    /**
     * Upload an Admin File through the Flutter API.
     *
     * The existing Laravel AdminFileController contains
     * the complete AI classification, risk analysis,
     * encryption, storage and audit-log workflow.
     *
     * This API controller only authenticates the API user
     * and forwards the request to that existing workflow.
     */
    public function upload(Request $request)
    {
        $user = $request->user();

        if (!$user || $user->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Administrator access is required.',
            ], 403);
        }

        /*
        |--------------------------------------------------------------------------
        | Make the existing Laravel controller see the API user
        |--------------------------------------------------------------------------
        |
        | The existing AdminFileController uses Auth::id().
        | ApiAuthenticate provides the authenticated user through
        | $request->user().
        |
        | We temporarily set that authenticated user for this request
        | so the existing Laravel workflow can remain unchanged.
        |
        */

        Auth::setUser($user);

        /*
        |--------------------------------------------------------------------------
        | Forward to existing Laravel Admin File workflow
        |--------------------------------------------------------------------------
        */

        $webController = app(
            WebAdminFileController::class
        );

        $webController->store($request);

        /*
        |--------------------------------------------------------------------------
        | Get the newly created file
        |--------------------------------------------------------------------------
        */

        $file = AdminFile::where(
            'admin_id',
            $user->id
        )
        ->latest('id')
        ->first();

        if (!$file) {
            return response()->json([
                'success' => false,
                'message' => 'The file was uploaded but the database record could not be found.',
            ], 500);
        }

        /*
        |--------------------------------------------------------------------------
        | Dynamic success message
        |--------------------------------------------------------------------------
        */

        if ($file->classification === 'public') {

            $message =
                'File uploaded successfully and classified as Public.';

        } elseif ($file->classification === 'internal') {

            $message =
                'File uploaded successfully, encrypted and classified as Internal.';

        } else {

            $message =
                'File uploaded successfully, encrypted and classified as Confidential.';
        }

        /*
        |--------------------------------------------------------------------------
        | Return JSON to Flutter
        |--------------------------------------------------------------------------
        */

        return response()->json([
            'success' => true,

            'message' => $message,

            'file' => [
                'id' =>
                    (int) $file->id,

                'fileName' =>
                    $file->file_name,

                'fileType' =>
                    $file->file_type,

                'classification' =>
                    ucfirst(
                        $file->classification
                    ),

                'isEncrypted' =>
                    (bool) $file->is_encrypted,

                'sensitivityScore' =>
                    (float) $file->sensitivity_score,

                'sensitivityLevel' =>
                    $file->sensitivity_level,

                'aiDescription' =>
                    $file->ai_description,

                'aiRecommendation' =>
                    $file->ai_recommendation,

                'classificationConfidence' =>
                    (float) $file->classification_confidence,

                'createdAt' =>
                    $file->created_at?->toDateTimeString(),
            ],
        ], 201);
    }
}