<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AdminSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | GET ADMIN SETTINGS
    |--------------------------------------------------------------------------
    */

    public function index(Request $request): JsonResponse
    {
        $admin = $request->user();

        if (!$admin) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        $settings = AdminSetting::firstOrCreate(
            [
                'user_id' => $admin->id,
            ],
            [
                'employee_notification' => true,
                'security_alert_notification' => true,
                'approval_notification' => true,
                'auto_logout' => 30,
            ]
        );

        return response()->json([
            'success' => true,
            'settings' => [
                'employee_notification' =>
                    (bool) $settings->employee_notification,

                'security_alert_notification' =>
                    (bool) $settings->security_alert_notification,

                'approval_notification' =>
                    (bool) $settings->approval_notification,

                'auto_logout' =>
                    (int) $settings->auto_logout,
            ],
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE ADMIN SETTINGS
    |--------------------------------------------------------------------------
    */

    public function update(Request $request): JsonResponse
    {
        $admin = $request->user();

        if (!$admin) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        $validated = $request->validate([
            'employee_notification' =>
                'required|boolean',

            'security_alert_notification' =>
                'required|boolean',

            'approval_notification' =>
                'required|boolean',

            'auto_logout' =>
                'required|integer',
        ]);

        $settings = AdminSetting::firstOrCreate(
            [
                'user_id' => $admin->id,
            ],
            [
                'employee_notification' => true,
                'security_alert_notification' => true,
                'approval_notification' => true,
                'auto_logout' => 30,
            ]
        );

        $settings->update([
            'employee_notification' =>
                $validated['employee_notification'],

            'security_alert_notification' =>
                $validated['security_alert_notification'],

            'approval_notification' =>
                $validated['approval_notification'],

            'auto_logout' =>
                $validated['auto_logout'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Settings updated successfully.',
            'settings' => [
                'employee_notification' =>
                    (bool) $settings->employee_notification,

                'security_alert_notification' =>
                    (bool) $settings->security_alert_notification,

                'approval_notification' =>
                    (bool) $settings->approval_notification,

                'auto_logout' =>
                    (int) $settings->auto_logout,
            ],
        ]);
    }
}