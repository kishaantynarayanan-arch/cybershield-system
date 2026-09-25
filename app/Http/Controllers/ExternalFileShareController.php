<?php

namespace App\Http\Controllers;

use App\Mail\ExternalShareKeyMail;
use App\Models\EmployeeFile;
use App\Models\ExternalFileShare;
use App\Models\FileShare;
use App\Services\EncryptionService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory as SpreadsheetIOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Html as SpreadsheetHtmlWriter;
use PhpOffice\PhpWord\IOFactory as PhpWordIOFactory;

class ExternalFileShareController extends Controller
{
public function generate($id)
{
    $share = FileShare::with('file')->findOrFail($id);

    if ((int) $share->shared_user_id !== (int) Auth::id()) {
        abort(403);
    }

    if ($share->status !== 'active') {
        return back()->with('error', 'This access permission is no longer active.');
    }

    if ($share->start_date && now()->lt(Carbon::parse($share->start_date))) {
        return back()->with('error', 'Your approved access period has not started yet.');
    }

    if ($share->expiry_date && now()->gt(Carbon::parse($share->expiry_date))) {
        return back()->with('error', 'Your approved access period has expired.');
    }

    $file = $share->file;

    if (
        !$file ||
        $share->permission !== 'download' ||
        strtolower((string) $file->classification) !== 'internal'
    ) {
        return back()->with(
            'error',
            'External sharing is available only for Internal files with Download Only permission.'
        );
    }

    if ((int) session('secure_viewer_share_id') !== (int) $share->id) {
        return back()->with(
            'error',
            'Open this file successfully in Protected Viewer before creating an external share package.'
        );
    }

    $shareExpiry = $share->expiry_date
        ? Carbon::parse($share->expiry_date)
        : now()->addHours(24);

    $maximumExternalExpiry = now()->addHours(24);

    $expiresAt = $shareExpiry->lt($maximumExternalExpiry)
        ? $shareExpiry
        : $maximumExternalExpiry;

    // Only one current external share for this FileShare.
    ExternalFileShare::where('file_share_id', $share->id)
        ->whereNull('revoked_at')
        ->update(['revoked_at' => now()]);

    // 128-bit random external key (required because the package can be attacked offline).
    $raw = strtoupper(bin2hex(random_bytes(16)));
    $shareKey = 'CS-EXT-' . implode('-', str_split($raw, 4));

    $externalShare = ExternalFileShare::create([
        'file_share_id' => $share->id,
        'created_by' => Auth::id(),
        'share_key_hash' => Hash::make($shareKey),
        'expires_at' => $expiresAt,
    ]);

    try {
        // Read the server-protected file and decrypt it only in memory.
        if (
            empty($file->file_path) ||
            !Storage::exists($file->file_path)
        ) {
            throw new \RuntimeException('Protected file is unavailable.');
        }

        $storedContent = Storage::get($file->file_path);

        $plainContent = $this->decryptProtectedEmployeeContent(
            $file,
            $storedContent
        );

        // Create an OFFLINE external package.
        // The external key is NEVER stored inside the package.
        $salt = random_bytes(16);
        $iv = random_bytes(12);
        $iterations = 250000;
        $aad = 'CYBERSHIELD_EXTERNAL_V2';

        $derivedKey = hash_pbkdf2(
            'sha256',
            $shareKey,
            $salt,
            $iterations,
            32,
            true
        );

        $tag = '';

        $ciphertext = openssl_encrypt(
            $plainContent,
            'aes-256-gcm',
            $derivedKey,
            OPENSSL_RAW_DATA,
            $iv,
            $tag,
            $aad,
            16
        );

        if ($ciphertext === false) {
            throw new \RuntimeException(
                'Could not create the offline encrypted package.'
            );
        }

        $package = [
            'format' => 'CYBERSHIELD_EXTERNAL_OFFLINE_PACKAGE',
            'version' => 2,
            'share_id' => $share->id,
            'file_id' => $file->id,
            'original_file_name' => $file->file_name,
            'classification' => strtolower((string) $file->classification),
            'generated_at' => now()->toIso8601String(),
            'expires_at' => $expiresAt->toIso8601String(),

            'encryption' => 'AES-256-GCM',
            'kdf' => 'PBKDF2-HMAC-SHA256',
            'iterations' => $iterations,

            'salt' => base64_encode($salt),
            'iv' => base64_encode($iv),
            'tag' => base64_encode($tag),
            'aad' => base64_encode($aad),
            'encrypted_payload' => base64_encode($ciphertext),

            'notice' =>
                'Open this file only with CyberShield External Viewer and the separate External Decryption Key.',
        ];

        $packageJson = json_encode(
            $package,
            JSON_PRETTY_PRINT |
            JSON_UNESCAPED_SLASHES |
            JSON_THROW_ON_ERROR
        );

        // Email the real key to the logged-in employee.
        $sender = Auth::user();

        Mail::to($sender->email)->send(
            new ExternalShareKeyMail(
                $sender,
                $file,
                $externalShare,
                $shareKey,
                route('external.share.form')
            )
        );

        $safeBaseName = preg_replace(
            '/[^A-Za-z0-9._-]+/',
            '_',
            pathinfo($file->file_name, PATHINFO_FILENAME)
        );

        $downloadName =
            $safeBaseName .
            '_EXTERNAL_' .
            $externalShare->id .
            '.csafe';

        return response(
            $packageJson,
            200,
            [
                'Content-Type' => 'application/octet-stream',
                'Content-Disposition' =>
                    'attachment; filename="' . $downloadName . '"',
                'Cache-Control' =>
                    'no-store, no-cache, must-revalidate, max-age=0',
                'Pragma' => 'no-cache',
            ]
        );

    } catch (\Throwable $e) {
        $externalShare->update([
            'revoked_at' => now(),
        ]);

        logger()->error(
            'Offline external package generation failed: ' .
            $e->getMessage()
        );

        return back()->with(
            'error',
            'CyberShield could not create the external package or send its key. No active external share was created.'
        );
    }
}


    public function form()
    {
        return view(
            'external.unlock'
        );
    }


    public function unlock(Request $request)
    {
        $request->validate([
            'csafe_file' => 'required|file|max:51200',
            'share_key' => 'required|string|max:120',
        ]);

        $uploadedName = strtolower(
            $request
                ->file('csafe_file')
                ->getClientOriginalName()
        );

        if (!str_ends_with($uploadedName, '.csafe')) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Please select a valid CyberShield .csafe file.'
                );
        }

        try {
            $packageJson = $request
                ->file('csafe_file')
                ->get();

            $package = json_decode(
                $packageJson,
                true
            );

            if (
                !is_array($package) ||
                ($package['format'] ?? null) !==
                    'CYBERSHIELD_CSAFE_PACKAGE' ||
                (int) ($package['version'] ?? 0) !== 1 ||
                empty($package['share_id']) ||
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

            $sourceShare = FileShare::with('file')
                ->find(
                    (int) $package['share_id']
                );

            if (!$sourceShare) {
                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'This external share is no longer available.'
                    );
            }

            $file = $sourceShare->file;

            if (
                !$file ||
                (int) $file->id !==
                    (int) $package['file_id'] ||
                strtolower((string) $file->classification) !==
                    'internal' ||
                $sourceShare->permission !== 'download' ||
                $sourceShare->status !== 'active'
            ) {
                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'This file is not eligible for external sharing.'
                    );
            }

            if (
                $sourceShare->start_date &&
                now()->lt(
                    Carbon::parse(
                        $sourceShare->start_date
                    )
                )
            ) {
                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'The source CyberShield access period has not started.'
                    );
            }

            if (
                $sourceShare->expiry_date &&
                now()->gt(
                    Carbon::parse(
                        $sourceShare->expiry_date
                    )
                )
            ) {
                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'The source CyberShield access period has expired.'
                    );
            }

            $externalShares =
                ExternalFileShare::where(
                    'file_share_id',
                    $sourceShare->id
                )
                    ->whereNull('revoked_at')
                    ->where(
                        'expires_at',
                        '>',
                        now()
                    )
                    ->latest()
                    ->get();

            $matched = $externalShares->first(
                function (
                    ExternalFileShare $item
                ) use ($request) {
                    return Hash::check(
                        trim($request->share_key),
                        $item->share_key_hash
                    );
                }
            );

            if (!$matched) {
                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'Invalid or expired External Share Key.'
                    );
            }

            if (
                empty($file->file_path) ||
                !Storage::exists($file->file_path) ||
                !$file->is_encrypted
            ) {
                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'The protected file is unavailable.'
                    );
            }

            if (
                isset($package['original_file_name']) &&
                $package['original_file_name'] !==
                    $file->file_name
            ) {
                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'The uploaded package does not match the shared file.'
                    );
            }

            $uploadedEncryptedPayload = base64_decode(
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
                        'The uploaded .csafe file does not match the protected CyberShield file.'
                    );
            }

            $decryptedContent =
                $this->decryptProtectedEmployeeContent(
                    $file,
                    $uploadedEncryptedPayload
                );

            $viewerPdfContent =
                $this->convertProtectedViewToPdf(
                    $file,
                    $decryptedContent
                );

            if ($viewerPdfContent === null) {
                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'Protected Viewer does not currently support this file format. The original file was not exposed.'
                    );
            }

            $viewerPath =
                'external_viewer/' .
                session()->getId() .
                '/external_' .
                $matched->id .
                '_' .
                bin2hex(random_bytes(8)) .
                '.pdf';

            Storage::disk('local')->put(
                $viewerPath,
                $viewerPdfContent
            );

            $oldPath =
                session('external_viewer_path');

            if (
                $oldPath &&
                $oldPath !== $viewerPath &&
                Storage::disk('local')
                    ->exists($oldPath)
            ) {
                Storage::disk('local')
                    ->delete($oldPath);
            }

            $matched->update([
                'last_verified_at' => now(),
            ]);

            session([
                'external_viewer_path' =>
                    $viewerPath,

                'external_share_verified_id' =>
                    $matched->id,

                'external_viewer_expires_at' =>
                    $matched
                        ->expires_at
                        ->timestamp,
            ]);

            return redirect()
                ->route(
                    'external.share.viewer',
                    $matched->id
                );
        } catch (\Throwable $e) {
            logger()->error(
                'External .csafe unlock failed: ' .
                $e->getMessage()
            );

            return back()
                ->withInput()
                ->with(
                    'error',
                    'CyberShield could not validate and open this external .csafe file.'
                );
        }
    }


    public function viewer($id)
    {
        $externalShare =
            ExternalFileShare::with(
                'sourceShare.file'
            )->findOrFail($id);

        $error =
            $this->validateExternalViewer(
                $externalShare
            );

        if ($error) {
            return $error;
        }

        $file =
            $externalShare
                ->sourceShare
                ->file;

        return view(
            'external.viewer',
            compact(
                'externalShare',
                'file'
            )
        );
    }


    public function stream($id)
    {
        $externalShare =
            ExternalFileShare::with(
                'sourceShare.file'
            )->findOrFail($id);

        $error =
            $this->validateExternalViewer(
                $externalShare
            );

        if ($error) {
            return $error;
        }

        $path =
            session(
                'external_viewer_path'
            );

        if (
            !$path ||
            !Storage::disk('local')
                ->exists($path)
        ) {
            abort(404);
        }

        $content =
            Storage::disk('local')
                ->get($path);

        return response(
            $content,
            200,
            [
                'Content-Type' =>
                    'application/pdf',

                'Content-Disposition' =>
                    'inline; filename="cybershield-external-protected.pdf"',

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


    private function validateExternalViewer(
        ExternalFileShare $externalShare
    ) {
        if (
            (int) session(
                'external_share_verified_id'
            ) !==
            (int) $externalShare->id
        ) {
            abort(403);
        }

        if (
            $externalShare->revoked_at ||
            now()->gt(
                $externalShare->expires_at
            )
        ) {
            $this->clearExternalViewer();

            return redirect()
                ->route(
                    'external.share.form'
                )
                ->with(
                    'error',
                    'This external sharing session has expired.'
                );
        }

        $sourceShare =
            $externalShare->sourceShare;

        if (
            !$sourceShare ||
            $sourceShare->status !== 'active' ||
            $sourceShare->permission !== 'download' ||
            !$sourceShare->file ||
            strtolower(
                (string)
                    $sourceShare
                        ->file
                        ->classification
            ) !== 'internal'
        ) {
            $this->clearExternalViewer();

            return redirect()
                ->route(
                    'external.share.form'
                )
                ->with(
                    'error',
                    'This external sharing permission is no longer valid.'
                );
        }

        if (
            $sourceShare->expiry_date &&
            now()->gt(
                Carbon::parse(
                    $sourceShare->expiry_date
                )
            )
        ) {
            $this->clearExternalViewer();

            return redirect()
                ->route(
                    'external.share.form'
                )
                ->with(
                    'error',
                    'The source CyberShield access period has expired.'
                );
        }

        $viewerExpiry =
            (int) session(
                'external_viewer_expires_at',
                0
            );

        if (
            $viewerExpiry > 0 &&
            now()->timestamp > $viewerExpiry
        ) {
            $this->clearExternalViewer();

            return redirect()
                ->route(
                    'external.share.form'
                )
                ->with(
                    'error',
                    'This external Protected Viewer session has expired.'
                );
        }

        return null;
    }


    private function clearExternalViewer(): void
    {
        $path =
            session(
                'external_viewer_path'
            );

        if (
            $path &&
            Storage::disk('local')
                ->exists($path)
        ) {
            Storage::disk('local')
                ->delete($path);
        }

        session()->forget([
            'external_viewer_path',
            'external_share_verified_id',
            'external_viewer_expires_at',
        ]);
    }


    private function decryptProtectedEmployeeContent(
        EmployeeFile $file,
        string $storedContent
    ): string {
        if (!$file->is_encrypted) {
            return $storedContent;
        }

        $payload = $storedContent;
        $legacyEncodedKey = null;

        $json = json_decode(
            $storedContent,
            true
        );

        if (is_array($json)) {
            if (
                isset($json['container']) &&
                is_string($json['container'])
            ) {
                $decoded = base64_decode(
                    $json['container'],
                    true
                );

                if ($decoded !== false) {
                    $payload = $decoded;
                }

                if (
                    isset($json['key']) &&
                    is_string($json['key'])
                ) {
                    $legacyEncodedKey =
                        $json['key'];
                }
            } elseif (
                isset($json['encrypted_payload']) &&
                is_string(
                    $json['encrypted_payload']
                )
            ) {
                $decoded = base64_decode(
                    $json['encrypted_payload'],
                    true
                );

                if ($decoded !== false) {
                    $payload = $decoded;
                }
            }
        }

        $encryptionService =
            new EncryptionService();

        if (!empty($file->encryption_key)) {
            try {
                $encodedKey =
                    Crypt::decryptString(
                        $file->encryption_key
                    );

                $binaryKey =
                    $encryptionService
                        ->decodeKey(
                            $encodedKey
                        );

                return $encryptionService
                    ->decrypt(
                        $payload,
                        $binaryKey
                    );
            } catch (\Throwable $e) {
                logger()->warning(
                    'External share current-key decryption failed.',
                    [
                        'file_id' => $file->id,
                        'error' => $e->getMessage(),
                    ]
                );
            }
        }

        if ($legacyEncodedKey) {
            $binaryKey =
                $encryptionService
                    ->decodeKey(
                        $legacyEncodedKey
                    );

            return $encryptionService
                ->decrypt(
                    $payload,
                    $binaryKey
                );
        }

        if (
            $this->contentMatchesOriginalFileType(
                $file->file_name,
                $storedContent
            )
        ) {
            return $storedContent;
        }

        throw new \RuntimeException(
            'Protected content could not be decrypted.'
        );
    }


    private function contentMatchesOriginalFileType(
        string $fileName,
        string $content
    ): bool {
        $extension =
            strtolower(
                pathinfo(
                    $fileName,
                    PATHINFO_EXTENSION
                )
            );

        if ($content === '') {
            return false;
        }

        return match ($extension) {
            'pdf' =>
                str_starts_with(
                    $content,
                    '%PDF-'
                ),

            'docx', 'xlsx', 'pptx' =>
                str_starts_with(
                    $content,
                    "PK\x03\x04"
                ) ||
                str_starts_with(
                    $content,
                    "PK\x05\x06"
                ) ||
                str_starts_with(
                    $content,
                    "PK\x07\x08"
                ),

            'png' =>
                str_starts_with(
                    $content,
                    "\x89PNG\r\n\x1A\n"
                ),

            'jpg', 'jpeg' =>
                str_starts_with(
                    $content,
                    "\xFF\xD8\xFF"
                ),

            'gif' =>
                str_starts_with(
                    $content,
                    'GIF87a'
                ) ||
                str_starts_with(
                    $content,
                    'GIF89a'
                ),

            'webp' =>
                strlen($content) >= 12 &&
                substr(
                    $content,
                    0,
                    4
                ) === 'RIFF' &&
                substr(
                    $content,
                    8,
                    4
                ) === 'WEBP',

            'txt' =>
                !str_contains(
                    $content,
                    "\0"
                ) &&
                preg_match(
                    '//u',
                    $content
                ) === 1,

            default =>
                false,
        };
    }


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

        if ($extension === 'pdf') {
            return $content;
        }

        if ($extension === 'docx') {
            $tempBase =
                tempnam(
                    sys_get_temp_dir(),
                    'cybershield_ext_docx_'
                );

            $tempDocx =
                $tempBase . '.docx';

            @unlink($tempBase);

            $tempHtml =
                tempnam(
                    sys_get_temp_dir(),
                    'cybershield_ext_html_'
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
                    'cybershield_ext_sheet_'
                );

            $tempSheet =
                $tempBase . '.' . $extension;

            @unlink($tempBase);

            $tempHtml =
                tempnam(
                    sys_get_temp_dir(),
                    'cybershield_ext_sheet_html_'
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
                base64_encode($content) .
                '">' .
                '</body></html>';

            return Pdf::loadHTML(
                $html
            )
                ->setPaper('a4')
                ->output();
        }

        return null;
    }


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

        return match ($extension) {
            'pdf' =>
                'application/pdf',

            'doc', 'docx' =>
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',

            'xls', 'xlsx' =>
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',

            'png' =>
                'image/png',

            'jpg', 'jpeg' =>
                'image/jpeg',

            'gif' =>
                'image/gif',

            'webp' =>
                'image/webp',

            'txt' =>
                'text/plain',

            default =>
                'application/octet-stream',
        };
    }
}

