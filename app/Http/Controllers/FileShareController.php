<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FileShare;
use App\Models\EmployeeFile;
use App\Models\AccessRequest;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use App\Mail\FileAccessOneTimeKeyMail;
use Carbon\Carbon;
use App\Services\EncryptionService;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpWord\IOFactory as PhpWordIOFactory;
use PhpOffice\PhpSpreadsheet\IOFactory as SpreadsheetIOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Html as SpreadsheetHtmlWriter;

class FileShareController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Show Share Form
    |--------------------------------------------------------------------------
    */
    public function create($id)
    {
        $file = EmployeeFile::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $employees = User::where('role', 'employee')
            ->where('id', '!=', Auth::id())
            ->get();

        return view(
            'employee.share.create',
            compact('file', 'employees')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Store Sharing Permission
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        if (auth()->user()->status == 'Blocked') {
            return back()->with(
                'error',
                'Your account is under investigation.'
            );
        }

        $request->validate([
            'file_id' => 'required|exists:employee_files,id',
            'shared_user_id' => 'required|exists:users,id',
            'permission' => 'required|in:view,download',
            'expiry_date' => 'required|date',
            'reason' => 'nullable|string|max:500',
        ]);

        $file = EmployeeFile::where('id', $request->file_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();


        /*
        |--------------------------------------------------------------------------
        | Confidential Files Are View Only
        |--------------------------------------------------------------------------
        */
        if (
            strtolower((string) $file->classification) === 'confidential' &&
            $request->permission !== 'view'
        ) {
            return back()->with(
                'error',
                'Confidential files are View Only. Download permission cannot be granted.'
            );
        }

        if ($request->shared_user_id == Auth::id()) {
            return back()->with(
                'error',
                'You cannot share a file with yourself.'
            );
        }

        $exists = FileShare::where('file_id', $file->id)
            ->where('shared_user_id', $request->shared_user_id)
            ->where('status', 'active')
            ->exists();

        if ($exists) {
            return back()->with(
                'error',
                'This employee already has access to this file.'
            );
        }

        FileShare::create([
            'file_id' => $file->id,
            'owner_id' => Auth::id(),
            'shared_user_id' => $request->shared_user_id,
            'permission' => $request->permission,
            'expiry_date' => $request->expiry_date,
            'reason' => $request->reason ?? 'File shared by the owner.',
            'status' => 'active',
        ]);

        return redirect()
            ->route('employee.files')
            ->with(
                'success',
                'File shared successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | My Access Requests
    |--------------------------------------------------------------------------
    */
    public function sharedWithMe()
    {
        $requests = AccessRequest::with(['file.user'])
            ->where('employee_id', Auth::id())
            ->latest()
            ->paginate(10);

        foreach ($requests as $accessRequest) {
            $share = FileShare::where('file_id', $accessRequest->file_id)
                ->where('shared_user_id', Auth::id())
                ->latest()
                ->first();

            $accessRequest->setRelation('share', $share);
        }

        return view(
            'employee.shared',
            compact('requests')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Shared Files
    |--------------------------------------------------------------------------
    |
    | Shows files that were shared DIRECTLY to the logged-in employee.
    | Access-request approvals remain under My Requests.
    |
    */
    public function sharedFiles()
    {
        $sharedFiles = FileShare::with([
                'file.user',
                'owner',
                'sharedUser',
            ])
            ->where(
                'shared_user_id',
                Auth::id()
            )
            ->where(function ($query) {
                $query
                    ->where(
                        'source',
                        'direct_share'
                    )
                    ->orWhereNull(
                        'source'
                    );
            })
            ->latest()
            ->paginate(10);

        /*
        | Pass BOTH variable names so this stays compatible with
        | either version of the existing Blade.
        */
        $shares = $sharedFiles;

        /*
        | Optional highlighted file when the page is opened from
        | a notification or a URL such as ?file=123.
        */
        $selectedFileId = request()->integer('file');

        if ($selectedFileId <= 0) {
            $selectedFileId = null;
        }

        return view(
            'employee.shared-files',
            compact(
                'sharedFiles',
                'shares',
                'selectedFileId'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Open Shared-File Notification
    |--------------------------------------------------------------------------
    |
    | Marks the clicked notification as read and then opens Shared Files.
    |
    */
    public function openSharedNotification($id)
    {
        $notification = Notification::where(
                'id',
                $id
            )
            ->where(
                'user_id',
                Auth::id()
            )
            ->firstOrFail();

        $notification->update([
            'is_read' => true,
        ]);

        return redirect()->route(
            'employee.shared.files',
            $notification->file_id
                ? ['file' => $notification->file_id]
                : []
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Revoke Sharing
    |--------------------------------------------------------------------------
    */
    public function revoke($id)
    {
        $share = FileShare::where('id', $id)
            ->where('owner_id', Auth::id())
            ->firstOrFail();

        $share->update([
            'status' => 'revoked'
        ]);

        return back()->with(
            'success',
            'Access revoked.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | View Shared File
    |--------------------------------------------------------------------------
    |
    | Permission rules:
    | - view     = View only
    | - download = Download only
    |
    | If the one-time key has already been verified successfully,
    | the employee is not asked for the key again during the approved
    | access period.
    */
    public function viewShared($id)
    {
        $share = FileShare::with('file')
            ->findOrFail($id);

        $error = $this->validateSharePeriod(
            $share
        );

        if ($error) {
            return $error;
        }

        if ($share->permission !== 'view') {
            return redirect()
                ->route('employee.shared')
                ->with(
                    'error',
                    'You have Download Only permission for this file.'
                );
        }

        /*
        | A failed previous key attempt permanently invalidates access.
        */
        if (
            $share->key_attempted_at &&
            !$share->key_used_at
        ) {
            return redirect()
                ->route('employee.shared')
                ->with(
                    'error',
                    'The one-time access key was entered incorrectly and is no longer valid. Please submit a new access request.'
                );
        }

        /*
        | Correct key was already entered once.
        | View is allowed only when permission=view.
        */
        if ($share->key_used_at) {
            return $this->serveSharedFile(
                $share,
                'view'
            );
        }

        if (empty($share->one_time_key_hash)) {
            return redirect()
                ->route('employee.shared')
                ->with(
                    'error',
                    'This access approval does not have a one-time access key. Please submit a new access request.'
                );
        }

        $file = $share->file;
        $action = 'view';

        return view(
            'employee.shared-key',
            compact(
                'share',
                'file',
                'action'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Download Shared File
    |--------------------------------------------------------------------------
    |
    | Only permission=download may download.
    | permission=download means Download only.
    */
    public function downloadShared($id)
    {
        $share = FileShare::with('file')
            ->findOrFail($id);

        $error = $this->validateSharePeriod(
            $share
        );

        if ($error) {
            return $error;
        }


        if (
            $blocked =
                $this->rejectConfidentialDownload(
                    $share
                )
        ) {
            return $blocked;
        }

        if ($share->permission !== 'download') {
            return redirect()
                ->route('employee.shared')
                ->with(
                    'error',
                    'You have View Only permission for this file.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | DOWNLOAD FLOW
        |--------------------------------------------------------------------------
        |
        | No access-key entry is required just to reach the secure download page.
        | The key is required later, when the employee uploads the downloaded
        | .csafe package and asks CyberShield to decrypt/open the original file.
        |
        */
        return redirect()->route(
            'employee.shared.download.ready',
            $share->id
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Verify One-Time Key And Unlock Share
    |--------------------------------------------------------------------------
    |
    | The employee enters the key ONE TIME.
    |
    | Correct key:
    | - key_attempted_at is recorded
    | - key_used_at is recorded
    | - the share stays unlocked until expiry/revocation
    | - The approved permission allows only its matching action
    |
    | Wrong key:
    | - key_attempted_at is recorded
    | - key_used_at remains NULL
    | - the key is permanently invalid
    | - a new access request is required
    */
    public function unlockShared(
        Request $request,
        $id
    ) {
        $request->validate([
            'one_time_key' =>
                'required|string|max:100',

            'action' =>
                'required|in:view,download',
        ]);

        $share = FileShare::with('file')
            ->findOrFail($id);

        $error = $this->validateSharePeriod(
            $share
        );

        if ($error) {
            return $error;
        }

        /*
        |--------------------------------------------------------------------------
        | Permission Rules
        |--------------------------------------------------------------------------
        |
        | The owner chooses exactly ONE permission:
        | - view     => View only
        | - download => Download only
        */
        if ($request->action !== $share->permission) {

            $message =
                $share->permission === 'download'
                    ? 'You have Download Only permission for this file.'
                    : 'You have View Only permission for this file.';

            return redirect()
                ->route('employee.shared')
                ->with(
                    'error',
                    $message
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Already Successfully Unlocked
        |--------------------------------------------------------------------------
        |
        | No second key entry is required.
        */
        if ($share->key_used_at) {
            return $this->serveSharedFile(
                $share,
                $request->action
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Previous Failed Attempt
        |--------------------------------------------------------------------------
        */
        if (
            $share->key_attempted_at &&
            !$share->key_used_at
        ) {
            return redirect()
                ->route('employee.shared')
                ->with(
                    'error',
                    'The one-time access key was already attempted and is no longer valid. Please submit a new access request.'
                );
        }

        if (empty($share->one_time_key_hash)) {
            return redirect()
                ->route('employee.shared')
                ->with(
                    'error',
                    'No one-time access key is available for this access request.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Atomically Claim The One Allowed Attempt
        |--------------------------------------------------------------------------
        */
        $attemptClaimed = FileShare::where(
                'id',
                $share->id
            )
            ->whereNull(
                'key_attempted_at'
            )
            ->whereNull(
                'key_used_at'
            )
            ->update([
                'key_attempted_at' =>
                    now(),
            ]);

        if ($attemptClaimed !== 1) {
            return redirect()
                ->route('employee.shared')
                ->with(
                    'error',
                    'This one-time access key has already been attempted. Please submit a new access request.'
                );
        }

        $share->refresh();

        /*
        |--------------------------------------------------------------------------
        | Check One-Time Key
        |--------------------------------------------------------------------------
        */
        if (
            !Hash::check(
                trim($request->one_time_key),
                $share->one_time_key_hash
            )
        ) {
            return redirect()
                ->route('employee.shared')
                ->with(
                    'error',
                    'Incorrect one-time access key. This key is now invalid. Please submit a new access request.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Mark Successful Verification
        |--------------------------------------------------------------------------
        |
        | Once verified, this share is unlocked for its remaining approved
        | access period. The key itself cannot be entered again.
        */
        $share->key_used_at = now();
        $share->save();

        if ($request->action === 'download') {
            return redirect()->route(
                'employee.shared.download.ready',
                $share->id
            );
        }

        // VIEW flow stays exactly as before.
        return $this->serveSharedFile(
            $share,
            'view'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Validate Share Owner / Status / Access Period
    |--------------------------------------------------------------------------
    */
    /*
    |--------------------------------------------------------------------------
    | Download Ready Page
    |--------------------------------------------------------------------------
    |
    | This page is shown only after the one-time access key has been verified.
    | It keeps the Download flow together:
    | 1. Download encrypted .csafe
    | 2. Select the downloaded .csafe
    | 3. Open it securely inside CyberShield
    |
    */
    public function downloadReady($id)
    {
        $share = FileShare::with('file')->findOrFail($id);

        $error = $this->validateSharePeriod($share);

        if ($error) {
            return $error;
        }


        if (
            $blocked =
                $this->rejectConfidentialDownload(
                    $share
                )
        ) {
            return $blocked;
        }

        if ($share->permission !== 'download') {
            return redirect()
                ->route('employee.shared')
                ->with(
                    'error',
                    'You do not have Download permission for this file.'
                );
        }

        $file = $share->file;

        if (!$file) {
            return redirect()
                ->route('employee.shared')
                ->with(
                    'error',
                    'The protected file could not be found.'
                );
        }

        return view(
            'employee.download-protected',
            compact('share', 'file')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Download The Encrypted .csafe Package
    |--------------------------------------------------------------------------
    */
    public function downloadCsafe($id)
    {
        $share = FileShare::with('file')->findOrFail($id);

        $error = $this->validateSharePeriod($share);

        if ($error) {
            return $error;
        }


        if (
            $blocked =
                $this->rejectConfidentialDownload(
                    $share
                )
        ) {
            return $blocked;
        }

        if ($share->permission !== 'download') {
            abort(403);
        }

        return $this->serveSharedFile(
            $share,
            'download'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Open Downloaded .csafe Securely
    |--------------------------------------------------------------------------
    |
    | The .csafe file itself contains no AES key.
    | CyberShield verifies the logged-in employee, the active share,
    | the approved period, and the uploaded encrypted payload before
    | decrypting it with the server-protected file key.
    |
    */
    public function openCsafe(
        Request $request,
        $id
    ) {
        $request->validate([
            'csafe_file' =>
                'required|file|max:10240',
        ]);

        $share = FileShare::with('file')->findOrFail($id);

        $error = $this->validateSharePeriod($share);

        if ($error) {
            return $error;
        }


        if (
            $blocked =
                $this->rejectConfidentialDownload(
                    $share
                )
        ) {
            return $blocked;
        }

        if ($share->permission !== 'download') {
            abort(403);
        }

        $file = $share->file;

        if (
            !$file ||
            !$file->is_encrypted ||
            empty($file->encryption_key) ||
            empty($file->file_path) ||
            !Storage::exists($file->file_path)
        ) {
            return back()->with(
                'error',
                'The protected file record is incomplete or unavailable.'
            );
        }

        $uploadedFile = $request->file('csafe_file');

        $uploadedName =
            strtolower(
                $uploadedFile->getClientOriginalName()
            );

        if (!str_ends_with($uploadedName, '.csafe')) {
            return back()->with(
                'error',
                'Please select a valid .csafe file.'
            );
        }

        try {
            $packageJson = $uploadedFile->get();

            $package = json_decode(
                $packageJson,
                true
            );

            if (
                !is_array($package) ||
                ($package['format'] ?? null) !==
                    'CYBERSHIELD_CSAFE_PACKAGE' ||
                ($package['version'] ?? null) !== 1 ||
                empty($package['encrypted_payload'])
            ) {
                return back()->with(
                    'error',
                    'This is not a valid CyberShield .csafe package.'
                );
            }

            if (
                (isset($package['share_id']) &&
                    (int) $package['share_id'] !== (int) $share->id) ||
                (isset($package['file_id']) &&
                    (int) $package['file_id'] !== (int) $file->id) ||
                (($package['original_file_name'] ?? null)
                    !== $file->file_name)
            ) {
                return back()->with(
                    'error',
                    'This .csafe package does not belong to the approved file.'
                );
            }

            $uploadedEncryptedPayload =
                base64_decode(
                    $package['encrypted_payload'],
                    true
                );

            if ($uploadedEncryptedPayload === false) {
                return back()->with(
                    'error',
                    'The encrypted payload inside this .csafe file is invalid.'
                );
            }

            $serverEncryptedPayload =
                Storage::get($file->file_path);

            if (
                !hash_equals(
                    hash('sha256', $serverEncryptedPayload),
                    hash('sha256', $uploadedEncryptedPayload)
                )
            ) {
                return back()->with(
                    'error',
                    'This .csafe package does not match the approved CyberShield file.'
                );
            }

            $tempPath =
                'csafe_temp/' .
                Auth::id() .
                '/share_' .
                $share->id .
                '_' .
                bin2hex(random_bytes(8)) .
                '.csafe';

            Storage::disk('local')->put(
                $tempPath,
                $packageJson
            );

            $oldTempPath =
                session('csafe_temp_path');

            if (
                $oldTempPath &&
                $oldTempPath !== $tempPath &&
                Storage::disk('local')->exists($oldTempPath)
            ) {
                Storage::disk('local')->delete($oldTempPath);
            }

            session([
                'csafe_temp_path' => $tempPath,
                'csafe_temp_share_id' => $share->id,
            ]);

            return redirect()->route(
                'employee.shared.csafe.key',
                $share->id
            );

        } catch (\Throwable $e) {

            logger()->error(
                'CyberShield .csafe upload validation failed: ' .
                $e->getMessage()
            );

            return back()->with(
                'error',
                'CyberShield could not validate this .csafe file.'
            );
        }
    }


    public function csafeKeyPage($id)
    {
        $share = FileShare::with('file')->findOrFail($id);

        $error = $this->validateSharePeriod($share);

        if ($error) {
            return $error;
        }


        if (
            $blocked =
                $this->rejectConfidentialDownload(
                    $share
                )
        ) {
            return $blocked;
        }

        if ($share->permission !== 'download') {
            abort(403);
        }

        if (
            (int) session('csafe_temp_share_id') !== (int) $share->id ||
            !session('csafe_temp_path') ||
            !Storage::disk('local')->exists(
                session('csafe_temp_path')
            )
        ) {
            return redirect()
                ->route(
                    'employee.shared.download.ready',
                    $share->id
                )
                ->with(
                    'error',
                    'Please upload the downloaded .csafe file first.'
                );
        }

        $file = $share->file;

        return view(
            'employee.download-key',
            compact(
                'share',
                'file'
            )
        );
    }


    public function verifyCsafeKey(
        Request $request,
        $id
    ) {
        $request->validate([
            'one_time_key' =>
                'required|string|max:100',
        ]);

        $share = FileShare::with('file')->findOrFail($id);

        $error = $this->validateSharePeriod($share);

        if ($error) {
            return $error;
        }


        if (
            $blocked =
                $this->rejectConfidentialDownload(
                    $share
                )
        ) {
            return $blocked;
        }

        if ($share->permission !== 'download') {
            abort(403);
        }

        $tempPath =
            session('csafe_temp_path');

        if (
            (int) session('csafe_temp_share_id') !== (int) $share->id ||
            !$tempPath ||
            !Storage::disk('local')->exists($tempPath)
        ) {
            return redirect()
                ->route(
                    'employee.shared.download.ready',
                    $share->id
                )
                ->with(
                    'error',
                    'Your uploaded .csafe file is no longer available. Please upload it again.'
                );
        }

        if (
            empty($share->one_time_key_hash) ||
            !Hash::check(
                trim($request->one_time_key),
                $share->one_time_key_hash
            )
        ) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Incorrect decryption access key. The file was not opened.'
                );
        }

        $file = $share->file;

        try {
            $packageJson =
                Storage::disk('local')->get(
                    $tempPath
                );

            $package =
                json_decode(
                    $packageJson,
                    true
                );

            if (
                !is_array($package) ||
                empty($package['encrypted_payload'])
            ) {
                throw new \RuntimeException(
                    'Temporary .csafe package is invalid.'
                );
            }

            $uploadedEncryptedPayload =
                base64_decode(
                    $package['encrypted_payload'],
                    true
                );

            if ($uploadedEncryptedPayload === false) {
                throw new \RuntimeException(
                    'Encrypted payload is invalid.'
                );
            }

            $serverEncryptedPayload =
                Storage::get(
                    $file->file_path
                );

            if (
                !hash_equals(
                    hash('sha256', $serverEncryptedPayload),
                    hash('sha256', $uploadedEncryptedPayload)
                )
            ) {
                throw new \RuntimeException(
                    'Uploaded .csafe payload does not match the approved file.'
                );
            }

            $encryptionService =
                new EncryptionService();

            $encodedKey =
                Crypt::decryptString(
                    $file->encryption_key
                );

            $binaryKey =
                $encryptionService->decodeKey(
                    $encodedKey
                );

            $decryptedContent =
                $encryptionService->decrypt(
                    $uploadedEncryptedPayload,
                    $binaryKey
                );

            /*
            |--------------------------------------------------------------------------
            | Prepare Protected Viewer Content
            |--------------------------------------------------------------------------
            |
            | The original decrypted file may be DOCX/XLSX/TXT/image/etc.
            | CyberShield converts supported formats to temporary PDF bytes so the
            | custom Protected Viewer can display them without forcing a browser
            | download.
            |
            | For Internal + Download Only permission, the original decrypted bytes
            | are also kept in a separate short-lived local file. That separate file
            | is used only by the Download Original button inside Protected Viewer.
            */
            $viewerPdfContent =
                $this->convertProtectedViewToPdf(
                    $file,
                    $decryptedContent
                );

            if ($viewerPdfContent === null) {
                return redirect()
                    ->route(
                        'employee.shared.download.ready',
                        $share->id
                    )
                    ->with(
                        'error',
                        'Protected Viewer does not currently support this file format. The original file was not downloaded.'
                    );
            }

            $viewerPath =
                'secure_viewer/' .
                Auth::id() .
                '/share_' .
                $share->id .
                '_' .
                bin2hex(random_bytes(8)) .
                '.pdf';

            Storage::disk('local')->put(
                $viewerPath,
                $viewerPdfContent
            );

            /*
            | Keep the true original only for Internal + Download Only.
            */
            $originalExtension =
                strtolower(
                    pathinfo(
                        $file->file_name,
                        PATHINFO_EXTENSION
                    )
                );

            $originalPath =
                'secure_original/' .
                Auth::id() .
                '/share_' .
                $share->id .
                '_' .
                bin2hex(random_bytes(8)) .
                (
                    $originalExtension !== ''
                        ? '.' . $originalExtension
                        : ''
                );

            Storage::disk('local')->put(
                $originalPath,
                $decryptedContent
            );

            /*
            | Remove any previous temporary viewer/original files for this session.
            */
            $oldViewerPath =
                session('secure_viewer_path');

            if (
                $oldViewerPath &&
                $oldViewerPath !== $viewerPath &&
                Storage::disk('local')->exists(
                    $oldViewerPath
                )
            ) {
                Storage::disk('local')->delete(
                    $oldViewerPath
                );
            }

            $oldOriginalPath =
                session('secure_original_path');

            if (
                $oldOriginalPath &&
                $oldOriginalPath !== $originalPath &&
                Storage::disk('local')->exists(
                    $oldOriginalPath
                )
            ) {
                Storage::disk('local')->delete(
                    $oldOriginalPath
                );
            }

            /*
            | Key is marked used only after Protected Viewer preparation succeeds.
            */
            if (!$share->key_used_at) {
                $share->key_used_at = now();
                $share->save();
            }

            Storage::disk('local')->delete(
                $tempPath
            );

            session()->forget([
                'csafe_temp_path',
                'csafe_temp_share_id',
            ]);

            session([
                'secure_viewer_path' =>
                    $viewerPath,

                'secure_original_path' =>
                    $originalPath,

                'secure_viewer_share_id' =>
                    $share->id,

                'secure_viewer_expires_at' =>
                    $share->expiry_date
                        ? \Carbon\Carbon::parse(
                            $share->expiry_date
                        )->timestamp
                        : now()->addMinutes(30)->timestamp,
            ]);

            return redirect()->route(
                'employee.shared.secure-viewer',
                $share->id
            );

        } catch (\Throwable $e) {

            logger()->error(
                'CyberShield .csafe decryption failed: ' .
                $e->getMessage()
            );

            return back()->with(
                'error',
                'CyberShield could not decrypt and open this protected file.'
            );
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Protected Viewer Page
    |--------------------------------------------------------------------------
    */
    public function secureViewer($id)
    {
        $share = FileShare::with('file')->findOrFail($id);

        $error = $this->validateSharePeriod($share);

        if ($error) {
            return $error;
        }

        if (
            !in_array(
                $share->permission,
                ['view', 'download'],
                true
            )
        ) {
            abort(403);
        }

        if (
            $share->permission === 'download' &&
            $this->isConfidentialShare($share)
        ) {
            abort(403);
        }

        if (
            (int) session('secure_viewer_share_id') !==
                (int) $share->id ||
            !session('secure_viewer_path') ||
            !Storage::disk('local')->exists(
                session('secure_viewer_path')
            )
        ) {
            return redirect()
                ->route(
                    'employee.shared.download.ready',
                    $share->id
                )
                ->with(
                    'error',
                    'Your protected viewing session is unavailable. Upload the .csafe file and verify the key again.'
                );
        }

        $viewerExpiry =
            (int) session(
                'secure_viewer_expires_at',
                0
            );

        if (
            $viewerExpiry > 0 &&
            now()->timestamp > $viewerExpiry
        ) {
            $viewerPath =
                session('secure_viewer_path');

            if (
                $viewerPath &&
                Storage::disk('local')->exists(
                    $viewerPath
                )
            ) {
                Storage::disk('local')->delete(
                    $viewerPath
                );
            }

            $originalPath =
                session('secure_original_path');

            if (
                $originalPath &&
                Storage::disk('local')->exists(
                    $originalPath
                )
            ) {
                Storage::disk('local')->delete(
                    $originalPath
                );
            }

            session()->forget([
                'secure_viewer_path',
                'secure_original_path',
                'secure_viewer_share_id',
                'secure_viewer_expires_at',
            ]);

            return redirect()
                ->route('employee.shared')
                ->with(
                    'error',
                    'Your protected viewing session has expired.'
                );
        }

        $file = $share->file;

        $canDownloadOriginal =
            $share->permission === 'download' &&
            strtolower(
                (string) ($file->classification ?? '')
            ) === 'internal';

        return view(
            'employee.secure-pdf-viewer',
            compact(
                'share',
                'file',
                'canDownloadOriginal'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Protected Viewer Stream Used By PDF.js
    |--------------------------------------------------------------------------
    */
    public function securePdfStream($id)
    {
        $share = FileShare::with('file')->findOrFail($id);

        $error = $this->validateSharePeriod($share);

        if ($error) {
            return $error;
        }

        if (
            !in_array(
                $share->permission,
                ['view', 'download'],
                true
            )
        ) {
            abort(403);
        }

        if (
            $share->permission === 'download' &&
            $this->isConfidentialShare($share)
        ) {
            abort(403);
        }

        if (
            (int) session('secure_viewer_share_id') !==
                (int) $share->id
        ) {
            abort(403);
        }

        $viewerPath =
            session('secure_viewer_path');

        if (
            !$viewerPath ||
            !Storage::disk('local')->exists(
                $viewerPath
            )
        ) {
            abort(404);
        }

        $viewerExpiry =
            (int) session(
                'secure_viewer_expires_at',
                0
            );

        if (
            $viewerExpiry > 0 &&
            now()->timestamp > $viewerExpiry
        ) {
            Storage::disk('local')->delete(
                $viewerPath
            );

            $originalPath =
                session('secure_original_path');

            if (
                $originalPath &&
                Storage::disk('local')->exists(
                    $originalPath
                )
            ) {
                Storage::disk('local')->delete(
                    $originalPath
                );
            }

            session()->forget([
                'secure_viewer_path',
                'secure_original_path',
                'secure_viewer_share_id',
                'secure_viewer_expires_at',
            ]);

            abort(403);
        }

        $content =
            Storage::disk('local')->get(
                $viewerPath
            );

        return response(
            $content,
            200,
            [
                'Content-Type' =>
                    'application/pdf',

                'Content-Disposition' =>
                    'inline; filename="cybershield-protected.pdf"',

                'Cache-Control' =>
                    'no-store, no-cache, must-revalidate, max-age=0, private',

                'Pragma' =>
                    'no-cache',

                'Expires' =>
                    '0',

                'X-Content-Type-Options' =>
                    'nosniff',

                'X-Frame-Options' =>
                    'SAMEORIGIN',
            ]
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Download Original From Protected Viewer
    |--------------------------------------------------------------------------
    |
    | Allowed only when:
    | - current employee owns this active share authorization
    | - permission = download
    | - file classification = internal
    | - protected viewer session is valid
    |
    | Confidential files are always View Only.
    |--------------------------------------------------------------------------
    */
    public function downloadOriginalFromViewer($id)
    {
        $share =
            FileShare::with('file')
                ->findOrFail($id);

        $error =
            $this->validateSharePeriod(
                $share
            );

        if ($error) {
            return $error;
        }

        $file = $share->file;

        if (
            !$file ||
            $share->permission !== 'download' ||
            strtolower(
                (string) $file->classification
            ) !== 'internal'
        ) {
            abort(403);
        }

        if (
            (int) session(
                'secure_viewer_share_id'
            ) !== (int) $share->id
        ) {
            abort(403);
        }

        $originalPath =
            session(
                'secure_original_path'
            );

        if (
            !$originalPath ||
            !Storage::disk('local')->exists(
                $originalPath
            )
        ) {
            return redirect()
                ->route(
                    'employee.shared.download.ready',
                    $share->id
                )
                ->with(
                    'error',
                    'Your protected original-file session is unavailable. Upload the .csafe file and verify the key again.'
                );
        }

        $viewerExpiry =
            (int) session(
                'secure_viewer_expires_at',
                0
            );

        if (
            $viewerExpiry > 0 &&
            now()->timestamp > $viewerExpiry
        ) {
            abort(403);
        }

        $content =
            Storage::disk('local')->get(
                $originalPath
            );

        return response(
            $content,
            200,
            [
                'Content-Type' =>
                    $this->getMimeType(
                        $file->file_name
                    ),

                'Content-Disposition' =>
                    'attachment; filename="' .
                    str_replace(
                        '"',
                        '',
                        $file->file_name
                    ) .
                    '"',

                'Cache-Control' =>
                    'no-store, no-cache, must-revalidate, max-age=0, private',

                'Pragma' =>
                    'no-cache',

                'Expires' =>
                    '0',

                'X-Content-Type-Options' =>
                    'nosniff',
            ]
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Open Received .csafe - Same Company Employee
    |--------------------------------------------------------------------------
    |
    | A .csafe package may be sent through WhatsApp/email/USB by another
    | employee. The receiver still needs their OWN approved CyberShield
    | Download Only access for the file and their OWN access key.
    |--------------------------------------------------------------------------
    */
    public function receivedCsafePage()
    {
        return view(
            'employee.received-csafe'
        );
    }


    public function openReceivedCsafe(
        Request $request
    ) {
        $request->validate([
            'csafe_file' =>
                'required|file|max:51200',

            'one_time_key' =>
                'required|string|max:100',
        ]);

        $uploadedName =
            strtolower(
                $request
                    ->file('csafe_file')
                    ->getClientOriginalName()
            );

        if (
            !str_ends_with(
                $uploadedName,
                '.csafe'
            )
        ) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Please select a valid CyberShield .csafe file.'
                );
        }

        try {

            $packageJson =
                $request
                    ->file('csafe_file')
                    ->get();

            $package =
                json_decode(
                    $packageJson,
                    true
                );

            if (
                !is_array($package) ||
                ($package['format'] ?? null) !==
                    'CYBERSHIELD_CSAFE_PACKAGE' ||
                (int) ($package['version'] ?? 0) !== 1 ||
                empty($package['file_id']) ||
                empty($package['encrypted_payload'])
            ) {
                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'This is not a valid CyberShield .csafe package.'
                    );
            }

            $fileId =
                (int) $package['file_id'];

            /*
            | The package may have been generated from another employee's share.
            | For same-company opening we DO NOT trust that package share_id.
            | We find the receiver's own active authorization for this file.
            */
            $share =
                FileShare::with('file')
                    ->where(
                        'file_id',
                        $fileId
                    )
                    ->where(
                        'shared_user_id',
                        Auth::id()
                    )
                    ->where(
                        'permission',
                        'download'
                    )
                    ->latest()
                    ->first();

            if (!$share) {
                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'You do not have approved Download Only access to this file.'
                    );
            }

            $error =
                $this->validateSharePeriod(
                    $share
                );

            if ($error) {
                return $error;
            }

            if (
                $this->isConfidentialShare(
                    $share
                )
            ) {
                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'Confidential files cannot be opened through .csafe sharing.'
                    );
            }

            if (
                empty(
                    $share->one_time_key_hash
                ) ||
                !Hash::check(
                    trim(
                        $request->one_time_key
                    ),
                    $share->one_time_key_hash
                )
            ) {
                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'Incorrect access key. Use the key issued for your own approved CyberShield access.'
                    );
            }

            $file =
                $share->file;

            if (
                !$file ||
                !$file->is_encrypted ||
                empty(
                    $file->encryption_key
                ) ||
                empty(
                    $file->file_path
                ) ||
                !Storage::exists(
                    $file->file_path
                )
            ) {
                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'The protected file record is incomplete or unavailable.'
                    );
            }

            if (
                (int) ($package['file_id'] ?? 0) !==
                    (int) $file->id ||
                (
                    isset(
                        $package[
                            'original_file_name'
                        ]
                    ) &&
                    $package[
                        'original_file_name'
                    ] !==
                    $file->file_name
                )
            ) {
                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'This .csafe package does not match your approved CyberShield file.'
                    );
            }

            $uploadedEncryptedPayload =
                base64_decode(
                    $package[
                        'encrypted_payload'
                    ],
                    true
                );

            if (
                $uploadedEncryptedPayload ===
                false
            ) {
                throw new \RuntimeException(
                    'Encrypted payload is invalid.'
                );
            }

            $serverEncryptedPayload =
                Storage::get(
                    $file->file_path
                );

            if (
                !hash_equals(
                    hash(
                        'sha256',
                        $serverEncryptedPayload
                    ),
                    hash(
                        'sha256',
                        $uploadedEncryptedPayload
                    )
                )
            ) {
                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'This .csafe package does not match the approved CyberShield file.'
                    );
            }

            $encryptionService =
                new EncryptionService();

            $encodedKey =
                Crypt::decryptString(
                    $file->encryption_key
                );

            $binaryKey =
                $encryptionService->decodeKey(
                    $encodedKey
                );

            $decryptedContent =
                $encryptionService->decrypt(
                    $uploadedEncryptedPayload,
                    $binaryKey
                );

            $viewerPdfContent =
                $this->convertProtectedViewToPdf(
                    $file,
                    $decryptedContent
                );

            if (
                $viewerPdfContent === null
            ) {
                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'Protected Viewer does not currently support this file format. The original file was not exposed.'
                    );
            }

            $viewerPath =
                'secure_viewer/' .
                Auth::id() .
                '/received_' .
                $share->id .
                '_' .
                bin2hex(
                    random_bytes(8)
                ) .
                '.pdf';

            Storage::disk('local')->put(
                $viewerPath,
                $viewerPdfContent
            );

            $originalExtension =
                strtolower(
                    pathinfo(
                        $file->file_name,
                        PATHINFO_EXTENSION
                    )
                );

            $originalPath =
                'secure_original/' .
                Auth::id() .
                '/received_' .
                $share->id .
                '_' .
                bin2hex(
                    random_bytes(8)
                ) .
                (
                    $originalExtension !== ''
                        ? '.' .
                            $originalExtension
                        : ''
                );

            Storage::disk('local')->put(
                $originalPath,
                $decryptedContent
            );

            $oldViewerPath =
                session(
                    'secure_viewer_path'
                );

            if (
                $oldViewerPath &&
                $oldViewerPath !==
                    $viewerPath &&
                Storage::disk('local')
                    ->exists(
                        $oldViewerPath
                    )
            ) {
                Storage::disk('local')
                    ->delete(
                        $oldViewerPath
                    );
            }

            $oldOriginalPath =
                session(
                    'secure_original_path'
                );

            if (
                $oldOriginalPath &&
                $oldOriginalPath !==
                    $originalPath &&
                Storage::disk('local')
                    ->exists(
                        $oldOriginalPath
                    )
            ) {
                Storage::disk('local')
                    ->delete(
                        $oldOriginalPath
                    );
            }

            if (
                !$share->key_used_at
            ) {
                $share->key_used_at =
                    now();

                $share->save();
            }

            session([
                'secure_viewer_path' =>
                    $viewerPath,

                'secure_original_path' =>
                    $originalPath,

                'secure_viewer_share_id' =>
                    $share->id,

                'secure_viewer_expires_at' =>
                    $share->expiry_date
                        ? Carbon::parse(
                            $share->expiry_date
                        )->timestamp
                        : now()
                            ->addMinutes(30)
                            ->timestamp,
            ]);

            return redirect()
                ->route(
                    'employee.shared.secure-viewer',
                    $share->id
                );

        } catch (\Throwable $e) {

            logger()->error(
                'Received .csafe open failed: ' .
                $e->getMessage()
            );

            return back()
                ->withInput()
                ->with(
                    'error',
                    'CyberShield could not validate and open the received .csafe file.'
                );
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Resend / Generate New One-Time Access Key
    |--------------------------------------------------------------------------
    */
    public function resendAccessKey($id)
    {
        $share = FileShare::with('file')->findOrFail($id);

        $error = $this->validateSharePeriod($share);

        if ($error) {
            return $error;
        }

        if ($share->key_used_at) {
            return back()->with(
                'success',
                'This access is already unlocked. A new key is not required.'
            );
        }

        $employee = User::findOrFail($share->shared_user_id);
        $file = $share->file;

        if (!$file) {
            return back()->with(
                'error',
                'The protected file could not be found.'
            );
        }

        $rawKey = strtoupper(bin2hex(random_bytes(6)));

        $oneTimeKey =
            'CS-' .
            substr($rawKey, 0, 4) . '-' .
            substr($rawKey, 4, 4) . '-' .
            substr($rawKey, 8, 4);

        try {
            DB::transaction(function () use (
                $share,
                $employee,
                $file,
                $oneTimeKey
            ) {
                FileShare::where('id', $share->id)->update([
                    'one_time_key_hash' => Hash::make($oneTimeKey),
                    'key_attempted_at' => null,
                    'key_used_at' => null,
                ]);

                $share->refresh();

                Mail::to($employee->email)->send(
                    new FileAccessOneTimeKeyMail(
                        $employee,
                        $file,
                        $share,
                        $oneTimeKey
                    )
                );
            });

        } catch (\Throwable $e) {
            logger()->error(
                'CyberShield access key resend failed: ' .
                $e->getMessage()
            );

            return back()->with(
                'error',
                'The new access key could not be sent. Your previous key remains unchanged. Please check the mail configuration and try again.'
            );
        }

        return back()->with(
            'success',
            'A new one-time access key was generated and sent to your registered email address. The previous key is now invalid.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Confidential Download Protection
    |--------------------------------------------------------------------------
    */
    private function isConfidentialShare(
        FileShare $share
    ): bool {
        return
            $share->file &&
            strtolower(
                (string) $share->file->classification
            ) === 'confidential';
    }


    private function rejectConfidentialDownload(
        FileShare $share
    ) {
        if (!$this->isConfidentialShare($share)) {
            return null;
        }

        return redirect()
            ->route('employee.shared')
            ->with(
                'error',
                'Confidential files are View Only and cannot be downloaded.'
            );
    }


    private function validateSharePeriod(
        FileShare $share
    ) {
        if (
            $share->shared_user_id !=
            Auth::id()
        ) {
            abort(403);
        }

        if ($share->status !== 'active') {
            return redirect()
                ->route('employee.shared')
                ->with(
                    'error',
                    'This sharing permission is no longer active.'
                );
        }

        if (
            $share->start_date &&
            now()->lt(
                $share->start_date
            )
        ) {
            return redirect()
                ->route('employee.shared')
                ->with(
                    'error',
                    'Your approved access period has not started yet.'
                );
        }

        if (
            $share->expiry_date &&
            now()->gt(
                $share->expiry_date
            )
        ) {
            $share->update([
                'status' => 'expired'
            ]);

            return redirect()
                ->route('employee.shared')
                ->with(
                    'error',
                    'Sharing permission has expired.'
                );
        }

        return null;
    }


    /*
    |--------------------------------------------------------------------------
    | Serve Shared File Securely
    |--------------------------------------------------------------------------
    |
    | VIEW:
    | - CyberShield decrypts the protected document in memory.
    | - The decrypted content is shown inline to the approved employee.
    |
    | DOWNLOAD:
    | - CyberShield NEVER returns the plaintext original.
    | - The already-encrypted stored payload is wrapped inside a
    |   .csafe package.
    | - The real AES file key remains protected in Laravel/MySQL.
    | - Forwarding the downloaded package through WhatsApp/email does not
    |   make the original document readable outside CyberShield.
    |
    */
    private function serveSharedFile(
        FileShare $share,
        string $action
    ) {
        if ($action !== $share->permission) {

            $message =
                $share->permission === 'download'
                    ? 'You have Download Only permission for this file.'
                    : 'You have View Only permission for this file.';

            return redirect()
                ->route('employee.shared')
                ->with(
                    'error',
                    $message
                );
        }

        $file = $share->file;

        if (!$file) {
            return redirect()
                ->route('employee.shared')
                ->with(
                    'error',
                    'The requested file could not be found.'
                );
        }

        if (
            empty($file->file_path) ||
            !Storage::exists(
                $file->file_path
            )
        ) {
            return redirect()
                ->route('employee.shared')
                ->with(
                    'error',
                    'The protected file could not be found.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | DOWNLOAD = ENCRYPTED CYBERSHIELD PACKAGE
        |--------------------------------------------------------------------------
        */
        if ($action === 'download') {

            if (!$file->is_encrypted) {
                return redirect()
                    ->route('employee.shared')
                    ->with(
                        'error',
                        'For security reasons, only encrypted protected files can be downloaded through approved shared access.'
                    );
            }

            if (empty($file->encryption_key)) {
                return redirect()
                    ->route('employee.shared')
                    ->with(
                        'error',
                        'The protected encryption key record for this file is missing.'
                    );
            }

            try {
                $encryptedPayload = Storage::get(
                    $file->file_path
                );

                $package = [
                    'format' =>
                        'CYBERSHIELD_CSAFE_PACKAGE',

                    'version' =>
                        1,

                    'share_id' =>
                        $share->id,

                    'file_id' =>
                        $file->id,

                    'original_file_name' =>
                        $file->file_name,

                    'classification' =>
                        $file->classification,

                    'encrypted' =>
                        true,

                    'generated_at' =>
                        now()->toIso8601String(),

                    'notice' =>
                        'Protected CyberShield package. The original document is encrypted and cannot be opened as plaintext outside an authorized CyberShield session.',

                    'payload_encoding' =>
                        'base64',

                    'encrypted_payload' =>
                        base64_encode(
                            $encryptedPayload
                        ),
                ];

                $packageJson = json_encode(
                    $package,
                    JSON_PRETTY_PRINT |
                    JSON_UNESCAPED_SLASHES
                );

                if ($packageJson === false) {
                    throw new \RuntimeException(
                        'Unable to build CyberShield encrypted package.'
                    );
                }

                $safeOriginalName =
                    preg_replace(
                        '/[^A-Za-z0-9._-]/',
                        '_',
                        $file->file_name
                    );

                $downloadName =
                    $safeOriginalName .
                    '.csafe';

                return response(
                    $packageJson
                )
                    ->header(
                        'Content-Type',
                        'application/octet-stream'
                    )
                    ->header(
                        'Content-Disposition',
                        'attachment; filename="' .
                        $downloadName .
                        '"'
                    )
                    ->header(
                        'Cache-Control',
                        'no-store, no-cache, must-revalidate, max-age=0'
                    )
                    ->header(
                        'Pragma',
                        'no-cache'
                    );

            } catch (\Throwable $e) {

                logger()->error(
                    'CyberShield encrypted package download failed: ' .
                    $e->getMessage()
                );

                return redirect()
                    ->route('employee.shared')
                    ->with(
                        'error',
                        'The encrypted CyberShield package could not be created.'
                    );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | VIEW = DECRYPT ONLY INSIDE CYBERSHIELD
        |--------------------------------------------------------------------------
        */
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

                $encryptionService =
                    new EncryptionService();

                $encodedKey =
                    Crypt::decryptString(
                        $file->encryption_key
                    );

                $binaryKey =
                    $encryptionService->decodeKey(
                        $encodedKey
                    );

                $content =
                    $encryptionService->decrypt(
                        $storedContent,
                        $binaryKey
                    );

            } else {

                $content =
                    $storedContent;
            }

        } catch (\Throwable $e) {

            logger()->error(
                'Shared file view decryption failed: ' .
                $e->getMessage()
            );

            return redirect()
                ->route('employee.shared')
                ->with(
                    'error',
                    'The file could not be decrypted for secure viewing.'
                );
        }

        $extension =
            strtolower(
                pathinfo(
                    $file->file_name,
                    PATHINFO_EXTENSION
                )
            );

        /*
        |--------------------------------------------------------------------------
        | VIEW ONLY = PROTECTED VIEWER, NEVER NORMAL BROWSER DOWNLOAD
        |--------------------------------------------------------------------------
        |
        | A browser cannot render DOCX/XLSX/etc. directly. Previously, returning
        | those files with Content-Disposition:inline caused Chrome to download
        | them automatically.
        |
        | View Only must never expose the original file as a normal download.
        | CyberShield therefore converts supported formats to temporary PDF bytes
        | and opens those bytes in the Protected Viewer.
        */
        if ($action === 'view') {

            try {

                $viewerPdfContent =
                    $this->convertProtectedViewToPdf(
                        $file,
                        $content
                    );

            } catch (\Throwable $e) {

                logger()->error(
                    'Protected Viewer conversion failed: ' .
                    $e->getMessage()
                );

                return redirect()
                    ->route('employee.shared')
                    ->with(
                        'error',
                        'CyberShield could not prepare this file for protected viewing.'
                    );
            }

            if ($viewerPdfContent === null) {

                return redirect()
                    ->route('employee.shared')
                    ->with(
                        'error',
                        'Protected Viewer does not currently support this file format. The original file was not downloaded.'
                    );
            }

            $viewerPath =
                'secure_viewer/' .
                Auth::id() .
                '/share_' .
                $share->id .
                '_' .
                bin2hex(random_bytes(8)) .
                '.pdf';

            Storage::disk('local')->put(
                $viewerPath,
                $viewerPdfContent
            );

            $oldViewerPath =
                session('secure_viewer_path');

            if (
                $oldViewerPath &&
                $oldViewerPath !== $viewerPath &&
                Storage::disk('local')->exists(
                    $oldViewerPath
                )
            ) {
                Storage::disk('local')->delete(
                    $oldViewerPath
                );
            }

            session([
                'secure_viewer_path' =>
                    $viewerPath,

                'secure_viewer_share_id' =>
                    $share->id,

                'secure_viewer_expires_at' =>
                    $share->expiry_date
                        ? Carbon::parse(
                            $share->expiry_date
                        )->timestamp
                        : now()->addMinutes(30)->timestamp,
            ]);

            return redirect()->route(
                'employee.shared.secure-viewer',
                $share->id
            );
        }

        /*
        |--------------------------------------------------------------------------
        | No Plaintext Fallback
        |--------------------------------------------------------------------------
        |
        | Download permission uses the encrypted .csafe flow. We intentionally do
        | not return plaintext here.
        */
        return redirect()
            ->route('employee.shared')
            ->with(
                'error',
                'This protected action is not available.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Convert Protected View Content To PDF
    |--------------------------------------------------------------------------
    |
    | The returned bytes are temporary viewing bytes only. They are stored on the
    | local disk for the authenticated Protected Viewer session and are not exposed
    | as the original document.
    */
    private function convertProtectedViewToPdf(
        EmployeeFile $file,
        string $content
    ): ?string {
        $extension =
            strtolower(
                $file->file_type
                ?: pathinfo(
                    $file->file_name,
                    PATHINFO_EXTENSION
                )
            );

        /*
        | PDF can be displayed directly by the custom PDF.js Protected Viewer.
        */
        if ($extension === 'pdf') {
            return $content;
        }

        /*
        | DOCX -> HTML -> PDF
        */
        if ($extension === 'docx') {

            $tempBase =
                tempnam(
                    sys_get_temp_dir(),
                    'cybershield_view_docx_'
                );

            $tempDocx =
                $tempBase . '.docx';

            @unlink($tempBase);

            $tempHtml =
                tempnam(
                    sys_get_temp_dir(),
                    'cybershield_view_html_'
                );

            try {

                file_put_contents(
                    $tempDocx,
                    $content
                );

                $phpWord =
                    PhpWordIOFactory::load(
                        $tempDocx
                    );

                $writer =
                    PhpWordIOFactory::createWriter(
                        $phpWord,
                        'HTML'
                    );

                $writer->save(
                    $tempHtml
                );

                $html =
                    file_get_contents(
                        $tempHtml
                    ) ?: '';

                return Pdf::loadHTML(
                    $html
                )
                    ->setPaper('a4')
                    ->output();

            } finally {

                @unlink($tempDocx);
                @unlink($tempHtml);

            }
        }

        /*
        | XLS / XLSX -> HTML -> PDF
        */
        if (
            in_array(
                $extension,
                ['xls', 'xlsx'],
                true
            )
        ) {

            $tempBase =
                tempnam(
                    sys_get_temp_dir(),
                    'cybershield_view_sheet_'
                );

            $tempSheet =
                $tempBase . '.' .
                $extension;

            @unlink($tempBase);

            $tempHtml =
                tempnam(
                    sys_get_temp_dir(),
                    'cybershield_view_sheet_html_'
                );

            try {

                file_put_contents(
                    $tempSheet,
                    $content
                );

                $spreadsheet =
                    SpreadsheetIOFactory::load(
                        $tempSheet
                    );

                $writer =
                    new SpreadsheetHtmlWriter(
                        $spreadsheet
                    );

                $writer->save(
                    $tempHtml
                );

                $html =
                    file_get_contents(
                        $tempHtml
                    ) ?: '';

                return Pdf::loadHTML(
                    $html
                )
                    ->setPaper(
                        'a4',
                        'landscape'
                    )
                    ->output();

            } finally {

                @unlink($tempSheet);
                @unlink($tempHtml);

            }
        }

        /*
        | TXT -> PDF
        */
        if ($extension === 'txt') {

            $html =
                '<!doctype html>' .
                '<html><head>' .
                '<meta charset="UTF-8">' .
                '<style>' .
                'body{font-family:DejaVu Sans,sans-serif;font-size:12px;line-height:1.5;}' .
                'pre{white-space:pre-wrap;word-wrap:break-word;}' .
                '</style>' .
                '</head><body><pre>' .
                e($content) .
                '</pre></body></html>';

            return Pdf::loadHTML(
                $html
            )
                ->setPaper('a4')
                ->output();
        }

        /*
        | Common images -> PDF
        */
        if (
            in_array(
                $extension,
                [
                    'png',
                    'jpg',
                    'jpeg',
                    'gif',
                    'webp',
                ],
                true
            )
        ) {

            $mime =
                $this->getMimeType(
                    $file->file_name
                );

            $base64 =
                base64_encode(
                    $content
                );

            $html =
                '<!doctype html>' .
                '<html><head>' .
                '<meta charset="UTF-8">' .
                '<style>' .
                'html,body{margin:0;padding:0;text-align:center;}' .
                'img{max-width:100%;height:auto;}' .
                '</style>' .
                '</head><body>' .
                '<img src="data:' .
                e($mime) .
                ';base64,' .
                $base64 .
                '">' .
                '</body></html>';

            return Pdf::loadHTML(
                $html
            )
                ->setPaper('a4')
                ->output();
        }

        /*
        | DOC / PPT / PPTX and other unsupported formats are blocked instead of
        | being returned to the browser, because View Only must never become an
        | accidental download.
        */
        return null;
    }


    /*
    |--------------------------------------------------------------------------
    | Original File MIME Type
    |--------------------------------------------------------------------------
    */
    private function getMimeType(
        string $fileName
    ): string {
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

            'csv' =>
                'text/csv',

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
        ];

        return $mimeTypes[$extension]
            ?? 'application/octet-stream';
    }
}
