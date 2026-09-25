<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $admin = $request->user();

        if (!$admin) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        $notifications = Notification::where('user_id', $admin->id)
            ->latest('created_at')
            ->get()
            ->map(function ($notification) {
                return $this->formatNotification($notification);
            });

        $unreadCount = Notification::where('user_id', $admin->id)
            ->where('is_read', false)
            ->count();

        return response()->json([
            'success' => true,
            'unread_count' => $unreadCount,
            'notifications' => $notifications,
        ]);
    }

    public function unreadCount(Request $request): JsonResponse
    {
        $admin = $request->user();

        if (!$admin) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        $count = Notification::where('user_id', $admin->id)
            ->where('is_read', false)
            ->count();

        return response()->json([
            'success' => true,
            'unread_count' => $count,
        ]);
    }

    public function markAsRead(
        Request $request,
        int $id
    ): JsonResponse {
        $admin = $request->user();

        if (!$admin) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        $notification = Notification::where('id', $id)
            ->where('user_id', $admin->id)
            ->first();

        if (!$notification) {
            return response()->json([
                'success' => false,
                'message' => 'Notification not found.',
            ], 404);
        }

        if (!$notification->is_read) {
            $notification->is_read = true;
            $notification->save();
        }

        $unreadCount = Notification::where('user_id', $admin->id)
            ->where('is_read', false)
            ->count();

        return response()->json([
            'success' => true,
            'message' => 'Notification marked as read.',
            'unread_count' => $unreadCount,
            'notification' => $this->formatNotification($notification),
        ]);
    }

    public function markAllAsRead(Request $request): JsonResponse
    {
        $admin = $request->user();

        if (!$admin) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        Notification::where('user_id', $admin->id)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
            ]);

        return response()->json([
            'success' => true,
            'message' => 'All notifications marked as read.',
            'unread_count' => 0,
        ]);
    }

    private function formatNotification(
        Notification $notification
    ): array {
        return [
            'id' => $notification->id,
            'title' => $notification->title,
            'message' => $notification->message,
            'type' => $notification->type,
            'is_read' => (bool) $notification->is_read,
            'file_id' => $notification->file_id,
            'access_request_id' => $notification->access_request_id,
            'destination' => $this->getDestination($notification),

            'created_at' => optional(
                $notification->created_at
            )->toISOString(),

            'updated_at' => optional(
                $notification->updated_at
            )->toISOString(),
        ];
    }

    private function getDestination(
        Notification $notification
    ): string {
        return match ($notification->title) {
            'Confidential Document Requires Review'
                => 'confidential_files',

            'New Access Request'
                => 'access_requests',

            'Confidential File Approved',
            'Confidential File Rejected',
            'Access Request Approved',
            'Access Request Rejected',
            'File Shared',
            'File Access Revoked'
                => 'files',

            default
                => 'dashboard',
        };
    }
}