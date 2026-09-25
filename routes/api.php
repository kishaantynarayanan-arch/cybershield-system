<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\AdminFileController;
use App\Http\Controllers\Api\ConfidentialFileController;
use App\Http\Controllers\Api\AuditLogController;
use App\Http\Controllers\Api\HistoryController;
use App\Http\Controllers\Api\SettingsController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\DeviceTokenController;
use App\Http\Controllers\Api\ProfileController;


/*
|--------------------------------------------------------------------------
| API LOGIN
|--------------------------------------------------------------------------
*/

Route::post(
    '/login',
    [AuthController::class, 'login']
);


/*
|--------------------------------------------------------------------------
| AUTHENTICATED ADMIN API ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('api.auth')->group(function () {

    // ================================================================
    // DASHBOARD
    // ================================================================

    Route::get(
        '/dashboard',
        [DashboardController::class, 'index']
    );


    // ================================================================
    // PROFILE
    // ================================================================

    Route::get(
        '/profile',
        [ProfileController::class, 'show']
    );

    Route::post(
        '/profile/change-password',
        [ProfileController::class, 'changePassword']
    );


    // ================================================================
    // EMPLOYEE MANAGEMENT
    // ================================================================

    Route::get(
        '/employees',
        [EmployeeController::class, 'index']
    );

    Route::post(
        '/employees',
        [EmployeeController::class, 'store']
    );

    Route::put(
        '/employees/{id}',
        [EmployeeController::class, 'update']
    );

    Route::post(
        '/employees/{id}/approve',
        [EmployeeController::class, 'approve']
    );

    Route::post(
        '/employees/{id}/reject',
        [EmployeeController::class, 'reject']
    );

    Route::post(
        '/employees/{id}/block',
        [EmployeeController::class, 'block']
    );

    Route::post(
        '/employees/{id}/release',
        [EmployeeController::class, 'release']
    );


    // ================================================================
    // ADMIN FILE MANAGEMENT
    // ================================================================

    Route::post(
        '/admin-files/upload',
        [AdminFileController::class, 'upload']
    );

    Route::get(
        '/admin-files/system-list',
        [AdminFileController::class, 'systemList']
    );

    Route::get(
        '/admin-files/{id}/view',
        [AdminFileController::class, 'view']
    );

    Route::delete(
        '/admin-files/{id}',
        [AdminFileController::class, 'destroy']
    );


    // ================================================================
    // CONFIDENTIAL FILE MANAGEMENT
    // ================================================================

    Route::get(
        '/confidential-files',
        [ConfidentialFileController::class, 'index']
    );

    Route::get(
        '/confidential-files/{id}/view',
        [ConfidentialFileController::class, 'view']
    );

    Route::get(
        '/confidential-files/{id}/download',
        [ConfidentialFileController::class, 'download']
    );

    Route::post(
        '/confidential-files/{id}/approve',
        [ConfidentialFileController::class, 'approve']
    );

    Route::post(
        '/confidential-files/{id}/reject',
        [ConfidentialFileController::class, 'reject']
    );


    // ================================================================
    // AUDIT LOGS
    // ================================================================

    Route::get(
        '/audit-logs',
        [AuditLogController::class, 'index']
    );


    // ================================================================
    // HISTORY
    // ================================================================

    Route::get(
        '/history',
        [HistoryController::class, 'index']
    );

    Route::post(
        '/history/employee/{id}/restore',
        [HistoryController::class, 'restoreEmployee']
    );

    Route::delete(
        '/history/employee/{id}/force-delete',
        [HistoryController::class, 'forceDeleteEmployee']
    );

    Route::post(
        '/history/file/{id}/restore',
        [HistoryController::class, 'restoreFile']
    );

    Route::delete(
        '/history/file/{id}/force-delete',
        [HistoryController::class, 'forceDeleteFile']
    );


    // ================================================================
    // SETTINGS
    // ================================================================

    Route::get(
        '/settings',
        [SettingsController::class, 'index']
    );

    Route::post(
        '/settings',
        [SettingsController::class, 'update']
    );


    // ================================================================
    // NOTIFICATIONS
    // ================================================================

    Route::get(
        '/notifications',
        [NotificationController::class, 'index']
    );

    Route::get(
        '/notifications/unread-count',
        [NotificationController::class, 'unreadCount']
    );

    Route::post(
        '/notifications/mark-all-read',
        [NotificationController::class, 'markAllAsRead']
    );

    Route::post(
        '/notifications/{id}/read',
        [NotificationController::class, 'markAsRead']
    );


    // ================================================================
    // DEVICE TOKEN / FCM
    // ================================================================

    Route::post(
        '/device-token',
        [DeviceTokenController::class, 'store']
    );

});