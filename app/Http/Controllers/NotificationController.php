<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function markAsRead(
        Request $request,
        int $id
    ): RedirectResponse {

        $user = Auth::user();

        if (!$user) {
            return redirect()
                ->route('login')
                ->with('error', 'Please login first.');
        }

        $notification = Notification::where('id', $id)
            ->where('user_id', $user->id)
            ->first();

        if (!$notification) {
            return back()
                ->with('error', 'Notification not found.');
        }

        if (!$notification->is_read) {
            $notification->is_read = true;
            $notification->save();
        }

        /*
        |--------------------------------------------------------------------------
        | ADMIN NOTIFICATIONS
        |--------------------------------------------------------------------------
        */
        if ($user->role === 'admin') {

            if (in_array(
                $notification->title,
                [
                    'Internal Document Requires Review',
                    'Confidential Document Requires Review',
                ],
                true
            )) {
                return redirect()->route(
                    'admin.confidential.files',
                    $notification->file_id
                        ? ['file_id' => $notification->file_id]
                        : []
                );
            }

            return redirect()->route('admin.dashboard');
        }

        /*
        |--------------------------------------------------------------------------
        | EMPLOYEE - REQUESTS FOR MY FILES
        |--------------------------------------------------------------------------
        */
        if ($notification->title === 'New Access Request') {
            return redirect()->route(
                'employee.requests',
                $notification->access_request_id
                    ? ['request' => $notification->access_request_id]
                    : []
            );
        }

        /*
        |--------------------------------------------------------------------------
        | EMPLOYEE - MY REQUESTS
        |--------------------------------------------------------------------------
        |
        | Approved / rejected access requests belong to My Requests, not Shared Files.
        |
        */
        if (in_array(
            $notification->title,
            [
                'Access Request Approved',
                'Access Request Rejected',
            ],
            true
        )) {
            return redirect()->route(
                'employee.shared',
                $notification->access_request_id
                    ? ['request' => $notification->access_request_id]
                    : []
            );
        }

        /*
        |--------------------------------------------------------------------------
        | EMPLOYEE - MY FILES
        |--------------------------------------------------------------------------
        |
        | Admin approval / rejection notifications for both Internal and
        | Confidential files should take the owner back to My Files.
        |
        */
        if (in_array(
            $notification->title,
            [
                'Internal File Approved',
                'Internal File Rejected',
                'Confidential File Approved',
                'Confidential File Rejected',
                'File uploaded successfully',
                'New File Uploaded',
                'Malicious File Blocked',
            ],
            true
        )) {
            return redirect()->route(
                'employee.files',
                $notification->file_id
                    ? ['file_id' => $notification->file_id]
                    : []
            );
        }

        /*
        |--------------------------------------------------------------------------
        | EMPLOYEE - SHARED FILES
        |--------------------------------------------------------------------------
        |
        | These are direct-share notifications, not access-request notifications.
        |
        */
        if (in_array(
            $notification->title,
            [
                'File Shared',
                'File Access Revoked',
            ],
            true
        )) {
            return redirect()->route(
                'employee.shared.files',
                $notification->file_id
                    ? ['file_id' => $notification->file_id]
                    : []
            );
        }

        return redirect()->route('employee.dashboard');
    }
}
