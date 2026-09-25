<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\FileShare;
use App\Models\AccessRequest;
use App\Models\EmployeeFile;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class EmployeeController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | ADMIN - View All Employees
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $employees = User::where('role', 'employee')
            ->get();

        return view(
            'admin.employees',
            compact('employees')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | ADMIN - View Employee Details
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $employee = User::where('role', 'employee')
            ->findOrFail($id);

        return view(
            'admin.employee-details',
            compact('employee')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | EMPLOYEE - Dashboard
    |--------------------------------------------------------------------------
    |
    | Dashboard contains actual database/file-system information only.
    |
    | Public:
    | Automatically approved and stored normally.
    |
    | Internal:
    | Requires Administrator approval.
    | After approval, encrypted using AES-256-GCM.
    |
    | Confidential:
    | Requires Administrator approval.
    | After approval, encrypted using AES-256-GCM.
    |
    */

    public function dashboard()
    {
        $employee = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | File Statistics
        |--------------------------------------------------------------------------
        */

        $totalFiles = $employee->files()
            ->count();

        $secureFiles = $employee->files()
            ->where('is_encrypted', true)
            ->count();


        /*
        |--------------------------------------------------------------------------
        | Current Active Access Granted By Employee
        |--------------------------------------------------------------------------
        */

        $now = now();

        $sharedFiles = FileShare::where(
                'owner_id',
                $employee->id
            )
            ->where(
                'status',
                'active'
            )
            ->where(
                'start_date',
                '<=',
                $now
            )
            ->where(
                'expiry_date',
                '>',
                $now
            )
            ->count();


        /*
        |--------------------------------------------------------------------------
        | Current Active Access Available To Employee
        |--------------------------------------------------------------------------
        */

        $sharedWithMe = FileShare::where(
                'shared_user_id',
                $employee->id
            )
            ->where(
                'status',
                'active'
            )
            ->where(
                'start_date',
                '<=',
                $now
            )
            ->where(
                'expiry_date',
                '>',
                $now
            )
            ->count();


        /*
        |--------------------------------------------------------------------------
        | Storage Configuration
        |--------------------------------------------------------------------------
        */

        $storageLimitMb = (int) config(
            'cybershield.storage_limit_mb'
        );

        $storageLimit = $storageLimitMb > 0
            ? $storageLimitMb * 1024 * 1024
            : 0;


        /*
        |--------------------------------------------------------------------------
        | Actual Storage Usage
        |--------------------------------------------------------------------------
        */

        $usedStorage = 0;

        $employeeFiles = $employee->files()
            ->get();

        foreach ($employeeFiles as $file) {

            if (
                !empty($file->file_path) &&
                Storage::exists($file->file_path)
            ) {
                $usedStorage += Storage::size(
                    $file->file_path
                );
            }
        }


        /*
        |--------------------------------------------------------------------------
        | Remaining Storage
        |--------------------------------------------------------------------------
        */

        $remainingStorage = $storageLimit > 0
            ? max(
                0,
                $storageLimit - $usedStorage
            )
            : 0;


        /*
        |--------------------------------------------------------------------------
        | Storage Percentage
        |--------------------------------------------------------------------------
        */

        $storagePercentage = $storageLimit > 0
            ? round(
                ($usedStorage / $storageLimit) * 100
            )
            : 0;

        $storagePercentage = min(
            100,
            max(
                0,
                $storagePercentage
            )
        );


        /*
        |--------------------------------------------------------------------------
        | Storage Progress Colour
        |--------------------------------------------------------------------------
        */

        $storageWarningPercent = (int) config(
            'cybershield.storage_warning_percent'
        );

        $storageDangerPercent = (int) config(
            'cybershield.storage_danger_percent'
        );

        if (
            $storagePercentage <=
            $storageWarningPercent
        ) {

            $storageColor = 'bg-success';

        } elseif (
            $storagePercentage <=
            $storageDangerPercent
        ) {

            $storageColor = 'bg-warning';

        } else {

            $storageColor = 'bg-danger';
        }


        /*
        |--------------------------------------------------------------------------
        | Return Dashboard
        |--------------------------------------------------------------------------
        |
        | AI analysis information is intentionally not loaded here.
        |
        | The AI Security Assistant is already represented inside
        | Secure My Files / file management.
        |
        */

        return view(
            'employee.dashboard',
            compact(
                'employee',
                'totalFiles',
                'secureFiles',
                'sharedFiles',
                'sharedWithMe',
                'storageLimit',
                'usedStorage',
                'remainingStorage',
                'storagePercentage',
                'storageColor'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | EMPLOYEE - Profile
    |--------------------------------------------------------------------------
    */

    public function profile()
    {
        $employee = Auth::user();

        $totalFiles = $employee->files()
            ->count();

        $secureFiles = $employee->files()
            ->where('is_encrypted', true)
            ->count();

        $now = now();

        $sharedFiles = FileShare::where(
                'owner_id',
                $employee->id
            )
            ->where(
                'status',
                'active'
            )
            ->where(
                'start_date',
                '<=',
                $now
            )
            ->where(
                'expiry_date',
                '>',
                $now
            )
            ->count();

        return view(
            'employee.profile',
            compact(
                'employee',
                'totalFiles',
                'secureFiles',
                'sharedFiles'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | EMPLOYEE - Edit Profile
    |--------------------------------------------------------------------------
    */

    public function editProfile()
    {
        $employee = Auth::user();

        return view(
            'employee.edit-profile',
            compact('employee')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | EMPLOYEE - Update Profile
    |--------------------------------------------------------------------------
    */

    public function updateProfile(
        Request $request
    ) {
        $employee = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                Rule::unique('users')
                    ->ignore($employee->id),
            ],
        ]);

        $employee->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return redirect()
            ->route('employee.profile')
            ->with(
                'success',
                'Profile updated successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | EMPLOYEE - Update Profile Photo
    |--------------------------------------------------------------------------
    */

    public function updateProfilePhoto(
        Request $request
    ) {
        $request->validate([
            'profile_photo' =>
                'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $employee = Auth::user();

        if (
            $employee->profile_photo &&
            Storage::disk('public')->exists(
                $employee->profile_photo
            )
        ) {
            Storage::disk('public')->delete(
                $employee->profile_photo
            );
        }

        $path = $request->file(
            'profile_photo'
        )->store(
            'profile_photos',
            'public'
        );

        $employee->profile_photo = $path;

        $employee->save();

        return back()
            ->with(
                'success',
                'Profile photo updated successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | EMPLOYEE - Remove Profile Photo
    |--------------------------------------------------------------------------
    */

    public function removeProfilePhoto()
    {
        $employee = Auth::user();

        if (
            $employee->profile_photo &&
            Storage::disk('public')->exists(
                $employee->profile_photo
            )
        ) {
            Storage::disk('public')->delete(
                $employee->profile_photo
            );
        }

        $employee->profile_photo = null;

        $employee->save();

        return back()
            ->with(
                'success',
                'Profile photo removed successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | EMPLOYEE - Change Password
    |--------------------------------------------------------------------------
    */

    public function changePassword()
    {
        return view(
            'employee.change-password'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | EMPLOYEE - Update Password
    |--------------------------------------------------------------------------
    */

    public function updatePassword(
        Request $request
    ) {
        $request->validate([
            'current_password' =>
                'required',

            'password' =>
                'required|min:8|confirmed',
        ]);

        $employee = Auth::user();

        if (
            !Hash::check(
                $request->current_password,
                $employee->password
            )
        ) {
            return back()
                ->withErrors([
                    'current_password' =>
                        'Current password is incorrect.',
                ]);
        }

        $employee->password = Hash::make(
            $request->password
        );

        $employee->save();

        return redirect()
            ->route('employee.profile')
            ->with(
                'success',
                'Password changed successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | EMPLOYEE - Settings
    |--------------------------------------------------------------------------
    */

    public function settings()
    {
        $employee = Auth::user();

        $storageLimitMb = (int) config(
            'cybershield.storage_limit_mb'
        );

        $storageLimit = $storageLimitMb > 0
            ? $storageLimitMb * 1024 * 1024
            : 0;

        $usedStorage = 0;

        $files = $employee->files()
            ->get();

        foreach ($files as $file) {

            if (
                !empty($file->file_path) &&
                Storage::exists($file->file_path)
            ) {
                $usedStorage += Storage::size(
                    $file->file_path
                );
            }
        }

        $remainingStorage = $storageLimit > 0
            ? max(
                0,
                $storageLimit - $usedStorage
            )
            : 0;

        $storagePercentage = $storageLimit > 0
            ? round(
                ($usedStorage / $storageLimit) * 100
            )
            : 0;

        $storagePercentage = min(
            100,
            max(
                0,
                $storagePercentage
            )
        );

        return view(
            'employee.settings',
            compact(
                'usedStorage',
                'remainingStorage',
                'storageLimit',
                'storagePercentage'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | EMPLOYEE - Access Requests
    |--------------------------------------------------------------------------
    */

    public function accessRequests(
        Request $request
    ) {
        $selectedRequestId =
            $request->query('request');

        $reviewRequest =
            $request->boolean('review');

        $selectedRequest = null;

        $selectedRequestType = null;


        /*
        |--------------------------------------------------------------------------
        | Find Selected Request
        |--------------------------------------------------------------------------
        */

        if ($selectedRequestId) {

            /*
            |--------------------------------------------------------------------------
            | Request Made By Another Employee For My File
            |--------------------------------------------------------------------------
            */

            $selectedRequest =
                AccessRequest::with([
                    'file',
                    'employee'
                ])
                ->where(
                    'id',
                    $selectedRequestId
                )
                ->whereHas(
                    'file',
                    function ($query) {
                        $query->where(
                            'user_id',
                            Auth::id()
                        );
                    }
                )
                ->first();

            if ($selectedRequest) {

                $selectedRequestType =
                    'owner';

                $selectedRequest->share =
                    FileShare::where(
                        'file_id',
                        $selectedRequest->file_id
                    )
                    ->where(
                        'shared_user_id',
                        $selectedRequest->employee_id
                    )
                    ->latest()
                    ->first();
            }


            /*
            |--------------------------------------------------------------------------
            | Request Made By Current Employee
            |--------------------------------------------------------------------------
            */

            if (!$selectedRequest) {

                $selectedRequest =
                    AccessRequest::with([
                        'file',
                        'employee'
                    ])
                    ->where(
                        'id',
                        $selectedRequestId
                    )
                    ->where(
                        'employee_id',
                        Auth::id()
                    )
                    ->first();

                if ($selectedRequest) {

                    $selectedRequestType =
                        'requester';

                    $selectedRequest->share =
                        FileShare::where(
                            'file_id',
                            $selectedRequest->file_id
                        )
                        ->where(
                            'shared_user_id',
                            Auth::id()
                        )
                        ->latest()
                        ->first();
                }
            }
        }


        /*
        |--------------------------------------------------------------------------
        | Pagination Configuration
        |--------------------------------------------------------------------------
        */

        $pageSize = (int) config(
            'cybershield.pagination_size'
        );

        if ($pageSize < 1) {
            $pageSize = 1;
        }


        /*
        |--------------------------------------------------------------------------
        | Determine Page For My Requests
        |--------------------------------------------------------------------------
        */

        $myRequestsPage = 1;

        if (
            $selectedRequest &&
            $selectedRequestType === 'requester'
        ) {

            $allRequestIds =
                AccessRequest::where(
                    'employee_id',
                    Auth::id()
                )
                ->latest()
                ->pluck('id')
                ->values();

            $requestPosition =
                $allRequestIds->search(
                    (int) $selectedRequestId
                );

            if ($requestPosition !== false) {

                $myRequestsPage =
                    floor(
                        $requestPosition /
                        $pageSize
                    ) + 1;
            }
        }


        /*
        |--------------------------------------------------------------------------
        | Determine Page For Requests For My Files
        |--------------------------------------------------------------------------
        */

        $ownerRequestsPage = 1;

        if (
            $selectedRequest &&
            $selectedRequestType === 'owner'
        ) {

            $allOwnerRequestIds =
                AccessRequest::whereHas(
                    'file',
                    function ($query) {
                        $query->where(
                            'user_id',
                            Auth::id()
                        );
                    }
                )
                ->latest()
                ->pluck('id')
                ->values();

            $requestPosition =
                $allOwnerRequestIds->search(
                    (int) $selectedRequestId
                );

            if ($requestPosition !== false) {

                $ownerRequestsPage =
                    floor(
                        $requestPosition /
                        $pageSize
                    ) + 1;
            }
        }


        /*
        |--------------------------------------------------------------------------
        | Requests Made By Current Employee
        |--------------------------------------------------------------------------
        */

        $requests =
            AccessRequest::with([
                'file',
                'employee'
            ])
            ->where(
                'employee_id',
                Auth::id()
            )
            ->latest()
            ->paginate(
                $pageSize,
                ['*'],
                'my_requests_page',
                $myRequestsPage
            );


        foreach ($requests as $accessRequest) {

            $accessRequest->share =
                FileShare::where(
                    'file_id',
                    $accessRequest->file_id
                )
                ->where(
                    'shared_user_id',
                    Auth::id()
                )
                ->latest()
                ->first();
        }


        /*
        |--------------------------------------------------------------------------
        | Requests Made By Other Employees For My Files
        |--------------------------------------------------------------------------
        */

        $ownerRequests =
            AccessRequest::with([
                'file',
                'employee'
            ])
            ->whereHas(
                'file',
                function ($query) {
                    $query->where(
                        'user_id',
                        Auth::id()
                    );
                }
            )
            ->latest()
            ->paginate(
                $pageSize,
                ['*'],
                'owner_requests_page',
                $ownerRequestsPage
            );


        foreach ($ownerRequests as $accessRequest) {

            $accessRequest->share =
                FileShare::where(
                    'file_id',
                    $accessRequest->file_id
                )
                ->where(
                    'shared_user_id',
                    $accessRequest->employee_id
                )
                ->latest()
                ->first();
        }


        return view(
            'employee.access-request',
            compact(
                'requests',
                'ownerRequests',
                'selectedRequest',
                'selectedRequestType',
                'selectedRequestId',
                'reviewRequest'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | EMPLOYEE - Request Access
    |--------------------------------------------------------------------------
    |
    | Public files do not require access requests.
    |
    | Internal and Confidential files:
    | - Must be Administrator approved.
    | - Must already be encrypted.
    | - Then the owner decides whether to approve access.
    |
    */

    public function requestAccess(
        Request $request,
        $id
    ) {
        $employee = Auth::user();

        if (
            $employee->status === 'Blocked'
        ) {
            return back()
                ->with(
                    'error',
                    'Your account is currently restricted.'
                );
        }

        $request->validate([
            'reason' =>
                'required|string|max:500',
        ]);

        $file = EmployeeFile::findOrFail($id);


        /*
        |--------------------------------------------------------------------------
        | Cannot Request Own File
        |--------------------------------------------------------------------------
        */

        if (
            $file->user_id ===
            Auth::id()
        ) {
            return back()
                ->with(
                    'error',
                    'You cannot request access to your own file.'
                );
        }


        $classification =
            strtolower(
                trim(
                    (string) $file->classification
                )
            );


        /*
        |--------------------------------------------------------------------------
        | Public Files
        |--------------------------------------------------------------------------
        */

        if (
            $classification === 'public'
        ) {
            return back()
                ->with(
                    'error',
                    'Public files can be viewed directly.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Internal + Confidential
        |--------------------------------------------------------------------------
        |
        | Both require Administrator approval and encryption.
        |
        */

        if (
            in_array(
                $classification,
                [
                    'internal',
                    'confidential'
                ],
                true
            )
        ) {

            if (
                $file->approval_status !==
                'Approved'
            ) {

                return back()
                    ->with(
                        'error',
                        'This file has not been approved by the Administrator.'
                    );
            }

            if (
                !$file->is_encrypted
            ) {

                return back()
                    ->with(
                        'error',
                        'This protected file has not been encrypted yet.'
                    );
            }
        }


        /*
        |--------------------------------------------------------------------------
        | Unsupported Classification
        |--------------------------------------------------------------------------
        */

        if (
            !in_array(
                $classification,
                [
                    'internal',
                    'confidential'
                ],
                true
            )
        ) {

            return back()
                ->with(
                    'error',
                    'This file is not currently available for access requests.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Check Existing Pending Request
        |--------------------------------------------------------------------------
        */

        $exists =
            AccessRequest::where(
                    'employee_id',
                    Auth::id()
                )
                ->where(
                    'file_id',
                    $id
                )
                ->where(
                    'status',
                    'Pending'
                )
                ->exists();

        if ($exists) {

            return back()
                ->with(
                    'error',
                    'You already have a pending request for this file.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Create Access Request
        |--------------------------------------------------------------------------
        */

        $accessRequest =
            AccessRequest::create([
                'employee_id' =>
                    Auth::id(),

                'file_id' =>
                    $id,

                'reason' =>
                    $request->reason,

                'status' =>
                    'Pending',

                'requested_at' =>
                    now(),
            ]);


        /*
        |--------------------------------------------------------------------------
        | Notify File Owner
        |--------------------------------------------------------------------------
        */

        Notification::create([
            'user_id' =>
                $file->user_id,

            'file_id' =>
                $file->id,

            'access_request_id' =>
                $accessRequest->id,

            'title' =>
                'New Access Request',

            'message' =>
                $employee->name .
                ' requested access to "' .
                $file->file_name .
                '".',

            'type' =>
                'info',
        ]);


        return back()
            ->with(
                'success',
                'Access request submitted successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | EMPLOYEE - Cancel Access Request
    |--------------------------------------------------------------------------
    */

    public function cancelRequest($id)
    {
        $request =
            AccessRequest::where(
                    'id',
                    $id
                )
                ->where(
                    'employee_id',
                    Auth::id()
                )
                ->where(
                    'status',
                    'Pending'
                )
                ->firstOrFail();

        $request->delete();

        return back()
            ->with(
                'success',
                'Access request cancelled successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | EMPLOYEE - Available Files
    |--------------------------------------------------------------------------
    |
    | Other employees can only see files that are actually available:
    |
    | Public:
    | Approved + unencrypted.
    |
    | Internal:
    | Approved + encrypted.
    |
    | Confidential:
    | Approved + encrypted.
    |
    */

    public function availableFiles()
    {
        $pageSize = (int) config(
            'cybershield.pagination_size'
        );

        if ($pageSize < 1) {
            $pageSize = 1;
        }


        $files =
            EmployeeFile::where(
                'user_id',
                '!=',
                Auth::id()
            )
            ->where(
                function ($query) {

                    /*
                    |--------------------------------------------------------------------------
                    | Public Files
                    |--------------------------------------------------------------------------
                    */

                    $query->where(
                        function ($query) {

                            $query->where(
                                'classification',
                                'public'
                            )
                            ->where(
                                'approval_status',
                                'Approved'
                            )
                            ->where(
                                'is_encrypted',
                                false
                            );

                        }
                    )


                    /*
                    |--------------------------------------------------------------------------
                    | Internal + Confidential Files
                    |--------------------------------------------------------------------------
                    */

                    ->orWhere(
                        function ($query) {

                            $query->whereIn(
                                'classification',
                                [
                                    'internal',
                                    'confidential'
                                ]
                            )
                            ->where(
                                'approval_status',
                                'Approved'
                            )
                            ->where(
                                'is_encrypted',
                                true
                            );

                        }
                    );

                }
            )
            ->latest()
            ->paginate(
                $pageSize
            );


        return view(
            'employee.available-files',
            compact('files')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | EMPLOYEE - View Public File
    |--------------------------------------------------------------------------
    */

    public function viewPublicFile($id)
    {
        $file =
            EmployeeFile::where(
                'id',
                $id
            )
            ->where(
                'classification',
                'public'
            )
            ->where(
                'approval_status',
                'Approved'
            )
            ->where(
                'is_encrypted',
                false
            )
            ->where(
                'user_id',
                '!=',
                Auth::id()
            )
            ->firstOrFail();


        if (
            !Storage::exists(
                $file->file_path
            )
        ) {
            abort(
                404,
                'File not found.'
            );
        }


        $content =
            Storage::get(
                $file->file_path
            );


        return response(
            $content
        )
        ->header(
            'Content-Type',
            Storage::mimeType(
                $file->file_path
            )
            ?? 'application/octet-stream'
        )
        ->header(
            'Content-Disposition',
            'inline; filename="' .
            $file->file_name .
            '"'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | EMPLOYEE - Download Public File
    |--------------------------------------------------------------------------
    */

    public function downloadPublicFile($id)
    {
        $file =
            EmployeeFile::where(
                'id',
                $id
            )
            ->where(
                'classification',
                'public'
            )
            ->where(
                'approval_status',
                'Approved'
            )
            ->where(
                'is_encrypted',
                false
            )
            ->where(
                'user_id',
                '!=',
                Auth::id()
            )
            ->firstOrFail();


        if (
            !Storage::exists(
                $file->file_path
            )
        ) {
            abort(
                404,
                'File not found.'
            );
        }


        return Storage::download(
            $file->file_path,
            $file->file_name
        );
    }


    /*
    |--------------------------------------------------------------------------
    | ADMIN - Delete Selected Employees
    |--------------------------------------------------------------------------
    */

    public function deleteSelected(
        Request $request
    ) {
        $request->validate([
            'employees' =>
                'required|array',
        ]);


        User::whereIn(
                'id',
                $request->employees
            )
            ->where(
                'role',
                'employee'
            )
            ->delete();


        return redirect()
            ->route(
                'admin.employees'
            )
            ->with(
                'success',
                'Selected employee(s) moved to the Recycle Bin successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | EMPLOYEE - File Access Requests
    |--------------------------------------------------------------------------
    */

    public function fileRequests($id)
    {
        $file =
            EmployeeFile::where(
                'id',
                $id
            )
            ->where(
                'user_id',
                Auth::id()
            )
            ->firstOrFail();


        $requests =
            AccessRequest::with(
                'employee'
            )
            ->where(
                'file_id',
                $id
            )
            ->latest()
            ->get();


        return view(
            'employee.file-requests',
            compact(
                'file',
                'requests'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | EMPLOYEE - Approve Access Request
    |--------------------------------------------------------------------------
    |
    | The file owner approves access.
    |
    | Permission:
    | - View Only
    | - View & Download
    |
    | Access must have:
    | - Approved protected file
    | - Encryption
    | - Start date/time
    | - Expiry date/time
    |
    */

    public function approveRequest(
        Request $request,
        $id
    ) {
        $request->validate([
            'permission' =>
                'required|in:view,download',

            'start_date' =>
                'required|date',

            'start_time' =>
                'required',

            'expiry_date' =>
                'required|date',

            'expiry_time' =>
                'required',
        ]);


        $accessRequest =
            AccessRequest::findOrFail(
                $id
            );


        /*
        |--------------------------------------------------------------------------
        | Request Must Still Be Pending
        |--------------------------------------------------------------------------
        */

        if (
            $accessRequest->status !==
            'Pending'
        ) {

            return back()
                ->with(
                    'error',
                    'This access request has already been processed.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Get File
        |--------------------------------------------------------------------------
        */

        $file =
            EmployeeFile::findOrFail(
                $accessRequest->file_id
            );


        /*
        |--------------------------------------------------------------------------
        | Only File Owner Can Approve
        |--------------------------------------------------------------------------
        */

        if (
            $file->user_id !=
            Auth::id()
        ) {
            abort(403);
        }


        $classification =
            strtolower(
                trim(
                    (string) $file->classification
                )
            );


        /*
        |--------------------------------------------------------------------------
        | Only Internal / Confidential Protected Files
        |--------------------------------------------------------------------------
        */

        if (
            !in_array(
                $classification,
                [
                    'internal',
                    'confidential'
                ],
                true
            )
        ) {

            return back()
                ->with(
                    'error',
                    'Only approved protected files can use access requests.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Administrator Approval Required
        |--------------------------------------------------------------------------
        */

        if (
            $file->approval_status !==
            'Approved'
        ) {

            return back()
                ->with(
                    'error',
                    'This file has not been approved by the Administrator.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Encryption Required
        |--------------------------------------------------------------------------
        */

        if (
            !$file->is_encrypted
        ) {

            return back()
                ->with(
                    'error',
                    'This protected file has not been encrypted yet.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Build Access Start / Expiry
        |--------------------------------------------------------------------------
        */

        $start = Carbon::parse(
            $request->start_date .
            ' ' .
            $request->start_time
        );

        $expiry = Carbon::parse(
            $request->expiry_date .
            ' ' .
            $request->expiry_time
        );


        /*
        |--------------------------------------------------------------------------
        | Start Must Be In Future
        |--------------------------------------------------------------------------
        */

        if (
            $start->isPast()
        ) {

            return back()
                ->with(
                    'error',
                    'The access start date and time must be in the future.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Expiry Must Be After Start
        |--------------------------------------------------------------------------
        */

        if (
            $expiry->lessThanOrEqualTo(
                $start
            )
        ) {

            return back()
                ->with(
                    'error',
                    'The expiry date and time must be after the access start date and time.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Expiry Must Be In Future
        |--------------------------------------------------------------------------
        */

        if (
            $expiry->isPast()
        ) {

            return back()
                ->with(
                    'error',
                    'The access expiry date and time must be in the future.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Create Access Permission
        |--------------------------------------------------------------------------
        */

        FileShare::create([
            'file_id' =>
                $file->id,

            'owner_id' =>
                Auth::id(),

            'shared_user_id' =>
                $accessRequest->employee_id,

            'permission' =>
                $request->permission,

            'start_date' =>
                $start,

            'expiry_date' =>
                $expiry,

            'reason' =>
                $accessRequest->reason
                ??
                'Access granted by the file owner.',

            'status' =>
                'active',
        ]);


        /*
        |--------------------------------------------------------------------------
        | Update Access Request
        |--------------------------------------------------------------------------
        */

        $accessRequest->status =
            'Approved';

        $accessRequest->reviewed_by =
            Auth::id();

        $accessRequest->reviewed_at =
            now();

        $accessRequest->save();


        /*
        |--------------------------------------------------------------------------
        | Notify Requesting Employee
        |--------------------------------------------------------------------------
        */

        Notification::create([
            'user_id' =>
                $accessRequest->employee_id,

            'file_id' =>
                $file->id,

            'access_request_id' =>
                $accessRequest->id,

            'title' =>
                'Access Request Approved',

            'message' =>
                'Your request to access "' .
                $file->file_name .
                '" has been approved until ' .
                $expiry->format(
                    'd M Y H:i'
                ) .
                '.',

            'type' =>
                'success',
        ]);


        return back()
            ->with(
                'success',
                'Access request approved successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | EMPLOYEE - Reject Access Request
    |--------------------------------------------------------------------------
    */

    public function rejectRequest($id)
    {
        $accessRequest =
            AccessRequest::findOrFail(
                $id
            );


        /*
        |--------------------------------------------------------------------------
        | Request Must Still Be Pending
        |--------------------------------------------------------------------------
        */

        if (
            $accessRequest->status !==
            'Pending'
        ) {

            return back()
                ->with(
                    'error',
                    'This access request has already been processed.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Get File
        |--------------------------------------------------------------------------
        */

        $file =
            EmployeeFile::findOrFail(
                $accessRequest->file_id
            );


        /*
        |--------------------------------------------------------------------------
        | Only File Owner Can Reject
        |--------------------------------------------------------------------------
        */

        if (
            $file->user_id !=
            Auth::id()
        ) {
            abort(403);
        }


        /*
        |--------------------------------------------------------------------------
        | Reject Request
        |--------------------------------------------------------------------------
        */

        $accessRequest->status =
            'Rejected';

        $accessRequest->reviewed_by =
            Auth::id();

        $accessRequest->reviewed_at =
            now();

        $accessRequest->save();


        /*
        |--------------------------------------------------------------------------
        | Notify Requesting Employee
        |--------------------------------------------------------------------------
        */

        Notification::create([
            'user_id' =>
                $accessRequest->employee_id,

            'file_id' =>
                $file->id,

            'access_request_id' =>
                $accessRequest->id,

            'title' =>
                'Access Request Rejected',

            'message' =>
                'Your request to access "' .
                $file->file_name .
                '" has been rejected.',

            'type' =>
                'warning',
        ]);


        return back()
            ->with(
                'success',
                'Access request rejected successfully.'
            );
    }
}