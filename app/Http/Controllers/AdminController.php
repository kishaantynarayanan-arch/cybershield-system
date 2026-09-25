<?php



namespace App\Http\Controllers;



use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Mail;

use Illuminate\Support\Facades\Storage;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

use Barryvdh\DomPDF\Facade\Pdf;

use PhpOffice\PhpWord\IOFactory as PhpWordIOFactory;

use PhpOffice\PhpSpreadsheet\IOFactory as SpreadsheetIOFactory;

use PhpOffice\PhpSpreadsheet\Writer\Html as SpreadsheetHtmlWriter;

use Throwable;



use App\Mail\SendOtpMail;

use App\Mail\EmployeeRegistrationApproved;

use App\Models\AdminSetting;

use App\Models\AuditLog;

use App\Models\EmployeeFile;

use App\Models\Notification;

use App\Models\User;
use App\Models\BehaviorPrediction;
use App\Models\SecurityAlert;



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
        $totalEmployees = User::where('role', 'employee')->count();

        $approvedEmployees = User::where('role', 'employee')
            ->where('status', 'Approved')
            ->count();

        $pendingEmployees = User::where('role', 'employee')
            ->where('status', 'Pending')
            ->count();

        $pendingCount = $pendingEmployees;

        $pendingConfidentialFiles = EmployeeFile::with('user')
            ->whereIn('classification', ['internal', 'confidential'])
            ->where('approval_status', 'Pending')
            ->latest()
            ->get();

        // Count actual unresolved/new security alerts.
        $threatAlerts = SecurityAlert::whereRaw(
                'LOWER(COALESCE(status, "")) IN (?, ?, ?)',
                ['new', 'open', 'active']
            )
            ->count();

        $totalSecurityFindings = SecurityAlert::count();

        /*
        |--------------------------------------------------------------------------
        | REAL VIRUS / MALWARE DETECTION COUNT
        |--------------------------------------------------------------------------
        |
        | EmployeeFileController creates a SecurityAlert with alert_type
        | "Malicious File Detected" whenever ClamAV blocks an infected upload.
        | This therefore counts real detected malicious-file events.
        |
        */

        $virusDetectedFiles = SecurityAlert::whereRaw(
                'LOWER(COALESCE(alert_type, "")) = ?',
                ['malicious file detected']
            )
            ->count();

        // Real alert severity distribution.
        $lowRisk = SecurityAlert::whereRaw(
            'LOWER(COALESCE(sensitivity_level, "")) = ?',
            ['low']
        )->count();

        $mediumRisk = SecurityAlert::whereRaw(
            'LOWER(COALESCE(sensitivity_level, "")) = ?',
            ['medium']
        )->count();

        $highRisk = SecurityAlert::whereRaw(
            'LOWER(COALESCE(sensitivity_level, "")) = ?',
            ['high']
        )->count();

        // Real file statistics.
        $totalFiles = EmployeeFile::count();

        $publicFiles = EmployeeFile::whereRaw(
            'LOWER(classification) = ?',
            ['public']
        )->count();

        $internalFiles = EmployeeFile::whereRaw(
            'LOWER(classification) = ?',
            ['internal']
        )->count();

        $confidentialFiles = EmployeeFile::whereRaw(
            'LOWER(classification) = ?',
            ['confidential']
        )->count();

        $approvedFiles = EmployeeFile::where('approval_status', 'Approved')->count();
        $pendingFiles = EmployeeFile::where('approval_status', 'Pending')->count();
        $rejectedFiles = EmployeeFile::where('approval_status', 'Rejected')->count();

        // Database health.
        $databaseConnected = false;

        try {
            DB::connection()->getPdo();
            $databaseConnected = true;
        } catch (Throwable $e) {
            logger()->error(
                'CyberShield dashboard database health check failed: ' .
                $e->getMessage()
            );
        }

        // Python AI health.
        $aiOnline = false;
        $behaviorAnalysisActive = false;
        $documentClassificationActive = false;
        $aiModelVersion = null;
        $documentModel = null;

        try {
            $aiHealthResponse = Http::timeout(3)->get(
                rtrim(
                    env('CYBERSHIELD_AI_URL', 'http://127.0.0.1:8001'),
                    '/'
                ) . '/health'
            );

            if ($aiHealthResponse->successful()) {
                $aiHealth = $aiHealthResponse->json();

                $aiOnline = true;

                $behaviorAnalysisActive = (bool) (
                    $aiHealth['behavior_model_loaded']
                    ?? $aiHealth['behaviour_model_loaded']
                    ?? false
                );

                $documentModel =
                    $aiHealth['document_model']
                    ?? $aiHealth['document_model_version']
                    ?? null;

                $documentClassificationActive = (bool) (
                    $aiHealth['document_model_loaded']
                    ?? !empty($documentModel)
                );

                $aiModelVersion =
                    $aiHealth['behavior_model_version']
                    ?? $aiHealth['behaviour_model_version']
                    ?? $aiHealth['model_version']
                    ?? null;
            }
        } catch (Throwable $e) {
            logger()->warning(
                'CyberShield dashboard AI health check failed: ' .
                $e->getMessage()
            );
        }

        // If predictions exist, behaviour analysis has definitely run before.
        $behaviorPredictionCount = BehaviorPrediction::count();

        if (!$behaviorAnalysisActive && $behaviorPredictionCount > 0) {
            $behaviorAnalysisActive = true;
        }

        // Mail configuration status. This does not send an email on page load.
        $mailMailer = (string) config('mail.default');
        $mailHost = (string) config('mail.mailers.' . $mailMailer . '.host');

        $mailConfigured =
            $mailMailer !== ''
            &&
            (
                $mailMailer !== 'smtp'
                ||
                $mailHost !== ''
            );

        // Check whether Laravel currently exposes API routes for the Flutter app.
        $flutterApiAvailable = collect(Route::getRoutes()->getRoutes())
            ->contains(
                fn ($route) =>
                    str_starts_with(
                        ltrim((string) $route->uri(), '/'),
                        'api/'
                    )
            );

        $laravelOnline = true;

        $systemOperational =
            $laravelOnline
            && $databaseConnected
            && $aiOnline;

        $systemStatusLabel =
            $systemOperational
                ? 'Operational'
                : 'Attention';

        return view(
            'admin.dashboard',
            compact(
                'pendingEmployees',
                'totalEmployees',
                'approvedEmployees',
                'pendingCount',
                'pendingConfidentialFiles',
                'threatAlerts',
                'totalSecurityFindings',
                'virusDetectedFiles',
                'lowRisk',
                'mediumRisk',
                'highRisk',
                'totalFiles',
                'publicFiles',
                'internalFiles',
                'confidentialFiles',
                'approvedFiles',
                'pendingFiles',
                'rejectedFiles',
                'laravelOnline',
                'databaseConnected',
                'aiOnline',
                'behaviorAnalysisActive',
                'documentClassificationActive',
                'behaviorPredictionCount',
                'mailConfigured',
                'mailMailer',
                'flutterApiAvailable',
                'systemOperational',
                'systemStatusLabel',
                'aiModelVersion',
                'documentModel'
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

    | APPROVE INTERNAL / CONFIDENTIAL FILE

    |--------------------------------------------------------------------------

    |

    | Internal and Confidential documents may reach this function.

    |

    */

    public function approveFile($id)

    {

        $file = EmployeeFile::with('user')

            ->findOrFail($id);



        $classification = strtolower(

            trim((string) $file->classification)

        );



        if (!in_array(

            $classification,

            ['internal', 'confidential'],

            true

        )) {

            abort(403);

        }



        if ($file->approval_status !== 'Pending') {

            return redirect()

                ->back()

                ->with(

                    'error',

                    'This file has already been processed.'

                );

        }



        if (

            empty($file->file_path) ||

            !Storage::exists($file->file_path)

        ) {

            return redirect()

                ->back()

                ->with(

                    'error',

                    'The original file could not be found. The file was not encrypted.'

                );

        }



        try {

            $originalPath = $file->file_path;



            $originalContent = Storage::get(

                $originalPath

            );



            $encryptionService = new EncryptionService();



            $encryptionResult =

                $encryptionService->encrypt(

                    $originalContent

                );



            $encryptedFileName =

                pathinfo(

                    $file->file_name,

                    PATHINFO_FILENAME

                )

                . '_'

                . uniqid()

                . '.csafe';



            $encryptedPath =

                'employee_files/' .

                $encryptedFileName;



            Storage::put(

                $encryptedPath,

                $encryptionResult['container']

            );



            $encodedKey =

                $encryptionService->encodeKey(

                    $encryptionResult['key']

                );



            $protectedKey =

                Crypt::encryptString(

                    $encodedKey

                );



            $file->file_path =

                $encryptedPath;



            $file->is_encrypted = true;



            $file->encryption_key =

                $protectedKey;



            $file->approval_status =

                'Approved';



            $file->save();



            // Delete the original only after the encrypted copy and DB record are saved.

            Storage::delete(

                $originalPath

            );



        } catch (Throwable $e) {

            if (

                isset($encryptedPath) &&

                Storage::exists($encryptedPath)

            ) {

                Storage::delete(

                    $encryptedPath

                );

            }



            AuditLog::create([

                'user_id' => Auth::id(),

                'action' => 'Approve File - Encryption Failed',

                'module' => 'File Protection',

                'description' =>

                    'Failed to encrypt file: ' .

                    $file->file_name .

                    ' | Classification: ' .

                    ucfirst($classification) .

                    ' | Error: ' .

                    $e->getMessage(),

                'status' => 'Failed',

            ]);



            return redirect()

                ->back()

                ->with(

                    'error',

                    'The file could not be encrypted. Approval was not completed.'

                );

        }



        // Resolve any pending admin notification attached to this exact file.

        Notification::where('user_id', Auth::id())

            ->where('file_id', $file->id)

            ->where('is_resolved', false)

            ->update([

                'is_resolved' => true,

                'resolved_at' => now(),

            ]);



        $notificationTitle =

            $classification === 'internal'

                ? 'Internal File Approved'

                : 'Confidential File Approved';



        $notificationMessage =

            'Your ' .

            ucfirst($classification) .

            ' file "' .

            $file->file_name .

            '" has been approved by the Administrator and is now protected with AES-256-GCM encryption.';



        Notification::create([

            'user_id' => $file->user_id,

            'file_id' => $file->id,

            'title' => $notificationTitle,

            'message' => $notificationMessage,

            'type' => 'success',

        ]);



        AuditLog::create([

            'user_id' => Auth::id(),

            'action' =>

                'Approve ' .

                ucfirst($classification) .

                ' File',

            'module' => 'File Protection',

            'description' =>

                'Approved ' .

                $classification .

                ' file: ' .

                $file->file_name .

                ' | Employee: ' .

                ($file->user->name ?? 'Unknown') .

                ' | Sensitivity Score: ' .

                number_format(

                    (float) $file->sensitivity_score,

                    2

                ) .

                ' | Sensitivity Level: ' .

                ($file->sensitivity_level ?? 'Unknown') .

                ' | Storage: AES-256-GCM .csafe',

            'status' => 'Success',

        ]);



        return redirect()

            ->back()

            ->with(

                'success',

                ucfirst($classification) .

                ' file approved and encrypted successfully.'

            );

    }





    /*

    |--------------------------------------------------------------------------

    | REJECT INTERNAL / CONFIDENTIAL FILE

    |--------------------------------------------------------------------------

    */

    public function rejectFile($id)

    {

        $file = EmployeeFile::with('user')

            ->findOrFail($id);



        $classification = strtolower(

            trim((string) $file->classification)

        );



        if (!in_array(

            $classification,

            ['internal', 'confidential'],

            true

        )) {

            abort(403);

        }



        if ($file->approval_status !== 'Pending') {

            return redirect()

                ->back()

                ->with(

                    'error',

                    'This file has already been processed.'

                );

        }



        $file->approval_status = 'Rejected';

        $file->is_encrypted = false;

        $file->encryption_key = null;

        $file->save();



        Notification::where('user_id', Auth::id())

            ->where('file_id', $file->id)

            ->where('is_resolved', false)

            ->update([

                'is_resolved' => true,

                'resolved_at' => now(),

            ]);



        $notificationTitle =

            $classification === 'internal'

                ? 'Internal File Rejected'

                : 'Confidential File Rejected';



        $notificationMessage =

            'Your ' .

            ucfirst($classification) .

            ' file "' .

            $file->file_name .

            '" has been rejected by the Administrator.';



        Notification::create([

            'user_id' => $file->user_id,

            'file_id' => $file->id,

            'title' => $notificationTitle,

            'message' => $notificationMessage,

            'type' => 'warning',

        ]);



        AuditLog::create([

            'user_id' => Auth::id(),

            'action' =>

                'Reject ' .

                ucfirst($classification) .

                ' File',

            'module' => 'File Protection',

            'description' =>

                'Rejected ' .

                $classification .

                ' file: ' .

                $file->file_name .

                ' | Employee: ' .

                ($file->user->name ?? 'Unknown') .

                ' | Sensitivity Score: ' .

                number_format(

                    (float) $file->sensitivity_score,

                    2

                ) .

                ' | Sensitivity Level: ' .

                ($file->sensitivity_level ?? 'Unknown') .

                ' | Storage remains unencrypted',

            'status' => 'Success',

        ]);



        return redirect()

            ->back()

            ->with(

                'success',

                ucfirst($classification) .

                ' file rejected successfully.'

            );

    }



    /*

|--------------------------------------------------------------------------

| PROCESSED INTERNAL / CONFIDENTIAL FILES

|--------------------------------------------------------------------------

*/

public function processedFiles(Request $request)

{

    $statusFilter = strtolower(

        (string) $request->query('status', 'all')

    );



    $search = trim(

        (string) $request->query('search', '')

    );



    $query = EmployeeFile::with('user')

        ->whereIn(

            'classification',

            [

                'internal',

                'confidential',

            ]

        )

        ->whereIn(

            'approval_status',

            [

                'Approved',

                'Rejected',

            ]

        );



    if ($statusFilter === 'approved') {



        $query->where(

            'approval_status',

            'Approved'

        );



    } elseif ($statusFilter === 'rejected') {



        $query->where(

            'approval_status',

            'Rejected'

        );

    }



    if ($search !== '') {



        $query->where(

            function ($q) use ($search) {



                $q->where(

                    'file_name',

                    'like',

                    '%' . $search . '%'

                )

                ->orWhereHas(

                    'user',

                    function ($userQuery) use ($search) {



                        $userQuery

                            ->where(

                                'name',

                                'like',

                                '%' . $search . '%'

                            )

                            ->orWhere(

                                'email',

                                'like',

                                '%' . $search . '%'

                            );

                    }

                );

            }

        );

    }



    $files = $query

        ->latest('updated_at')

        ->get();



    $approvedCount = EmployeeFile::whereIn(

            'classification',

            [

                'internal',

                'confidential',

            ]

        )

        ->where(

            'approval_status',

            'Approved'

        )

        ->count();



    $rejectedCount = EmployeeFile::whereIn(

            'classification',

            [

                'internal',

                'confidential',

            ]

        )

        ->where(

            'approval_status',

            'Rejected'

        )

        ->count();



    return view(

        'admin.processed-files',

        compact(

            'files',

            'approvedCount',

            'rejectedCount',

            'statusFilter',

            'search'

        )

    );

}





/*

|--------------------------------------------------------------------------

| REVOKE FILE APPROVAL

|--------------------------------------------------------------------------

*/

public function revokeFileApproval($id)

{

    $file = EmployeeFile::with('user')

        ->findOrFail($id);



    $classification = strtolower(

        trim((string) $file->classification)

    );



    if (!in_array(

        $classification,

        [

            'internal',

            'confidential',

        ],

        true

    )) {

        abort(403);

    }



    if ($file->approval_status !== 'Approved') {



        return redirect()

            ->route('admin.processed.files')

            ->with(

                'error',

                'Only an approved file can have its approval revoked.'

            );

    }



    /*

     * Keep the file encrypted.

     * We only revoke the Administrator approval.

     */

    $file->approval_status = 'Rejected';



    $file->save();



    Notification::create([

        'user_id' => $file->user_id,

        'file_id' => $file->id,



        'title' =>

            ucfirst($classification) .

            ' File Approval Revoked',



        'message' =>

            'Administrator approval for your ' .

            $classification .

            ' file "' .

            $file->file_name .

            '" has been revoked. The file remains securely protected.',



        'type' => 'warning',

    ]);



    AuditLog::create([

        'user_id' => Auth::id(),



        'action' =>

            'Revoke ' .

            ucfirst($classification) .

            ' File Approval',



        'module' => 'File Protection',



        'description' =>

            'Revoked approval for ' .

            $classification .

            ' file: ' .

            $file->file_name .

            ' | Employee: ' .

            ($file->user->name ?? 'Unknown') .

            ' | File remains encrypted: ' .

            ($file->is_encrypted ? 'Yes' : 'No'),



        'status' => 'Success',

    ]);



    return redirect()

        ->route('admin.processed.files')

        ->with(

            'success',

            ucfirst($classification) .

            ' file approval revoked successfully.'

        );

}





/*

|--------------------------------------------------------------------------

| RETURN REJECTED FILE TO PENDING REVIEW

|--------------------------------------------------------------------------

*/

public function returnFileToPending($id)

{

    $file = EmployeeFile::with('user')

        ->findOrFail($id);



    $classification = strtolower(

        trim((string) $file->classification)

    );



    if (!in_array(

        $classification,

        [

            'internal',

            'confidential',

        ],

        true

    )) {

        abort(403);

    }



    if ($file->approval_status !== 'Rejected') {



        return redirect()

            ->route('admin.processed.files')

            ->with(

                'error',

                'Only a rejected file can be returned to Pending Review.'

            );

    }



    /*

     * A revoked approved file is already encrypted.

     * Do not send it back through the normal approval/encryption process.

     */

    if ($file->is_encrypted) {



        return redirect()

            ->route('admin.processed.files')

            ->with(

                'error',

                'This file was previously approved and its approval was revoked. It remains encrypted and cannot be returned to Pending Review using this action.'

            );

    }



    $file->approval_status = 'Pending';



    $file->save();



    Notification::create([

        'user_id' => $file->user_id,

        'file_id' => $file->id,



        'title' =>

            ucfirst($classification) .

            ' File Returned to Review',



        'message' =>

            'Your ' .

            $classification .

            ' file "' .

            $file->file_name .

            '" has been returned to Administrator review.',



        'type' => 'info',

    ]);



    AuditLog::create([

        'user_id' => Auth::id(),



        'action' =>

            'Return ' .

            ucfirst($classification) .

            ' File to Pending',



        'module' => 'File Protection',



        'description' =>

            'Returned rejected ' .

            $classification .

            ' file to Pending Review: ' .

            $file->file_name .

            ' | Employee: ' .

            ($file->user->name ?? 'Unknown'),



        'status' => 'Success',

    ]);



    return redirect()

        ->route('admin.confidential.files')

        ->with(

            'success',

            ucfirst($classification) .

            ' file returned to Pending Review successfully.'

        );

}



    /*

    |--------------------------------------------------------------------------

    | INTERNAL + CONFIDENTIAL FILES

    |--------------------------------------------------------------------------

    |

    | Admin sees Internal and Confidential documents that still require review.

    |

    */

    public function confidentialFiles(Request $request)

    {

        $files = EmployeeFile::with('user')

            ->whereIn(

                'classification',

                [

                    'internal',

                    'confidential',

                ]

            )

            ->where(

                'approval_status',

                'Pending'

            )

            ->latest()

            ->get();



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

    | VIEW INTERNAL / CONFIDENTIAL FILE

    |--------------------------------------------------------------------------

    */

    public function viewConfidentialFile($id)

    {

        $file = EmployeeFile::with('user')

            ->findOrFail($id);



        $classification = strtolower(

            trim((string) $file->classification)

        );



        if (!in_array(

            $classification,

            ['internal', 'confidential'],

            true

        )) {

            abort(403);

        }



        if ($file->approval_status !== 'Pending') {

            return redirect()

                ->back()

                ->with(

                    'error',

                    'This file has already been processed.'

                );

        }



        if (

            empty($file->file_path) ||

            !Storage::exists($file->file_path)

        ) {

            return redirect()

                ->back()

                ->with(

                    'error',

                    'The file could not be found.'

                );

        }



        try {

            $storedContent = Storage::get(

                $file->file_path

            );



            if ($file->is_encrypted) {

                if (empty($file->encryption_key)) {

                    throw new \RuntimeException(

                        'The protected encryption key is missing.'

                    );

                }



                $encryptionService = new EncryptionService();



                $encodedKey = Crypt::decryptString(

                    $file->encryption_key

                );



                $binaryKey = $encryptionService->decodeKey(

                    $encodedKey

                );



                $content = $encryptionService->decrypt(

                    $storedContent,

                    $binaryKey

                );

            } else {

                // Pending Internal / Confidential files are unencrypted until approval.

                $content = $storedContent;

            }

        } catch (Throwable $e) {

            logger()->error(

                'Admin file view failed: ' .

                $e->getMessage()

            );



            return redirect()

                ->back()

                ->with(

                    'error',

                    'The file could not be opened.'

                );

        }



        AuditLog::create([

            'user_id' => Auth::id(),

            'action' =>

                'View ' .

                ucfirst($classification) .

                ' File',

            'module' => 'AI Security Assistant',

            'description' =>

                'Viewed ' .

                $classification .

                ' file: ' .

                $file->file_name .

                ' | Employee: ' .

                ($file->user->name ?? 'Unknown'),

            'status' => 'Success',

        ]);



        $extension = strtolower(

            $file->file_type

            ?: pathinfo($file->file_name, PATHINFO_EXTENSION)

        );



        $pdfFileName =

            pathinfo($file->file_name, PATHINFO_FILENAME) .

            '.pdf';



        /*

        |--------------------------------------------------------------------------

        | ADMIN REVIEW - VIEW ONLY PDF PREVIEW

        |--------------------------------------------------------------------------

        |

        | Do not force the original DOCX/XLSX/etc. to download.

        | Convert common formats to PDF and stream them inline in the browser.

        |

        */



        if ($extension === 'pdf') {

            return response($content)

                ->header('Content-Type', 'application/pdf')

                ->header(

                    'Content-Disposition',

                    'inline; filename="' . $pdfFileName . '"'

                );

        }



        try {

            if ($extension === 'docx') {

                $tempBase = tempnam(

                    sys_get_temp_dir(),

                    'cybershield_admin_docx_'

                );

                $tempDocx = $tempBase . '.docx';

                @unlink($tempBase);

                file_put_contents($tempDocx, $content);



                $phpWord = PhpWordIOFactory::load($tempDocx);

                $tempHtml = tempnam(

                    sys_get_temp_dir(),

                    'cybershield_admin_html_'

                );



                $writer = PhpWordIOFactory::createWriter(

                    $phpWord,

                    'HTML'

                );

                $writer->save($tempHtml);



                $html = file_get_contents($tempHtml) ?: '';



                @unlink($tempDocx);

                @unlink($tempHtml);



                return Pdf::loadHTML($html)

                    ->setPaper('a4')

                    ->stream($pdfFileName);

            }



            if (in_array($extension, ['xlsx', 'xls'], true)) {

                $tempBase = tempnam(

                    sys_get_temp_dir(),

                    'cybershield_admin_sheet_'

                );

                $tempSheet = $tempBase . '.' . $extension;

                @unlink($tempBase);

                file_put_contents($tempSheet, $content);



                $spreadsheet = SpreadsheetIOFactory::load($tempSheet);

                $tempHtml = tempnam(

                    sys_get_temp_dir(),

                    'cybershield_admin_sheet_html_'

                );



                $writer = new SpreadsheetHtmlWriter($spreadsheet);

                $writer->save($tempHtml);



                $html = file_get_contents($tempHtml) ?: '';



                @unlink($tempSheet);

                @unlink($tempHtml);



                return Pdf::loadHTML($html)

                    ->setPaper('a4', 'landscape')

                    ->stream($pdfFileName);

            }



            if ($extension === 'txt') {

                $html =

                    '<!doctype html><html><head><meta charset="UTF-8">' .

                    '<style>body{font-family:DejaVu Sans,sans-serif;font-size:12px;line-height:1.5;}' .

                    'pre{white-space:pre-wrap;word-wrap:break-word;}</style>' .

                    '</head><body><pre>' .

                    e($content) .

                    '</pre></body></html>';



                return Pdf::loadHTML($html)

                    ->setPaper('a4')

                    ->stream($pdfFileName);

            }



            if (in_array(

                $extension,

                ['jpg', 'jpeg', 'png', 'gif', 'webp'],

                true

            )) {

                $mimeTypes = [

                    'jpg' => 'image/jpeg',

                    'jpeg' => 'image/jpeg',

                    'png' => 'image/png',

                    'gif' => 'image/gif',

                    'webp' => 'image/webp',

                ];



                $mime = $mimeTypes[$extension] ?? 'image/jpeg';

                $base64 = base64_encode($content);



                $html =

                    '<!doctype html><html><head><meta charset="UTF-8">' .

                    '<style>body{margin:0;text-align:center;}' .

                    'img{max-width:100%;height:auto;}</style>' .

                    '</head><body><img src="data:' .

                    e($mime) .

                    ';base64,' .

                    $base64 .

                    '"></body></html>';



                return Pdf::loadHTML($html)

                    ->setPaper('a4')

                    ->stream($pdfFileName);

            }

        } catch (Throwable $e) {

            logger()->warning(

                'CyberShield admin review PDF conversion failed.',

                [

                    'file_id' => $file->id,

                    'file_name' => $file->file_name,

                    'extension' => $extension,

                    'error' => $e->getMessage(),

                ]

            );



            return redirect()

                ->back()

                ->with(

                    'error',

                    'This file could not be previewed in the browser.'

                );

        }



        // Unsupported formats are not downloaded automatically.

        return redirect()

            ->back()

            ->with(

                'error',

                'Preview is not available for this file type.'

            );

    }





    /*

    |--------------------------------------------------------------------------

    | DOWNLOAD INTERNAL / CONFIDENTIAL FILE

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

        $file = EmployeeFile::with('user')

            ->findOrFail($id);



        $classification = strtolower(

            trim((string) $file->classification)

        );



        if (!in_array(

            $classification,

            ['internal', 'confidential'],

            true

        )) {

            abort(403);

        }



        if ($file->approval_status !== 'Pending') {

            return redirect()

                ->back()

                ->with(

                    'error',

                    'This file has already been processed.'

                );

        }



        if (

            empty($file->file_path) ||

            !Storage::exists($file->file_path)

        ) {

            return redirect()

                ->back()

                ->with(

                    'error',

                    'The file could not be found.'

                );

        }



        try {

            $storedContent = Storage::get(

                $file->file_path

            );



            if ($file->is_encrypted) {

                if (empty($file->encryption_key)) {

                    throw new \RuntimeException(

                        'The protected encryption key is missing.'

                    );

                }



                $encryptionService = new EncryptionService();



                $encodedKey = Crypt::decryptString(

                    $file->encryption_key

                );



                $binaryKey = $encryptionService->decodeKey(

                    $encodedKey

                );



                $content = $encryptionService->decrypt(

                    $storedContent,

                    $binaryKey

                );

            } else {

                $content = $storedContent;

            }

        } catch (Throwable $e) {

            logger()->error(

                'Admin file download failed: ' .

                $e->getMessage()

            );



            return redirect()

                ->back()

                ->with(

                    'error',

                    'The file could not be downloaded.'

                );

        }



        AuditLog::create([

            'user_id' => Auth::id(),

            'action' =>

                'Download ' .

                ucfirst($classification) .

                ' File',

            'module' => 'AI Security Assistant',

            'description' =>

                'Downloaded ' .

                $classification .

                ' file: ' .

                $file->file_name .

                ' | Employee: ' .

                ($file->user->name ?? 'Unknown'),

            'status' => 'Success',

        ]);



        return response(

            $content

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