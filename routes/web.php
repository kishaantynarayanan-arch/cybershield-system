<?php















use Illuminate\Support\Facades\Route;







use Illuminate\Http\Request;







use Illuminate\Support\Facades\Auth;















use App\Http\Controllers\ProfileController;







use App\Http\Controllers\AdminController;







use App\Http\Controllers\EmployeeController;







use App\Http\Controllers\OTPController;







use App\Http\Controllers\EmployeeFileController;







use App\Http\Controllers\FileShareController;

use App\Http\Controllers\ExternalFileShareController;







use App\Http\Controllers\SecurityAlertController;







use App\Http\Controllers\NotificationController;







use App\Http\Controllers\AdminEmployeeController;







use App\Http\Controllers\AdminFileController;







use App\Http\Controllers\QrLoginController;















use App\Http\Controllers\AISecurityAssistantController;







use App\Http\Controllers\AIController;























/*







|--------------------------------------------------------------------------







| Welcome Page







|--------------------------------------------------------------------------







*/















Route::get('/', function () {







    return view('welcome');







})->name('welcome');























/*







|--------------------------------------------------------------------------







| Notifications







|--------------------------------------------------------------------------







*/















Route::post(







    '/notifications/{id}/read',







    [NotificationController::class, 'markAsRead']







)->middleware('auth')







  ->name('notifications.read');















Route::get(







    '/notifications',







    [NotificationController::class, 'index']







)->middleware('auth')







  ->name('notifications.index');







/*







|--------------------------------------------------------------------------







| Language







|--------------------------------------------------------------------------







*/















Route::post('/language/update', function (Request $request) {















    $request->validate([







        'language' => 'required|in:en,ms',







    ]);















    $user = Auth::user();















    $user->language = $request->language;







    $user->save();















    session(['locale' => $request->language]);















    app()->setLocale($request->language);















    return back();















})->middleware('auth')->name('language.update');























/*







|--------------------------------------------------------------------------







| Admin Routes







|--------------------------------------------------------------------------







*/















Route::middleware(['auth', 'role:admin'])->group(function () {















    /*







    |--------------------------------------------------------------------------







    | Admin Dashboard







    |--------------------------------------------------------------------------







    */















    Route::get(







        '/admin/dashboard',







        [AdminController::class, 'dashboard']







    )->name('admin.dashboard');























    /*







    |--------------------------------------------------------------------------







    | Employee Approval / Rejection







    |--------------------------------------------------------------------------







    */















    Route::post(







        '/admin/approve/{id}',







        [AdminController::class, 'approve']







    )->name('admin.approve');















    Route::post(







        '/admin/reject/{id}',







        [AdminController::class, 'reject']







    )->name('admin.reject');























    /*







    |--------------------------------------------------------------------------







    | Admin Profile







    |--------------------------------------------------------------------------







    */















    Route::get(







        '/admin/profile',







        [AdminController::class, 'profile']







    )->name('admin.profile');















    Route::post(







        '/admin/profile/photo',







        [AdminController::class, 'updateProfilePhoto']







    )->name('admin.profile.photo');















    Route::post(







        '/admin/profile/photo/remove',







        [AdminController::class, 'removeProfilePhoto']







    )->name('admin.profile.photo.remove');























    /*







    |--------------------------------------------------------------------------







    | Admin Settings







    |--------------------------------------------------------------------------







    */















    Route::get(







        '/admin/settings',







        [AdminController::class, 'settings']







    )->name('admin.settings');















    Route::post(







        '/admin/settings',







        [AdminController::class, 'updateSettings']







    )->name('admin.settings.update');























    /*







    |--------------------------------------------------------------------------







    | Audit Logs







    |--------------------------------------------------------------------------







    */















    Route::get(







        '/admin/audit-logs',







        [AdminController::class, 'auditLogs']







    )->name('admin.audit.logs');























    /*







    |--------------------------------------------------------------------------







    | Employee Account Management







    |--------------------------------------------------------------------------







    */















    Route::post(







        '/admin/employees/{id}/manual-release',







        [AdminController::class, 'releaseEmployeeAccount']







    )->name('admin.employee.manual.release');















    Route::post(







        '/admin/employees/{id}/manual-block',







        [AdminController::class, 'blockEmployeeAccount']







    )->name('admin.employee.manual.block');























    /*







    |--------------------------------------------------------------------------







    | Employee Management







    |--------------------------------------------------------------------------







    */















    Route::get(







        '/admin/employees',







        [EmployeeController::class, 'index']







    )->name('admin.employees');























    /*







    |--------------------------------------------------------------------------







    | IMPORT EMPLOYEES FROM EXCEL







    |--------------------------------------------------------------------------







    |







    | IMPORTANT:







    | The import function is inside AdminEmployeeController,







    | NOT AdminController.







    |







    */















    Route::post(







        '/admin/employees/import',







        [AdminEmployeeController::class, 'import']







    )->name('admin.employees.import');























    Route::get(







        '/admin/employees/{id}',







        [EmployeeController::class, 'show']







    )->name('admin.employee.show');















    Route::post(







        '/admin/employees/delete-selected',







        [EmployeeController::class, 'deleteSelected']







    )->name('admin.employee.delete.selected');























    /*







    |--------------------------------------------------------------------------







    | Employee History







    |--------------------------------------------------------------------------







    */















    Route::get(







        '/admin/history',







        [EmployeeController::class, 'history']







    )->name('admin.history');















    Route::post(







        '/admin/history/employee/{id}/restore',







        [EmployeeController::class, 'restoreEmployee']







    )->name('admin.history.employee.restore');















    Route::delete(







        '/admin/history/employee/{id}/force-delete',







        [EmployeeController::class, 'forceDeleteEmployee']







    )->name('admin.history.employee.force-delete');















    Route::post(







        '/admin/history/file/{id}/restore',







        [EmployeeController::class, 'restoreFile']







    )->name('admin.history.file.restore');















    Route::delete(







        '/admin/history/file/{id}/force-delete',







        [EmployeeController::class, 'forceDeleteFile']







    )->name('admin.history.file.force-delete');























    /*







    |--------------------------------------------------------------------------







    | Admin Files







    |--------------------------------------------------------------------------







    */















    Route::get(







        '/admin/admin-files',







        [AdminFileController::class, 'index']







    )->name('admin.files');















    Route::post(







        '/admin/admin-files/upload',







        [AdminFileController::class, 'store']







    )->name('admin.files.upload');















    Route::get(







        '/admin/admin-files/{id}/view',







        [AdminFileController::class, 'view']







    )->name('admin.files.view');















    Route::get(







        '/admin/admin-files/{id}/download',







        [AdminFileController::class, 'download']







    )->name('admin.files.download');















    Route::delete(







        '/admin/admin-files/{id}',







        [AdminFileController::class, 'destroy']







    )->name('admin.files.delete');















    Route::post(







        '/admin/files/{id}/restore',







        [AdminFileController::class, 'restore']







    )->name('admin.files.restore');















    Route::delete(







        '/admin/files/{id}/force-delete',







        [AdminFileController::class, 'forceDelete']







    )->name('admin.files.forceDelete');























    /*







    |--------------------------------------------------------------------------







    | Confidential File Review







    |--------------------------------------------------------------------------







    |







    | Only Confidential files with Pending status are shown to Admin.







    |







    */















    Route::get(







        '/admin/confidential-files',







        [AdminController::class, 'confidentialFiles']







    )->name('admin.confidential.files');















    Route::get(







        '/admin/confidential-files/{id}/view',







        [AdminController::class, 'viewConfidentialFile']







    )->name('admin.file.review.view');















    Route::post(







        '/admin/files/{id}/approve',







        [AdminController::class, 'approveFile']







    )->name('admin.file.approve');















    Route::post(







        '/admin/files/{id}/reject',







        [AdminController::class, 'rejectFile']







    )->name('admin.file.reject');

    /*
    |--------------------------------------------------------------------------
    | Processed Internal / Confidential Files
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/admin/processed-files',
        [AdminController::class, 'processedFiles']
    )->name('admin.processed.files');

    Route::post(
        '/admin/files/{id}/revoke-approval',
        [AdminController::class, 'revokeFileApproval']
    )->name('admin.file.revoke-approval');

    Route::post(
        '/admin/files/{id}/return-pending',
        [AdminController::class, 'returnFileToPending']
    )->name('admin.file.return-pending');
























    /*







    |--------------------------------------------------------------------------







    | Admin Reports







    |--------------------------------------------------------------------------







    |







    | Currently uses confidentialFiles() because AdminController







    | does not contain a separate reports() method.







    |







    */















    Route::get(







        '/admin/reports',







        [AdminController::class, 'confidentialFiles']







    )->name('admin.reports');























    /*







    |--------------------------------------------------------------------------







    | AI Security Alerts







    |--------------------------------------------------------------------------







    */















    Route::get(







        '/admin/security-alerts',







        [SecurityAlertController::class, 'index']







    )->name('admin.security.alerts');















/*

    |--------------------------------------------------------------------------

    | AI Security Assistant

    |--------------------------------------------------------------------------

    */



    Route::get(

        '/admin/ai-security-assistant',

        [AISecurityAssistantController::class, 'index']

    )->name('admin.ai.assistant');





    /*

    |--------------------------------------------------------------------------

    | AI Live Security Graph

    |--------------------------------------------------------------------------

    */



    Route::get(

        '/admin/ai-security-assistant/live-data',

        [AISecurityAssistantController::class, 'liveGraphData']

    )->name('admin.ai.live.data');





    /*

    |--------------------------------------------------------------------------

    | Access Control Report

    |--------------------------------------------------------------------------

    */



    Route::get(

        '/admin/ai-reports/access-control',

        [AISecurityAssistantController::class, 'accessControlReport']

    )->name('admin.ai.access.report');



    Route::post(

        '/admin/ai-reports/access-control/download',

        [AISecurityAssistantController::class, 'downloadAccessControlReport']

    )->name('admin.ai.access.download');





    /*

    |--------------------------------------------------------------------------

    | Employee Security Report

    |--------------------------------------------------------------------------

    */



    Route::get(

        '/admin/ai-reports/employee',

        [AISecurityAssistantController::class, 'employeeReport']

    )->name('admin.ai.employee.report');



    Route::post(

        '/admin/ai-reports/employee/analyse',

        [AISecurityAssistantController::class, 'employeeAnalysis']

    )->name('admin.ai.employee.analyse');



    Route::post(

        '/admin/ai-reports/employee/download',

        [AISecurityAssistantController::class, 'downloadEmployeeSecurityReport']

    )->name('admin.ai.employee.download');





    /*

    |--------------------------------------------------------------------------

    | User Behaviour Report

    |--------------------------------------------------------------------------

    */



    Route::get(

        '/admin/ai-reports/threat',

        [AISecurityAssistantController::class, 'threatReport']

    )->name('admin.ai.threat.report');



    Route::post(

        '/admin/ai-reports/threat/download',

        [AISecurityAssistantController::class, 'downloadThreatReport']

    )->name('admin.ai.threat.download');





    /*

    |--------------------------------------------------------------------------

    | File Security Report

    |--------------------------------------------------------------------------

    */



    Route::get(

        '/admin/ai-reports/file',

        [AISecurityAssistantController::class, 'fileSecurityReport']

    )->name('admin.ai.file.report');



    Route::post(

        '/admin/ai-reports/file/download',

        [AISecurityAssistantController::class, 'downloadFileSecurityReport']

    )->name('admin.ai.file.download');





    /*

    |--------------------------------------------------------------------------

    | Security Alert Viewed

    |--------------------------------------------------------------------------

    */



    Route::post(

        '/admin/ai-security-alerts/{id}/viewed',

        [AISecurityAssistantController::class, 'markAlertAsViewed']

    )->name('admin.ai.alert.viewed');



    Route::post(

        '/admin/ai-security-alerts/{id}/resolve',

        [AISecurityAssistantController::class, 'resolveAlert']

    )->name('admin.ai.alert.resolve');















});















        Route::get(







        '/ai-health',







        [AIController::class, 'health']







    )->middleware('auth')->name('ai.health');























/*







|--------------------------------------------------------------------------







| User Profile







|--------------------------------------------------------------------------







*/















Route::middleware('auth')->group(function () {















    Route::get(







        '/profile',







        [ProfileController::class, 'edit']







    )->name('profile.edit');















    Route::patch(







        '/profile',







        [ProfileController::class, 'update']







    )->name('profile.update');















    Route::delete(







        '/profile',







        [ProfileController::class, 'destroy']







    )->name('profile.destroy');























    /*







    |--------------------------------------------------------------------------







    | Waiting for Admin Approval







    |--------------------------------------------------------------------------







    */















    Route::get(







        '/waiting-approval',







        function () {







            return view('auth.waiting-approval');







        }







    )->name('waiting.approval');























    /*







    |--------------------------------------------------------------------------







    | Blocked Account







    |--------------------------------------------------------------------------







    */















    Route::get(







        '/account-blocked',







        function () {







            return view('auth.account-blocked');







        }







    )->name('account.blocked');















});























/*







|--------------------------------------------------------------------------







| QR Login Verification







|--------------------------------------------------------------------------







|







| Employee first-time login flow:







| Email + Password -> QR approval -> OTP verification -> Employee dashboard







|







*/















Route::get(







    '/qr-login',







    [QrLoginController::class, 'show']







)->name('qr.login');















Route::get(







    '/qr-login/status/{token}',







    [QrLoginController::class, 'status']







)->name('qr.login.status');















Route::get(







    '/qr-approve/{token}',







    [QrLoginController::class, 'approvePage']







)->name('qr.approve.page');















Route::post(







    '/qr-approve/{token}',







    [QrLoginController::class, 'approve']







)->name('qr.approve');























/*







|--------------------------------------------------------------------------







| OTP Verification







|--------------------------------------------------------------------------







*/















Route::get(







    '/otp',







    [OTPController::class, 'show']







)->name('otp.page');















Route::post(







    '/otp',







    [OTPController::class, 'verify']







)->name('otp.verify');















/*







|--------------------------------------------------------------------------







| Employee Routes







|--------------------------------------------------------------------------







*/
















/*
|--------------------------------------------------------------------------
| Public External .csafe Unlock
|--------------------------------------------------------------------------
|
| Outsiders do not need a normal employee account, but they must possess
| both the encrypted .csafe package and a valid External Share Key.
|--------------------------------------------------------------------------
*/

Route::get(
    '/external-share',
    [ExternalFileShareController::class, 'form']
)->name('external.share.form');


Route::post(
    '/external-share/unlock',
    [ExternalFileShareController::class, 'unlock']
)->name('external.share.unlock');


Route::get(
    '/external-share/viewer/{id}',
    [ExternalFileShareController::class, 'viewer']
)->name('external.share.viewer');


Route::get(
    '/external-share/stream/{id}',
    [ExternalFileShareController::class, 'stream']
)->name('external.share.stream');


Route::middleware(['auth', 'role:employee'])->group(function () {















    /*







    |--------------------------------------------------------------------------







    | Employee Dashboard







    |--------------------------------------------------------------------------







    */















    Route::get(







        '/employee/dashboard',







        [EmployeeController::class, 'dashboard']







    )->name('employee.dashboard');























    /*







    |--------------------------------------------------------------------------







    | Employee Files







    |--------------------------------------------------------------------------







    */















    Route::get(







        '/employee/files',







        [EmployeeFileController::class, 'index']







    )->name('employee.files');















    Route::post(







        '/employee/files/upload',







        [EmployeeFileController::class, 'store']







    )->name('employee.files.upload');















    Route::get(







        '/employee/files/download/{id}',







        [EmployeeFileController::class, 'download']







    )->name('employee.files.download');















    Route::delete(







        '/employee/files/delete/{id}',







        [EmployeeFileController::class, 'destroy']







    )->name('employee.files.delete');























    /*







    |--------------------------------------------------------------------------







    | Employee File History







    |--------------------------------------------------------------------------







    */















    Route::get(







        '/employee/file-history',







        [EmployeeFileController::class, 'fileHistory']







    )->name('employee.file.history');















    Route::post(







        '/employee/file-history/{id}/restore',







        [EmployeeFileController::class, 'restore']







    )->name('employee.file.restore');















    Route::delete(







        '/employee/file-history/{id}/force-delete',







        [EmployeeFileController::class, 'forceDelete']







    )->name('employee.file.forceDelete');























    /*







    |--------------------------------------------------------------------------







    | Employee Profile







    |--------------------------------------------------------------------------







    */















    Route::get(







        '/employee/profile',







        [EmployeeController::class, 'profile']







    )->name('employee.profile');















    Route::get(







        '/employee/profile/edit',







        [EmployeeController::class, 'editProfile']







    )->name('employee.profile.edit');















    Route::put(







        '/employee/profile/update',







        [EmployeeController::class, 'updateProfile']







    )->name('employee.profile.update');















    Route::post(







        '/employee/profile/photo',







        [EmployeeController::class, 'updateProfilePhoto']







    )->name('employee.profile.photo');















    Route::post(







        '/employee/profile/photo/remove',







        [EmployeeController::class, 'removeProfilePhoto']







    )->name('employee.profile.photo.remove');























    /*







    |--------------------------------------------------------------------------







    | Employee Settings







    |--------------------------------------------------------------------------







    */















    Route::get(







        '/employee/settings',







        [EmployeeController::class, 'settings']







    )->name('employee.settings');























    /*







    |--------------------------------------------------------------------------







    | Employee Password







    |--------------------------------------------------------------------------







    */















    Route::get(







        '/employee/change-password',







        [EmployeeController::class, 'changePassword']







    )->name('employee.password.change');















    Route::put(







        '/employee/change-password',







        [EmployeeController::class, 'updatePassword']







    )->name('employee.password.update');























    /*







    |--------------------------------------------------------------------------







    | File Sharing







    |--------------------------------------------------------------------------







    */















    // Open share page







    Route::get(







        '/employee/files/{id}/share',







        [FileShareController::class, 'create']







    )->name('employee.files.share');















    // Save direct sharing permission







    Route::post(







        '/employee/files/share',







        [FileShareController::class, 'store']







    )->name('employee.files.share.store');















    // My Requests - access requests created by the logged-in employee







    Route::get(







        '/employee/my-requests',







        [FileShareController::class, 'sharedWithMe']







    )->name('employee.shared');















    // Shared Files - files directly shared to the logged-in employee







    Route::get(







        '/employee/shared-files',







        [FileShareController::class, 'sharedFiles']







    )->name('employee.shared.files');















    // Click File Shared notification -> Shared Files







    Route::post(







        '/employee/shared-files/notification/{id}',







        [FileShareController::class, 'openSharedNotification']







    )->name('employee.shared.notification');















    // View shared file







    Route::get(







        '/employee/shared-files/view/{id}',







        [FileShareController::class, 'viewShared']







    )->name('employee.shared.view');















    // Download shared file







    Route::get(







        '/employee/shared-files/download/{id}',







        [FileShareController::class, 'downloadShared']







    )->name('employee.shared.download');















    // Verify One-Time Decryption Key







    Route::post(







        '/employee/shared-files/unlock/{id}',







        [FileShareController::class, 'unlockShared']







    )->name('employee.shared.unlock');



    // Generate and email a new one-time access key
    Route::post(
        '/employee/shared-files/resend-key/{id}',
        [FileShareController::class, 'resendAccessKey']
    )->name('employee.shared.resend-key');



    // Download protection page after successful key verification
    Route::get(
        '/employee/shared-files/download-ready/{id}',
        [FileShareController::class, 'downloadReady']
    )->name('employee.shared.download.ready');



    // Download the encrypted .csafe package
    Route::get(
        '/employee/shared-files/csafe/{id}',
        [FileShareController::class, 'downloadCsafe']
    )->name('employee.shared.csafe.download');



    // Open a downloaded .csafe file securely inside CyberShield
    Route::post(
        '/employee/shared-files/csafe/{id}/open',
        [FileShareController::class, 'openCsafe']
    )->name('employee.shared.csafe.open');


    Route::get(
        '/employee/shared-files/csafe/{id}/key',
        [FileShareController::class, 'csafeKeyPage']
    )->name('employee.shared.csafe.key');


    Route::post(
        '/employee/shared-files/csafe/{id}/verify-key',
        [FileShareController::class, 'verifyCsafeKey']
    )->name('employee.shared.csafe.verify-key');


    // CyberShield Protected Viewer
    Route::get(
        '/employee/shared-files/csafe/{id}/secure-viewer',
        [FileShareController::class, 'secureViewer']
    )->name('employee.shared.secure-viewer');


    // Download original file from Protected Viewer.
    // Only Internal + Download permission is accepted server-side.
    Route::get(
        '/employee/shared-files/csafe/{id}/secure-viewer/download',
        [FileShareController::class, 'downloadOriginalFromViewer']
    )->name('employee.shared.secure-viewer.download');


    // Create a separate external share key for an Internal file.
    Route::post(
        '/employee/shared-files/csafe/{id}/external-share',
        [ExternalFileShareController::class, 'generate']
    )->name('external.share.generate');


    // Open a .csafe file received from another same-company employee.
    Route::get(
        '/employee/received-csafe',
        [FileShareController::class, 'receivedCsafePage']
    )->name('employee.received-csafe.form');


    Route::post(
        '/employee/received-csafe/open',
        [FileShareController::class, 'openReceivedCsafe']
    )->name('employee.received-csafe.open');


    // Authenticated stream used by the Protected Viewer
    Route::get(
        '/employee/shared-files/csafe/{id}/secure-pdf-stream',
        [FileShareController::class, 'securePdfStream']
    )->name('employee.shared.secure-pdf.stream');















    // Revoke access







    Route::delete(







        '/employee/share/{id}',







        [FileShareController::class, 'revoke']







    )->name('employee.share.revoke');























    /*







    |--------------------------------------------------------------------------







    | File Access Requests







    |--------------------------------------------------------------------------







    */















    // View access requests







    Route::get(







        '/employee/access-requests',







        [EmployeeController::class, 'accessRequests']







    )->name('employee.requests');















    // Request access to a file







    Route::post(







        '/employee/request/{id}',







        [EmployeeController::class, 'requestAccess']







    )->name('employee.request');















    // Cancel access request







    Route::delete(







        '/employee/request/{id}',







        [EmployeeController::class, 'cancelRequest']







    )->name('employee.request.cancel');















    // Available files







    Route::get(







        '/employee/available-files',







        [EmployeeController::class, 'availableFiles']







    )->name('employee.available.files');















    // Public files - direct access (no access request required)







    Route::get(







        '/employee/public/{id}/view',







        [EmployeeController::class, 'viewPublicFile']







    )->name('employee.public.view');















    Route::get(







        '/employee/public/{id}/download',







        [EmployeeController::class, 'downloadPublicFile']







    )->name('employee.public.download');















    // View requests for one file







    Route::get(







        '/employee/files/{id}/requests',







        [EmployeeController::class, 'fileRequests']







    )->name('employee.file.requests');















    // Approve access request







    Route::post(







        '/employee/request/{id}/approve',







        [EmployeeController::class, 'approveRequest']







    )->name('employee.request.approve');















    // Reject access request







    Route::post(







        '/employee/request/{id}/reject',







        [EmployeeController::class, 'rejectRequest']







    )->name('employee.request.reject');















});























/*







|--------------------------------------------------------------------------







| Authentication Routes







|--------------------------------------------------------------------------







*/















require __DIR__ . '/auth.php';
