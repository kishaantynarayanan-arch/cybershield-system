<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

use App\Mail\SendOtpMail;
use App\Mail\EmployeeRegistrationApproved;
use App\Models\AdminSetting;
use App\Models\AuditLog;
use App\Models\EmployeeFile;
use App\Models\Notification;
use App\Models\User;

use App\Services\EncryptionService;

class AdminController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | ADMIN DASHBOARD
    |--------------------------------------------------------------------------
    */

    public function dashboard()
    {
        // Total employees
        $totalEmployees = User::where('role', 'employee')
            ->count();

        // Approved employees
        $approvedEmployees = User::where('role', 'employee')
            ->where('status', 'Approved')
            ->count();

        // Pending employee registrations
        $pendingEmployees = User::where('role', 'employee')
            ->where('status', 'Pending')
            ->count();

        // Pending employee count
        $pendingCount = $pendingEmployees;

        /*
        |--------------------------------------------------------------------------
        | CONFIDENTIAL FILES WAITING FOR ADMIN REVIEW
        |--------------------------------------------------------------------------
        */

        $pendingConfidentialFiles = EmployeeFile::with('user')
            ->where('classification', 'confidential')
            ->where('approval_status', 'Pending')
            ->latest()
            ->get();

        /*
        |--------------------------------------------------------------------------
        | AI SECURITY FINDINGS
        |--------------------------------------------------------------------------
        */

        $threatAlerts = EmployeeFile::where(
            'classification',
            'confidential'
        )
            ->where(
                'approval_status',
                'Pending'
            )
            ->count();


        /*
        |--------------------------------------------------------------------------
        | THREAT DETECTION OVERVIEW
        |--------------------------------------------------------------------------
        |
        | Get total AI risk levels from employee uploaded files.
        |
        */

        $lowRisk = EmployeeFile::whereRaw(
            'LOWER(sensitivity_level) = ?',
            ['low']
        )->count();

        $mediumRisk = EmployeeFile::whereRaw(
            'LOWER(sensitivity_level) = ?',
            ['medium']
        )->count();

        $highRisk = EmployeeFile::whereRaw(
            'LOWER(sensitivity_level) = ?',
            ['high']
        )->count();

        /*
        |--------------------------------------------------------------------------
        | FILE STATISTICS
        |--------------------------------------------------------------------------
        */

        $totalFiles = EmployeeFile::count();

        $publicFiles = EmployeeFile::where(
            'classification',
            'public'
        )->count();

        $internalFiles = EmployeeFile::where(
            'classification',
            'internal'
        )->count();

        $confidentialFiles = EmployeeFile::where(
            'classification',
            'confidential'
        )->count();

        /*
        |--------------------------------------------------------------------------
        | FILE APPROVAL STATISTICS
        |--------------------------------------------------------------------------
        */

        $approvedFiles = EmployeeFile::where(
            'approval_status',
            'Approved'
        )->count();

        $pendingFiles = EmployeeFile::where(
            'approval_status',
            'Pending'
        )->count();

        $rejectedFiles = EmployeeFile::where(
            'approval_status',
            'Rejected'
        )->count();

        return view(
            'admin.dashboard',
                compact(
            'pendingEmployees',
            'totalEmployees',
            'approvedEmployees',
            'pendingCount',
            'pendingConfidentialFiles',
            'threatAlerts',
            'lowRisk',
            'mediumRisk',
            'highRisk',
            'totalFiles',
            'publicFiles',
            'internalFiles',
            'confidentialFiles',
            'approvedFiles',
            'pendingFiles',
            'rejectedFiles'
        )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | APPROVE EMPLOYEE
    |--------------------------------------------------------------------------
    */
            public function approve($id)
        {
            $user = User::findOrFail($id);

            $user->status = 'Approved';

            $user->otp = null;
            $user->otp_verified = false;

            $user->save();

            /*
            |--------------------------------------------------------------------------
            | SEND APPROVAL EMAIL
            |--------------------------------------------------------------------------
            */

            Mail::to($user->email)
                ->send(
                    new EmployeeRegistrationApproved($user)
                );

            /*
            |--------------------------------------------------------------------------
            | AUDIT LOG
            |--------------------------------------------------------------------------
            */

            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => 'Approve Employee',
                'module' => 'Employee Management',
                'description' =>
                    'Approved employee account: ' .
                    $user->name,
                'status' => 'Success',
            ]);

            return redirect()
                ->route('admin.employees')
                ->with(
                    'success',
                    'Employee approved successfully.'
                );
        }


    /*
    |--------------------------------------------------------------------------
    | REJECT EMPLOYEE
    |--------------------------------------------------------------------------
    */

    public function reject($id)
    {
        $user = User::findOrFail($id);

        $user->status = 'Rejected';

        $user->save();

        /*
        |--------------------------------------------------------------------------
        | AUDIT LOG
        |--------------------------------------------------------------------------
        */

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'Reject Employee',
            'module' => 'Employee Management',
            'description' =>
                'Rejected employee account: ' .
                $user->name,
            'status' => 'Success',
        ]);

        return redirect()
            ->back()
            ->with(
                'success',
                'Employee rejected successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | ADMIN PROFILE
    |--------------------------------------------------------------------------
    */

    public function profile()
    {
        $admin = Auth::user();

        return view(
            'admin.profile',
            compact('admin')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE ADMIN PROFILE PHOTO
    |--------------------------------------------------------------------------
    */

    public function updateProfilePhoto(Request $request)
    {
        $request->validate([
            'profile_photo' =>
                'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $admin = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | DELETE OLD PHOTO
        |--------------------------------------------------------------------------
        */

        if (
            $admin->profile_photo &&
            Storage::disk('public')->exists(
                $admin->profile_photo
            )
        ) {
            Storage::disk('public')->delete(
                $admin->profile_photo
            );
        }

        /*
        |--------------------------------------------------------------------------
        | STORE NEW PHOTO
        |--------------------------------------------------------------------------
        */

        $path = $request
            ->file('profile_photo')
            ->store(
                'profile_photos',
                'public'
            );

        $admin->profile_photo = $path;

        $admin->save();

        return back()->with(
            'success',
            'Profile photo updated successfully.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | REMOVE ADMIN PROFILE PHOTO
    |--------------------------------------------------------------------------
    */

    public function removeProfilePhoto()
    {
        $admin = Auth::user();

        if (
            $admin->profile_photo &&
            Storage::disk('public')->exists(
                $admin->profile_photo
            )
        ) {
            Storage::disk('public')->delete(
                $admin->profile_photo
            );
        }

        $admin->profile_photo = null;

        $admin->save();

        return back()->with(
            'success',
            'Profile photo removed successfully.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | ADMIN SETTINGS
    |--------------------------------------------------------------------------
    */

    public function settings()
    {
        $admin = Auth::user();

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

        return view(
            'admin.settings',
            compact(
                'admin',
                'settings'
            )
        );
    }
/*
|--------------------------------------------------------------------------
| UPDATE ADMIN SETTINGS
|--------------------------------------------------------------------------
*/

public function updateSettings(Request $request)
{
    $request->validate([
        'password' =>
            'nullable|confirmed|min:8',

        'auto_logout' =>
            'required|integer',
    ]);

    $admin = Auth::user();

    /*
    |--------------------------------------------------------------------------
    | UPDATE PASSWORD
    |--------------------------------------------------------------------------
    */

    if ($request->filled('password')) {

        $admin->password =
            Hash::make(
                $request->password
            );

        $admin->save();
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE SETTINGS
    |--------------------------------------------------------------------------
    */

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
            $request->has(
                'employee_notification'
            ),

        'security_alert_notification' =>
            $request->has(
                'security_alert_notification'
            ),

        'approval_notification' =>
            $request->has(
                'approval_notification'
            ),

        'auto_logout' =>
            $request->auto_logout,
    ]);


    /*
    |--------------------------------------------------------------------------
    | SUCCESS MESSAGE
    |--------------------------------------------------------------------------
    */

    return redirect()
        ->back()
        ->with(
            'success',
            'Settings updated successfully.'
        );
}
    /*
    |--------------------------------------------------------------------------
    | ADMIN AUDIT LOGS
    |--------------------------------------------------------------------------
    */

    public function auditLogs(Request $request)
    {
        $query = AuditLog::with('user');

        /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where(
                    'description',
                    'like',
                    '%' . $search . '%'
                )
                ->orWhere(
                    'action',
                    'like',
                    '%' . $search . '%'
                )
                ->orWhereHas(
                    'user',
                    function ($user) use ($search) {

                        $user->where(
                            'name',
                            'like',
                            '%' . $search . '%'
                        );
                    }
                );
            });
        }

        /*
        |--------------------------------------------------------------------------
        | ROLE FILTER
        |--------------------------------------------------------------------------
        */

        if ($request->filled('role')) {

            $query->whereHas(
                'user',
                function ($q) use ($request) {

                    $q->where(
                        'role',
                        $request->role
                    );
                }
            );
        }

        /*
        |--------------------------------------------------------------------------
        | DATE FILTER
        |--------------------------------------------------------------------------
        */

        if ($request->filled('date')) {

            $query->whereDate(
                'created_at',
                $request->date
            );
        }

        $logs = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'admin.audit-logs',
            compact('logs')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | BLOCK EMPLOYEE ACCOUNT
    |--------------------------------------------------------------------------
    */

    public function blockEmployeeAccount($id)
    {
        $employee = User::findOrFail($id);

        $employee->status = 'Blocked';

        $employee->save();

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'Block Employee',
            'module' => 'Employee Management',
            'description' =>
                'Blocked employee account: ' .
                $employee->name,
            'status' => 'Success',
        ]);

        return redirect()
            ->route(
                'admin.employee.show',
                $employee->id
            )
            ->with(
                'success',
                'Employee account blocked successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | RELEASE EMPLOYEE ACCOUNT
    |--------------------------------------------------------------------------
    */

    public function releaseEmployeeAccount($id)
    {
        $employee = User::findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | CHECK BLOCKED STATUS
        |--------------------------------------------------------------------------
        |
        | blockEmployeeAccount() uses "Blocked",
        | so we check the same status here.
        |
        */

        if (
            $employee->status !== 'Blocked'
        ) {

            return redirect()
                ->back()
                ->with(
                    'error',
                    'This employee account is not currently blocked.'
                );
        }

        $employee->status = 'Approved';

        $employee->save();

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'Release Employee',
            'module' => 'Employee Management',
            'description' =>
                'Released employee account: ' .
                $employee->name,
            'status' => 'Success',
        ]);

        return redirect()
            ->route(
                'admin.employee.show',
                $employee->id
            )
            ->with(
                'success',
                'Employee account unblocked successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | APPROVE CONFIDENTIAL FILE
    |--------------------------------------------------------------------------
    |
    | Only Confidential documents should reach this function.
    |
    */

    public function approveFile($id)
    {
        $file = EmployeeFile::with('user')
            ->findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | SECURITY CHECK
        |--------------------------------------------------------------------------
        */

        if (
            strtolower($file->classification)
            !== 'confidential'
        ) {
            abort(403);
        }

        /*
        |--------------------------------------------------------------------------
        | CHECK CURRENT STATUS
        |--------------------------------------------------------------------------
        */

        if (
            $file->approval_status !== 'Pending'
        ) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    'This confidential file has already been processed.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | APPROVE
        |--------------------------------------------------------------------------
        |
        | The file was already encrypted when uploaded.
        | Approval only changes the approval status.
        |
        */

        $file->approval_status = 'Approved';

        $file->save();

        /*
        |--------------------------------------------------------------------------
        | RESOLVE ADMIN REVIEW NOTIFICATION
        |--------------------------------------------------------------------------
        |
        | Resolve only the pending review notification for this exact file.
        | The notification remains stored in the database.
        |
        */

        Notification::where('user_id', Auth::id())
            ->where('file_id', $file->id)
            ->where(
                'title',
                'Confidential Document Requires Review'
            )
            ->where('is_resolved', false)
            ->update([
                'is_resolved' => true,
                'resolved_at' => now(),
            ]);

        /*
        |--------------------------------------------------------------------------
        | NOTIFY EMPLOYEE
        |--------------------------------------------------------------------------
        */

        Notification::create([
                'user_id' =>
                    $file->user_id,

                'file_id' =>
                    $file->id,

                'title' =>
                    'Confidential File Approved',

                'message' =>
                    'Your confidential file "' .
                    $file->file_name .
                    '" has been approved by the Administrator.',

                'type' =>
                    'success',
            ]);

        /*
        |--------------------------------------------------------------------------
        | AUDIT LOG
        |--------------------------------------------------------------------------
        */

        AuditLog::create([
            'user_id' =>
                Auth::id(),

            'action' =>
                'Approve Confidential File',

            'module' =>
                'AI Security Assistant',

            'description' =>
                'Approved confidential file: ' .
                $file->file_name .
                ' | Employee: ' .
                ($file->user->name ?? 'Unknown') .
                ' | AI Sensitivity Score: ' .
                number_format(
                    (float) $file->sensitivity_score,
                    2
                ) .
                ' |  Sensitivity Level: ' .
                $file->sensitivity_level,

            'status' =>
                'Success',
        ]);

        return redirect()
            ->back()
            ->with(
                'success',
                'Confidential file approved successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | REJECT CONFIDENTIAL FILE
    |--------------------------------------------------------------------------
    */

    public function rejectFile($id)
    {
        $file = EmployeeFile::with('user')
            ->findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | SECURITY CHECK
        |--------------------------------------------------------------------------
        */

        if (
            strtolower($file->classification)
            !== 'confidential'
        ) {
            abort(403);
        }

        /*
        |--------------------------------------------------------------------------
        | CHECK CURRENT STATUS
        |--------------------------------------------------------------------------
        */

        if (
            $file->approval_status !== 'Pending'
        ) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    'This confidential file has already been processed.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | REJECT
        |--------------------------------------------------------------------------
        */

        $file->approval_status = 'Rejected';

        $file->save();

        /*
        |--------------------------------------------------------------------------
        | RESOLVE ADMIN REVIEW NOTIFICATION
        |--------------------------------------------------------------------------
        |
        | Resolve only the pending review notification for this exact file.
        | The notification remains stored in the database.
        |
        */

        Notification::where('user_id', Auth::id())
            ->where('file_id', $file->id)
            ->where(
                'title',
                'Confidential Document Requires Review'
            )
            ->where('is_resolved', false)
            ->update([
                'is_resolved' => true,
                'resolved_at' => now(),
            ]);

        /*
        |--------------------------------------------------------------------------
        | NOTIFY EMPLOYEE
        |--------------------------------------------------------------------------
        */

        Notification::create([
                    'user_id' =>
                        $file->user_id,

                    'file_id' =>
                        $file->id,

                    'title' =>
                        'Confidential File Rejected',

                    'message' =>
                        'Your confidential file "' .
                        $file->file_name .
                        '" has been rejected by the Administrator.',

                    'type' =>
                        'warning',
                ]);

        /*
        |--------------------------------------------------------------------------
        | AUDIT LOG
        |--------------------------------------------------------------------------
        */

        AuditLog::create([
            'user_id' =>
                Auth::id(),

            'action' =>
                'Reject Confidential File',

            'module' =>
                'AI Security Assistant',

            'description' =>
                'Rejected confidential file: ' .
                $file->file_name .
                ' | Employee: ' .
                ($file->user->name ?? 'Unknown') .
                ' | AI Risk Score: ' .
                number_format(
                    (float) $file->sensitivity_score,
                    2
                ) .
                ' | Sensitivity Level: ' .
                $file->sensitivity_level,

            'status' =>
                'Success',
        ]);

        return redirect()
            ->back()
            ->with(
                'success',
                'Confidential file rejected successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | CONFIDENTIAL FILES
    |--------------------------------------------------------------------------
    |
    | Admin only sees Confidential documents that still require review.
    |
    */

        public function confidentialFiles(Request $request)
        {
            $files = EmployeeFile::with('user')
                ->where(
                    'classification',
                    'confidential'
                )
                ->where(
                    'approval_status',
                    'Pending'
                )
                ->latest()
                ->get();

            /*
            |--------------------------------------------------------------------------
            | FILE FROM NOTIFICATION
            |--------------------------------------------------------------------------
            |
            | When the Administrator clicks a Confidential File notification,
            | the notification sends the exact file_id here.
            |
            */

            $selectedFileId = $request->query('file_id');

            return view(
                'admin.confidential-files',
                compact(
                    'files',
                    'selectedFileId'
                )
            );
        }


    /*
    |--------------------------------------------------------------------------
    | VIEW CONFIDENTIAL FILE
    |--------------------------------------------------------------------------
    */

    public function viewConfidentialFile($id)
    {
        $file = EmployeeFile::findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | ONLY CONFIDENTIAL FILES
        |--------------------------------------------------------------------------
        */

        if (
            strtolower($file->classification)
            !== 'confidential'
        ) {
            abort(403);
        }

        /*
        |--------------------------------------------------------------------------
        | ONLY PENDING FILES
        |--------------------------------------------------------------------------
        */

        if (
            $file->approval_status !== 'Pending'
        ) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    'This confidential file has already been processed.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | CHECK FILE PATH
        |--------------------------------------------------------------------------
        */

        if (
            !$file->file_path
        ) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    'The confidential file could not be found.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | CHECK FILE EXISTS
        |--------------------------------------------------------------------------
        |
        | EmployeeFileController saves files using:
        |
        | Storage::put()
        |
        | Therefore we use:
        |
        | Storage::exists()
        |
        | NOT:
        |
        | Storage::disk('public')->exists()
        |
        */

        if (
            !Storage::exists(
                $file->file_path
            )
        ) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    'The confidential file could not be found.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | GET ENCRYPTED CONTENT
        |--------------------------------------------------------------------------
        */

        try {

            $encryptedContent =
                Storage::get(
                    $file->file_path
                );

        } catch (\Throwable $e) {

            logger()->error(
                'Confidential file could not be read: ' .
                $e->getMessage()
            );

            return redirect()
                ->back()
                ->with(
                    'error',
                    'The confidential file could not be read.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | DECRYPT FILE
        |--------------------------------------------------------------------------
        */

        try {

            $encryptionService =
                new EncryptionService();

            $decryptedContent =
                $encryptionService->decrypt(
                    $encryptedContent
                );

            if (
                $decryptedContent === false ||
                $decryptedContent === null
            ) {

                throw new \Exception(
                    'Unable to decrypt confidential file.'
                );
            }

        } catch (\Throwable $e) {

            logger()->error(
                'Confidential file decryption failed: ' .
                $e->getMessage()
            );

            return redirect()
                ->back()
                ->with(
                    'error',
                    'The confidential file could not be decrypted.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | AUDIT LOG
        |--------------------------------------------------------------------------
        */

        AuditLog::create([
            'user_id' =>
                Auth::id(),

            'action' =>
                'View Confidential File',

            'module' =>
                'AI Security Assistant',

            'description' =>
                'Viewed confidential file: ' .
                $file->file_name .
                ' | Employee: ' .
                ($file->user->name ?? 'Unknown'),

            'status' =>
                'Success',
        ]);

        /*
        |--------------------------------------------------------------------------
        | RETURN DECRYPTED FILE TO BROWSER
        |--------------------------------------------------------------------------
        |
        | "inline" allows supported file types such as PDF and images
        | to open inside the browser.
        |
        */

        return response(
            $decryptedContent
        )
            ->header(
                'Content-Type',
                $this->getDownloadMimeType(
                    $file->file_name
                )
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
    | DOWNLOAD CONFIDENTIAL FILE
    |--------------------------------------------------------------------------
    |
    | Allows Administrator to download a Confidential document
    | for security review.
    |
    | The encrypted file is retrieved using Storage::get(),
    | decrypted using EncryptionService, and then returned
    | as a download.
    |
    */

    public function downloadConfidentialFile($id)
    {
        $file = EmployeeFile::findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | ONLY CONFIDENTIAL FILES
        |--------------------------------------------------------------------------
        */

        if (
            strtolower($file->classification)
            !== 'confidential'
        ) {
            abort(403);
        }

        /*
        |--------------------------------------------------------------------------
        | ONLY PENDING FILES
        |--------------------------------------------------------------------------
        */

        if (
            $file->approval_status !== 'Pending'
        ) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    'This confidential file has already been processed.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | CHECK FILE PATH
        |--------------------------------------------------------------------------
        */

        if (
            !$file->file_path
        ) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    'The confidential file could not be found.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | CHECK FILE EXISTS
        |--------------------------------------------------------------------------
        */

        if (
            !Storage::exists(
                $file->file_path
            )
        ) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    'The confidential file could not be found.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | GET ENCRYPTED CONTENT
        |--------------------------------------------------------------------------
        */

        try {

            $encryptedContent =
                Storage::get(
                    $file->file_path
                );

        } catch (\Throwable $e) {

            logger()->error(
                'Confidential file could not be read for download: ' .
                $e->getMessage()
            );

            return redirect()
                ->back()
                ->with(
                    'error',
                    'The confidential file could not be read.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | DECRYPT FILE
        |--------------------------------------------------------------------------
        */

        try {

            $encryptionService =
                new EncryptionService();

            $decryptedContent =
                $encryptionService->decrypt(
                    $encryptedContent
                );

            if (
                $decryptedContent === false ||
                $decryptedContent === null
            ) {

                throw new \Exception(
                    'Unable to decrypt confidential file.'
                );
            }

        } catch (\Throwable $e) {

            logger()->error(
                'Confidential file decryption failed during download: ' .
                $e->getMessage()
            );

            return redirect()
                ->back()
                ->with(
                    'error',
                    'The confidential file could not be decrypted.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | AUDIT LOG
        |--------------------------------------------------------------------------
        */

        AuditLog::create([
            'user_id' =>
                Auth::id(),

            'action' =>
                'Download Confidential File',

            'module' =>
                'AI Security Assistant',

            'description' =>
                'Downloaded confidential file: ' .
                $file->file_name .
                ' | Employee: ' .
                ($file->user->name ?? 'Unknown'),

            'status' =>
                'Success',
        ]);

        /*
        |--------------------------------------------------------------------------
        | DOWNLOAD DECRYPTED FILE
        |--------------------------------------------------------------------------
        */

        return response(
            $decryptedContent
        )
            ->header(
                'Content-Type',
                $this->getDownloadMimeType(
                    $file->file_name
                )
            )
            ->header(
                'Content-Disposition',
                'attachment; filename="' .
                $file->file_name .
                '"'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | GET FILE MIME TYPE
    |--------------------------------------------------------------------------
    */

    private function getDownloadMimeType($fileName)
    {
        $extension =
            strtolower(
                pathinfo(
                    $fileName,
                    PATHINFO_EXTENSION
                )
            );

        $mimeTypes = [

            'pdf' =>
                'application/pdf',

            'doc' =>
                'application/msword',

            'docx' =>
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',

            'ppt' =>
                'application/vnd.ms-powerpoint',

            'pptx' =>
                'application/vnd.openxmlformats-officedocument.presentationml.presentation',

            'xls' =>
                'application/vnd.ms-excel',

            'xlsx' =>
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',

            'txt' =>
                'text/plain',

            'zip' =>
                'application/zip',

            'jpg' =>
                'image/jpeg',

            'jpeg' =>
                'image/jpeg',

            'png' =>
                'image/png',

            'gif' =>
                'image/gif',

            'csv' =>
                'text/csv',

        ];

        return $mimeTypes[$extension]
            ?? 'application/octet-stream';
    }
}