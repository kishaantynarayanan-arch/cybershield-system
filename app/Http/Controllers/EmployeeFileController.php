<?php







namespace App\Http\Controllers;







use App\Models\EmployeeFile;



use App\Models\SecurityAlert;



use App\Models\AuditLog;



use App\Models\Notification;



use App\Models\User;



use App\Models\AdminSetting;



use App\Services\EncryptionService;



use App\Services\FirebasePushService;



use App\Services\UserBehaviorService;







use Illuminate\Http\Request;



use Illuminate\Support\Facades\Auth;



use Illuminate\Support\Facades\Http;



use Illuminate\Support\Facades\Storage;

use Illuminate\Support\Facades\Crypt;







use Smalot\PdfParser\Parser as PdfParser;



use PhpOffice\PhpWord\IOFactory as WordIOFactory;



use PhpOffice\PhpSpreadsheet\IOFactory as ExcelIOFactory;



use ZipArchive;







class EmployeeFileController extends Controller



{



    /*



    |--------------------------------------------------------------------------



    | DISPLAY EMPLOYEE FILES



    |--------------------------------------------------------------------------



    */







    public function index(Request $request)



    {



        $employee = Auth::user();







        /*



        |--------------------------------------------------------------------------



        | FILE TO HIGHLIGHT FROM NOTIFICATION



        |--------------------------------------------------------------------------



        */







        $highlightedFileId = $request->query('file_id');







        /*



        |--------------------------------------------------------------------------



        | PAGINATION



        |--------------------------------------------------------------------------



        */







        $perPage = 5;







        $fileQuery = EmployeeFile::where(



            'user_id',



            $employee->id



        )->latest();







        /*



        |--------------------------------------------------------------------------



        | FIND PAGE CONTAINING NOTIFICATION FILE



        |--------------------------------------------------------------------------



        */







        $page = $request->query('page', 1);







        if ($highlightedFileId) {







            $allFileIds = EmployeeFile::where(



                'user_id',



                $employee->id



            )



                ->latest()



                ->pluck('id')



                ->values();







            $filePosition = $allFileIds->search(



                (int) $highlightedFileId



            );







            if ($filePosition !== false) {







                $page = floor(



                    $filePosition / $perPage



                ) + 1;



            }



        }







        /*



        |--------------------------------------------------------------------------



        | GET PAGINATED FILES



        |--------------------------------------------------------------------------



        */







        $files = $fileQuery



            ->paginate(



                $perPage,



                ['*'],



                'page',



                $page



            )



            ->withQueryString();







        /*



        |--------------------------------------------------------------------------



        | 200 MB STORAGE LIMIT



        |--------------------------------------------------------------------------



        */







        $storageLimit = 200 * 1024 * 1024;







        $usedStorage = 0;







        /*



        |--------------------------------------------------------------------------



        | CALCULATE STORAGE USED



        |--------------------------------------------------------------------------



        */







        $allFiles = EmployeeFile::where(



            'user_id',



            $employee->id



        )->get();







        foreach ($allFiles as $file) {







            if (



                $file->file_path &&



                Storage::exists($file->file_path)



            ) {







                $usedStorage += Storage::size(



                    $file->file_path



                );



            }



        }







        /*



        |--------------------------------------------------------------------------



        | REMAINING STORAGE



        |--------------------------------------------------------------------------



        */







        $remainingStorage = max(



            0,



            $storageLimit - $usedStorage



        );







        /*



        |--------------------------------------------------------------------------



        | STORAGE PERCENTAGE



        |--------------------------------------------------------------------------



        */







        $storagePercentage = $storageLimit > 0



            ? round(



                ($usedStorage / $storageLimit) * 100



            )



            : 0;







        /*



        |--------------------------------------------------------------------------



        | STORAGE COLOR



        |--------------------------------------------------------------------------



        */







        if ($storagePercentage <= 60) {







            $storageColor = 'bg-success';







        } elseif ($storagePercentage <= 85) {







            $storageColor = 'bg-warning';







        } else {







            $storageColor = 'bg-danger';



        }







        /*



        |--------------------------------------------------------------------------



        | RETURN VIEW



        |--------------------------------------------------------------------------



        */







        return view(



            'employee.files',



            compact(



                'files',



                'storageLimit',



                'usedStorage',



                'remainingStorage',



                'storagePercentage',



                'storageColor',



                'highlightedFileId'



            )



        );



    }











    /*



    |--------------------------------------------------------------------------



    | EXTRACT DOCUMENT TEXT



    |--------------------------------------------------------------------------



    */







    private function extractDocumentText($uploadedFile)



    {



        $extension = strtolower(



            $uploadedFile->getClientOriginalExtension()



        );







        try {







            /*



            |--------------------------------------------------------------------------



            | TXT



            |--------------------------------------------------------------------------



            */







            if ($extension === 'txt') {







                $text = file_get_contents(



                    $uploadedFile->getRealPath()



                );







                return $text ?: '';



            }











            /*



            |--------------------------------------------------------------------------



            | PDF



            |--------------------------------------------------------------------------



            */







            if ($extension === 'pdf') {







                $parser = new PdfParser();







                $pdf = $parser->parseFile(



                    $uploadedFile->getRealPath()



                );







                return trim(



                    $pdf->getText()



                );



            }











            /*



            |--------------------------------------------------------------------------



            | DOCX



            |--------------------------------------------------------------------------



            */







            if ($extension === 'docx') {







                $phpWord = WordIOFactory::load(



                    $uploadedFile->getRealPath()



                );







                $text = '';







                $extractElements = function ($elements) use (



                    &$extractElements,



                    &$text



                ) {







                    foreach ($elements as $element) {







                        /*



                        |--------------------------------------------------------------------------



                        | Direct Text



                        |--------------------------------------------------------------------------



                        */







                        if (



                            method_exists(



                                $element,



                                'getText'



                            )



                        ) {







                            $value = $element->getText();







                            if (is_string($value)) {







                                $text .= $value . ' ';







                            } elseif (



                                is_object($value) &&



                                method_exists(



                                    $value,



                                    'getElements'



                                )



                            ) {







                                $extractElements(



                                    $value->getElements()



                                );



                            }



                        }











                        /*



                        |--------------------------------------------------------------------------



                        | Child Elements



                        |--------------------------------------------------------------------------



                        */







                        if (



                            method_exists(



                                $element,



                                'getElements'



                            )



                        ) {







                            $children =



                                $element->getElements();







                            if (



                                is_array($children) ||



                                $children instanceof \Traversable



                            ) {







                                $extractElements(



                                    $children



                                );



                            }



                        }



                    }



                };











                foreach (



                    $phpWord->getSections()



                    as $section



                ) {







                    $extractElements(



                        $section->getElements()



                    );



                }







                return trim($text);



            }











            /*



            |--------------------------------------------------------------------------



            | PPTX



            |--------------------------------------------------------------------------



            */







            if ($extension === 'pptx') {







                $zip = new ZipArchive();







                if (



                    $zip->open(



                        $uploadedFile->getRealPath()



                    ) === true



                ) {







                    $text = '';







                    for (



                        $i = 0;



                        $i < $zip->numFiles;



                        $i++



                    ) {







                        $entryName =



                            $zip->getNameIndex($i);







                        if (



                            $entryName !== false &&



                            preg_match(



                                '/^pp&#x74;****\\\\/****&#x73;lide&#x73;****\\\\/****&#x73;lid&#x65;****\d****+****\.****&#x78;ml$/i',



                                $entryName



                            )



                        ) {







                            $xml =



                                $zip->getFromIndex($i);







                            if ($xml !== false) {







                                $xml = preg_replace(



                                    '/<[^>]+>/',



                                    ' ',



                                    $xml



                                );







                                $xml = html_entity_decode(



                                    $xml,



                                    ENT_QUOTES | ENT_XML1,



                                    'UTF-8'



                                );







                                $text .=



                                    ' ' .



                                    $xml;



                            }



                        }



                    }







                    $zip->close();







                    return trim(



                        preg_replace(



                            '/****\s****+/',



                            ' ',



                            $text



                        )



                    );



                }







                return '';



            }











            /*



            |--------------------------------------------------------------------------



            | XLSX



            |--------------------------------------------------------------------------



            */







            if ($extension === 'xlsx') {







                $spreadsheet =



                    ExcelIOFactory::load(



                        $uploadedFile->getRealPath()



                    );







                $text = '';







                foreach (



                    $spreadsheet->getWorksheetIterator()



                    as $worksheet



                ) {







                    foreach (



                        $worksheet->getRowIterator()



                        as $row



                    ) {







                        foreach (



                            $row->getCellIterator()



                            as $cell



                        ) {







                            $value =



                                $cell->getValue();







                            if (



                                $value !== null &&



                                $value !== ''



                            ) {







                                $text .=



                                    (string) $value .



                                    ' ';



                            }



                        }



                    }



                }







                return trim($text);



            }











            /*



            |--------------------------------------------------------------------------



            | DOC



            |--------------------------------------------------------------------------



            */







            if ($extension === 'doc') {







                return '';



            }











            /*



            |--------------------------------------------------------------------------



            | XLS



            |--------------------------------------------------------------------------



            */







            if ($extension === 'xls') {







                return '';



            }











            /*



            |--------------------------------------------------------------------------



            | OTHER FILE TYPES



            |--------------------------------------------------------------------------



            */







            return '';







        } catch (\Throwable $e) {







            logger()->error(



                'Document text extraction failed: ' .



                $e->getMessage()



            );







            return '';



        }



    }











    /*



    |--------------------------------------------------------------------------



    | CLAMAV MALWARE SCAN



    |--------------------------------------------------------------------------



    */







    private function scanFileWithClamAv(string $filePath): array
    {
        /*
        |--------------------------------------------------------------------------
        | RESOLVE CLAMAV EXECUTABLE
        |--------------------------------------------------------------------------
        |
        | Windows local development:
        | C:\Program Files\ClamAV\clamscan.exe
        |
        | Railway / Linux:
        | /usr/bin/clamscan
        |
        | Railway variable:
        | CLAMAV_PATH=/usr/bin/clamscan
        |
        */

        $defaultClamAvPath =
            PHP_OS_FAMILY === 'Windows'
                ? 'C:\\Program Files\\ClamAV\\clamscan.exe'
                : '/usr/bin/clamscan';

        $clamAvPath = env(
            'CLAMAV_PATH',
            $defaultClamAvPath
        );

        /*
        |--------------------------------------------------------------------------
        | CHECK CLAMAV EXISTS
        |--------------------------------------------------------------------------
        */

        if (!is_file($clamAvPath)) {

            logger()->error(
                'CyberShield ClamAV executable was not found.',
                [
                    'configured_path' => $clamAvPath,
                    'os_family' => PHP_OS_FAMILY,
                ]
            );

            return [
                'status' => 'Error',
                'scanner' => 'ClamAV',
                'result' =>
                    'ClamAV executable was not found at: ' .
                    $clamAvPath,
                'detection' => null,
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | CHECK UPLOADED FILE EXISTS
        |--------------------------------------------------------------------------
        */

        if (!is_file($filePath)) {

            return [
                'status' => 'EndpointBlocked',
                'scanner' =>
                    PHP_OS_FAMILY === 'Windows'
                        ? 'Windows Security / Endpoint Protection'
                        : 'Endpoint Protection',
                'result' =>
                    'The uploaded file was no longer available before ClamAV could scan it.',
                'detection' =>
                    'File removed or quarantined by endpoint protection',
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | BUILD CLAMAV COMMAND
        |--------------------------------------------------------------------------
        */

        $command =
            escapeshellarg($clamAvPath) .
            ' --no-summary ' .
            escapeshellarg($filePath);

        $descriptors = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];

        /*
        |--------------------------------------------------------------------------
        | START CLAMAV PROCESS
        |--------------------------------------------------------------------------
        */

        $process = proc_open(
            $command,
            $descriptors,
            $pipes
        );

        if (!is_resource($process)) {

            logger()->error(
                'CyberShield could not start ClamAV.',
                [
                    'clamav_path' => $clamAvPath,
                    'file_path' => $filePath,
                    'os_family' => PHP_OS_FAMILY,
                ]
            );

            return [
                'status' => 'Error',
                'scanner' => 'ClamAV',
                'result' => 'Unable to start the ClamAV process.',
                'detection' => null,
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | CLOSE STDIN
        |--------------------------------------------------------------------------
        */

        if (isset($pipes[0]) && is_resource($pipes[0])) {
            fclose($pipes[0]);
        }

        /*
        |--------------------------------------------------------------------------
        | READ STDOUT / STDERR
        |--------------------------------------------------------------------------
        */

        $stdout = '';
        $stderr = '';

        if (isset($pipes[1]) && is_resource($pipes[1])) {
            $stdout = stream_get_contents($pipes[1]) ?: '';
            fclose($pipes[1]);
        }

        if (isset($pipes[2]) && is_resource($pipes[2])) {
            $stderr = stream_get_contents($pipes[2]) ?: '';
            fclose($pipes[2]);
        }

        /*
        |--------------------------------------------------------------------------
        | GET EXIT CODE
        |--------------------------------------------------------------------------
        */

        $exitCode = proc_close($process);

        $output = trim(
            $stdout .
            PHP_EOL .
            $stderr
        );

        logger()->info(
            'CyberShield ClamAV scan completed.',
            [
                'exit_code' => $exitCode,
                'clamav_path' => $clamAvPath,
                'os_family' => PHP_OS_FAMILY,
                'output' => $output,
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | EXIT CODE 0 = CLEAN
        |--------------------------------------------------------------------------
        */

        if ($exitCode === 0) {

            return [
                'status' => 'Clean',
                'scanner' => 'ClamAV',
                'result' =>
                    $output !== ''
                        ? $output
                        : 'No threats detected.',
                'detection' => null,
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | EXIT CODE 1 = MALWARE FOUND
        |--------------------------------------------------------------------------
        */

        if ($exitCode === 1) {

            $detection = null;

            if (
                preg_match(
                    '/:\s*(.+)\s+FOUND/i',
                    $output,
                    $matches
                )
            ) {
                $detection = trim($matches[1]);
            }

            return [
                'status' => 'Infected',
                'scanner' => 'ClamAV',
                'result' => $output,
                'detection' =>
                    $detection
                    ?? 'Malware detected by ClamAV',
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | CHECK WHETHER FILE DISAPPEARED
        |--------------------------------------------------------------------------
        */

        $fileDisappeared = !is_file($filePath);

        $endpointBlocked =
            $fileDisappeared
            || stripos($output, "Can't access file") !== false
            || stripos($output, "Can't open file") !== false
            || stripos($output, 'No such file or directory') !== false
            || preg_match('/(?:^|\\D)225(?:\\D|$)/', $output);

        /*
        |--------------------------------------------------------------------------
        | WINDOWS ENDPOINT PROTECTION
        |--------------------------------------------------------------------------
        */

        if (
            PHP_OS_FAMILY === 'Windows'
            && $endpointBlocked
        ) {

            return [
                'status' => 'EndpointBlocked',
                'scanner' =>
                    'Windows Security / Endpoint Protection',
                'result' =>
                    $output !== ''
                        ? $output
                        : 'The uploaded file was blocked or removed by endpoint protection.',
                'detection' =>
                    'File blocked or quarantined by endpoint protection',
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | LINUX FILE DISAPPEARED
        |--------------------------------------------------------------------------
        */

        if (
            PHP_OS_FAMILY !== 'Windows'
            && $fileDisappeared
        ) {

            return [
                'status' => 'EndpointBlocked',
                'scanner' => 'Endpoint Protection',
                'result' =>
                    $output !== ''
                        ? $output
                        : 'The uploaded file disappeared before the malware scan completed.',
                'detection' =>
                    'File removed before malware scan completed',
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | CLAMAV RUNTIME / DATABASE ERROR
        |--------------------------------------------------------------------------
        */

        logger()->error(
            'CyberShield ClamAV scan failed.',
            [
                'exit_code' => $exitCode,
                'output' => $output,
                'clamav_path' => $clamAvPath,
                'file_path' => $filePath,
                'os_family' => PHP_OS_FAMILY,
            ]
        );

        return [
            'status' => 'Error',
            'scanner' => 'ClamAV',
            'result' =>
                $output !== ''
                    ? $output
                    : 'ClamAV returned scan error code ' .
                        $exitCode .
                        '.',
            'detection' => null,
        ];
    }



    /*



    |--------------------------------------------------------------------------



    | UPLOAD FILE



    |--------------------------------------------------------------------------



    */







    public function store(Request $request)



{



    // Allow enough time for ClamAV + AI processing



    set_time_limit(120);



        /*



        |--------------------------------------------------------------------------



        | CHECK BLOCKED ACCOUNT



        |--------------------------------------------------------------------------



        */







        if (



            in_array(



                auth()->user()->status,



                [



                    'Blocked',



                    'Permanently Blocked'



                ],



                true



            )



        ) {







            Auth::logout();







            return redirect()



                ->route('login')



                ->withErrors([



                    'email' =>



                        'Your account has been permanently blocked by the administrator.'



                ]);



        }











        /*



        |--------------------------------------------------------------------------



        | VALIDATE FILE



        |--------------------------------------------------------------------------



        |



        | Maximum upload size = 5 MB



        |



        */







        $request->validate([



            'file' => 'required|file|max:5120',



        ]);







        $uploadedFile =



            $request->file('file');











        /*



        |--------------------------------------------------------------------------



        | ORIGINAL FILE NAME



        |--------------------------------------------------------------------------



        | Keep only the client filename before ClamAV.



        | MIME detection and file-size inspection are performed only after



        | ClamAV confirms that the uploaded file is clean.



        |--------------------------------------------------------------------------



        */







        $originalFileName =



            $uploadedFile->getClientOriginalName();


        /*
        |--------------------------------------------------------------------------
        | CAPTURE FILE SIZE BEFORE MALWARE SCAN
        |--------------------------------------------------------------------------
        |
        | Windows Security may quarantine/delete the PHP temporary upload while
        | ClamAV is scanning it. If that happens, calling getSize() afterwards
        | throws FileNotFoundException. Capture it now while the upload exists.
        |
        */

        try {
            $uploadedFileSize = (int) $uploadedFile->getSize();
        } catch (\Throwable $e) {
            $uploadedFileSize = 0;
        }











        /*



        |--------------------------------------------------------------------------



        | CLAMAV MALWARE SCAN



        |--------------------------------------------------------------------------



        | ClamAV must scan the uploaded file BEFORE:



        | - MIME detection



        | - reading the file content



        | - extracting document text



        | - sending the document to Python AI



        |--------------------------------------------------------------------------



        */







        $clamAvResult =



            $this->scanFileWithClamAv(



                $uploadedFile->getRealPath()



            );











/*



|--------------------------------------------------------------------------



| HANDLE CLAMAV SCANNER ERROR



|--------------------------------------------------------------------------



*/







if (



    $clamAvResult['status'] === 'Error'



) {







    AuditLog::create([







        'user_id' =>



            Auth::id(),







        'action' =>



            'ClamAV Scan Failed',







        'module' =>



            'Malware Protection',







        'description' =>



            'ClamAV could not scan uploaded file: ' .



            $originalFileName .



            ' | Result: ' .



            ($clamAvResult['result'] ?? 'Unknown'),







        'status' =>



            'Failed',







    ]);











    return redirect()



        ->back()



        ->with(



            'error',



            'The file could not be scanned for malware. The upload was blocked for security reasons.'



        );



}











/*



|--------------------------------------------------------------------------



| HANDLE MALWARE DETECTION



|--------------------------------------------------------------------------



| If ClamAV detects malware:



| - DO NOT extract document text



| - DO NOT send file to Python AI



| - DO NOT store it as a normal employee file



| - Record security event



| - Notify the employee



| - Stop the upload



|--------------------------------------------------------------------------



*/







if (
    in_array(
        $clamAvResult['status'],
        ['Infected', 'EndpointBlocked'],
        true
    )
) {
    $detection =
        $clamAvResult['detection']
        ?? 'Malware detected';

    app(UserBehaviorService::class)->record(
        Auth::user(),
        UserBehaviorService::MALWARE_DETECTED_UPLOAD,
        null,
        $uploadedFileSize,
        [
            'metadata' => [
                'file_name' => $originalFileName,
                'detection' => $detection,
            ],
        ]
    );

    $malwareAlert = SecurityAlert::create([
        'employee_id' => Auth::id(),
        'file_id' => null,
        'previous_ip' => Auth::user()->last_login_ip,
        'ip_address' => request()->ip(),
        'device' => request()->userAgent(),
        'alert_type' => 'Malicious File Detected',
        'description' =>
            (
                $clamAvResult['status'] === 'Infected'
                    ? 'ClamAV detected malware in uploaded file "'
                    : 'Endpoint protection blocked or quarantined uploaded file "'
            ) .
            $originalFileName .
            '". Detection: ' .
            $detection,
        'sensitivity_level' => 'High',
        'sensitivity_score' => 100,
        'status' => 'New',
    ]);

    AuditLog::create([
        'user_id' => Auth::id(),
        'action' => 'Block Malicious File',
        'module' => 'Malware Protection',
        'description' =>
            'Blocked high-risk file: ' .
            $originalFileName .
            ' | Scanner: ' .
            ($clamAvResult['scanner'] ?? 'Security Scanner') .
            ' | Detection: ' .
            $detection,
        'status' => 'Blocked',
    ]);

    Notification::create([
        'user_id' => Auth::id(),
        'file_id' => null,
        'title' => 'Malicious File Blocked',
        'message' =>
            'Your file "' .
            $originalFileName .
            '" was blocked by the security scanner. Detection: ' .
            $detection,
        'type' => 'danger',
    ]);

    $admins = User::where('role', 'admin')->get();

    foreach ($admins as $admin) {
        $notification = Notification::create([
            'user_id' => $admin->id,
            'file_id' => $malwareAlert->id,
            'title' => 'Malicious File Detected',
            'message' =>
                Auth::user()->name .
                ' attempted to upload "' .
                $originalFileName .
                '". Security detection: ' .
                $detection .
                '. Employee effective security risk is now High.',
            'type' => 'danger',
        ]);

        $adminSetting = AdminSetting::where(
            'user_id',
            $admin->id
        )->first();

        $pushEnabled =
            $adminSetting === null
            ||
            (bool) $adminSetting->security_alert_notification;

        if ($pushEnabled) {
            try {
                app(FirebasePushService::class)->sendToUser(
                    $admin,
                    $notification->title,
                    $notification->message,
                    [
                        'notification_id' => $notification->id,
                        'destination' => 'security_alerts',
                        'security_alert_id' => $malwareAlert->id,
                        'type' => $notification->type,
                    ]
                );
            } catch (\Throwable $e) {
                logger()->warning(
                    'CyberShield malware push notification could not be sent.',
                    [
                        'user_id' => $admin->id,
                        'notification_id' => $notification->id,
                        'security_alert_id' => $malwareAlert->id,
                        'message' => $e->getMessage(),
                    ]
                );
            }
        }
    }

    return redirect()
        ->back()
        ->with(
            'error',
            'Upload blocked. ClamAV detected malware in "' .
            $originalFileName .
            '". A High Risk security alert was sent to the Administrator.'
        );
}











        /*



        |--------------------------------------------------------------------------



        | FILE INFORMATION — ONLY AFTER CLAMAV CLEAN



        |--------------------------------------------------------------------------



        */







        $fileType =



            strtolower(



                $uploadedFile->getClientOriginalExtension()



            );







        $mimeType =



            $uploadedFile->getMimeType();







        $fileSizeMb =



            round(



                $uploadedFile->getSize() / 1024 / 1024,



                2



            );











        /*



        |--------------------------------------------------------------------------



        | READ ORIGINAL FILE



        |--------------------------------------------------------------------------



        */







        $fileContent =



            file_get_contents(



                $uploadedFile->getRealPath()



            );











        /*



        |--------------------------------------------------------------------------



        | EXTRACT DOCUMENT TEXT



        |--------------------------------------------------------------------------



        */







        $documentText =



            $this->extractDocumentText(



                $uploadedFile



            );











        /*



        |--------------------------------------------------------------------------



        | TEXT EXTRACTION INFORMATION



        |--------------------------------------------------------------------------



        */







        $textWasExtracted =



            trim($documentText) !== '';











        if (!$textWasExtracted) {







            $documentText =



                'Filename: ' .



                $originalFileName .



                "\n" .



                'File type: ' .



                $fileType .



                "\n" .



                'MIME type: ' .



                $mimeType .



                "\n" .



                'File size: ' .



                $fileSizeMb .



                ' MB' .



                "\n" .



                'Content extraction: Not available for this file type.';



        }











        /*



        |--------------------------------------------------------------------------



        | DEFAULT DOCUMENT AI FAIL-SAFE VALUES



        |--------------------------------------------------------------------------



        */







        $classification = null;



        $classificationConfidence = null;



        $sensitivityLevel = null;



        $sensitivityScore = null;



        $aiDescription =



            null;



        $aiRecommendation =



            null;











        /*



        |--------------------------------------------------------------------------



        | DOCUMENT CLASSIFICATION AI



        |--------------------------------------------------------------------------



        |



        | The trained TF-IDF + Logistic Regression model decides whether the



        | document is Public, Internal or Confidential. Behavioural risk is NOT



        | mixed into the file classification.



        |



        */







        try {



            $classificationUrl =



                rtrim(



                    env(



                        'CYBERSHIELD_AI_URL',



                        'http://127.0.0.1:8001'



                    ),



                    '/'



                ) . '/classify-document';







            $isImageFile =



                in_array(



                    $fileType,



                    [



                        'jpg',



                        'jpeg',



                        'png',



                    ],



                    true



                );







            if ($isImageFile) {



                /*



                |------------------------------------------------------------------



                | IMAGE OCR CLASSIFICATION



                |------------------------------------------------------------------



                | Send the real JPG/PNG bytes as multipart form-data. The Python



                | API uses Tesseract OCR, then passes the extracted text to the



                | existing TF-IDF + Logistic Regression document classifier.



                */



                $classificationResponse =



                    Http::withHeaders([



                        'X-API-KEY' => env('CYBERSHIELD_API_KEY'),



                    ])



                    ->acceptJson()



                    ->attach(



                        'file',



                        $fileContent,



                        $originalFileName



                    )



                    ->timeout(60)



                    ->post($classificationUrl);



            } else {



                /*



                |------------------------------------------------------------------



                | EXISTING TEXT DOCUMENT CLASSIFICATION



                |------------------------------------------------------------------



                */



                $classificationResponse =



                    Http::withHeaders([



                        'X-API-KEY' => env('CYBERSHIELD_API_KEY'),



                    ])



                    ->acceptJson()



                    ->asJson()



                    ->timeout(30)



                    ->post(



                        $classificationUrl,



                        [



                            'text' => $documentText,



                            'filename' => $originalFileName,



                            'file_extension' => $fileType,



                        ]



                    );



            }







            $classificationAI = $classificationResponse->json();







            logger()->info(



                'CyberShield Document Classification Result',



                is_array($classificationAI) ? $classificationAI : []



            );







            if (!$classificationResponse->successful()) {



                throw new \Exception(



                    is_array($classificationAI)



                        ? ($classificationAI['error'] ?? 'AI document classification failed.')



                        : 'AI document classification failed.'



                );



            }







            if (!is_array($classificationAI)) {

                throw new \Exception(

                    'The AI service returned an invalid response.'

                );

            }



            if (($classificationAI['fallback'] ?? false) === true) {

                throw new \Exception(

                    'The AI service did not perform a real model classification.'

                );

            }



            $classificationValue = $classificationAI['classification'] ?? null;



            if (!is_string($classificationValue)) {

                throw new \Exception(

                    'The AI response did not contain a classification.'

                );

            }



            $classification = strtolower($classificationValue);







            if (!in_array(



                $classification,



                ['public', 'internal', 'confidential'],



                true



            )) {



                throw new \Exception(

                    'The AI returned an unsupported classification.'

                );



            }







            if (!isset($classificationAI['confidence']) ||

                !is_numeric($classificationAI['confidence'])) {

                throw new \Exception(

                    'The AI response did not contain a valid confidence score.'

                );

            }



            if ($isImageFile &&

                (int) ($classificationAI['extracted_text_length'] ?? 0) <= 0) {

                throw new \Exception(

                    'OCR did not extract readable text from the image.'

                );

            }



            $classificationConfidence = max(



                0,



                min(100, (float) ($classificationAI['confidence'] ?? 0))



            );







            $aiDescription =



                $classificationAI['description']



                ?? $classificationAI['analysis']



                ?? 'AI document analysis completed.';







            $aiRecommendation =



                $classificationAI['recommendation']



                ?? 'Document handling follows the CyberShield classification policy.';







        } catch (\Throwable $e) {



            logger()->error(



                'CyberShield Document Classification Error: ' .



                $e->getMessage()



            );







            // Do not invent a classification when OCR or the AI service fails.



            return redirect()

                ->back()

                ->withInput()

                ->withErrors([

                    'file' =>

                        'The file was not uploaded because real AI classification could not be completed. ' .

                        $e->getMessage(),

                ]);



        }











        /*



        |--------------------------------------------------------------------------



        | FILE SENSITIVITY (SEPARATE FROM USER BEHAVIOUR RISK)



        |--------------------------------------------------------------------------



        */







        if ($classification === 'public') {



            $sensitivityLevel = 'Low';



        } elseif ($classification === 'internal') {



            $sensitivityLevel = 'Medium';



        } else {



            $sensitivityLevel = 'High';



        }







        // Preserve the existing score column for the current UI while making it



        // represent the trained document classifier confidence, not user risk.



        $sensitivityScore = $classificationConfidence;











        /*



        |--------------------------------------------------------------------------



        | STORE FILE



        |--------------------------------------------------------------------------



        |



        | IMPORTANT:



        |



        | Public:



        |   Approved immediately.



        |



        | Internal:



        |   Pending Administrator approval.



        |   NOT encrypted yet.



        |



        | Confidential:



        |   Pending Administrator approval.



        |   NOT encrypted yet.



        |



        | Encryption is performed by AdminController only after approval.



        |



        */







        $fileName =



            uniqid() .



            '_' .



            $originalFileName;







        $path =



            'employee_files/' .



            $fileName;











        /*



        |--------------------------------------------------------------------------



        | PUBLIC DOCUMENT



        |--------------------------------------------------------------------------



        */







        if (



            $classification === 'public'



        ) {







            Storage::put(



                $path,



                $fileContent



            );







            $isEncrypted =



                false;







            $approvalStatus =



                'Approved';



        }











        /*



        |--------------------------------------------------------------------------



        | INTERNAL DOCUMENT



        |--------------------------------------------------------------------------



        |



        | Internal files require Administrator approval.



        | The original file is stored temporarily in the normal



        | employee file storage and remains unencrypted until approval.



        |



        */







        elseif (



            $classification === 'internal'



        ) {







            Storage::put(



                $path,



                $fileContent



            );







            $isEncrypted =



                false;







            $approvalStatus =



                'Pending';



        }











        /*



        |--------------------------------------------------------------------------



        | CONFIDENTIAL DOCUMENT



        |--------------------------------------------------------------------------



        |



        | Confidential files require Administrator approval.



        | The original file remains unencrypted until approval.



        |



        */







        else {







            Storage::put(



                $path,



                $fileContent



            );







            $isEncrypted =



                false;







            $approvalStatus =



                'Pending';



        }











        /*



        |--------------------------------------------------------------------------



        | VERIFY FILE WAS SUCCESSFULLY STORED



        |--------------------------------------------------------------------------



        */







        if (!Storage::exists($path)) {







            return redirect()



                ->back()



                ->with(



                    'error',



                    'The file could not be stored. Please try again.'



                );



        }











        /*



        |--------------------------------------------------------------------------



        | CREATE EMPLOYEE FILE RECORD



        |--------------------------------------------------------------------------



        */







        $file =



            EmployeeFile::create([







                'user_id' =>



                    Auth::id(),







                'file_name' =>



                    $originalFileName,







                'file_path' =>



                    $path,







                'file_type' =>



                    $fileType,







                'classification' =>



                    $classification,







                'classification_confidence' =>



                    round($classificationConfidence, 2),







                'is_encrypted' =>



                    $isEncrypted,







                'approval_status' =>



                    $approvalStatus,







                'malware_status' =>



                    'Clean',







                'malware_scan_result' =>



                    $clamAvResult['result'] ?? 'No threats detected.',







                'malware_detection' =>



                    null,







                'malware_scanner' =>



                    $clamAvResult['scanner'] ?? 'ClamAV',







                'malware_scanned_at' =>



                    now(),







                'sensitivity_score' =>



                    round($sensitivityScore, 2),







                'sensitivity_level' =>



                    $sensitivityLevel,







                'ai_description' =>



                    $aiDescription,







                'ai_recommendation' =>



                    $aiRecommendation,







            ]);







        // Record the real upload and run the Isolation Forest using actual



        // 24-hour/10-minute activity instead of hardcoded behaviour values.



        app(UserBehaviorService::class)->record(



            Auth::user(),



            UserBehaviorService::FILE_UPLOAD,



            $file,



            (int) $uploadedFile->getSize()



        );











        /*



        |--------------------------------------------------------------------------



        | CREATE AI SECURITY FINDING



        |--------------------------------------------------------------------------



        |



        | Internal and Confidential files require Administrator review.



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







            SecurityAlert::create([







                'employee_id' =>



                    Auth::id(),







                'file_id' =>



                    $file->id,







                'previous_ip' =>



                    Auth::user()->last_login_ip,







                'ip_address' =>



                    request()->ip(),







                'device' =>



                    request()->userAgent(),







                'alert_type' =>



                    'AI Document Review Required',







                'description' =>



                    $aiDescription,







                'sensitivity_level' =>



                    $sensitivityLevel,







                'sensitivity_score' =>



                    round(



                        $sensitivityScore,



                        2



                    ),







                'status' =>



                    'New',







            ]);



        }











        /*



        |--------------------------------------------------------------------------



        | ADMIN NOTIFICATIONS



        |--------------------------------------------------------------------------



        |



        | Both Internal and Confidential files require Administrator review.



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







            $admins =



                User::where(



                    'role',



                    'admin'



                )->get();











            foreach ($admins as $admin) {







                $classificationLabel =



                    ucfirst(



                        $classification



                    );











                $notificationMessage =



                    Auth::user()->name .



                    ' uploaded "' .



                    $originalFileName .



                    '" classified as ' .



                    $classificationLabel .



                    '. Administrator review is required.';











                /*



                |--------------------------------------------------------------------------



                | CREATE EXISTING LARAVEL WEBSITE NOTIFICATION



                |--------------------------------------------------------------------------



                */







                $notification = Notification::create([







                    'user_id' =>



                        $admin->id,







                    'file_id' =>



                        $file->id,







                    'title' =>



                        $classificationLabel .



                        ' Document Requires Review',







                    'message' =>



                        $notificationMessage,







                    'type' =>



                        'warning',







                ]);











                /*



                |--------------------------------------------------------------------------



                | CHECK ADMIN PUSH NOTIFICATION SETTING



                |--------------------------------------------------------------------------



                */







                $adminSetting =



                    AdminSetting::where(



                        'user_id',



                        $admin->id



                    )->first();







                $pushEnabled =



                    $adminSetting === null



                    ||



                    (bool) $adminSetting->approval_notification;











                /*



                |--------------------------------------------------------------------------



                | SEND FIREBASE PUSH NOTIFICATION



                |--------------------------------------------------------------------------



                */







                if ($pushEnabled) {







                    try {







                        app(



                            FirebasePushService::class



                        )->sendToUser(



                            $admin,



                            $notification->title,



                            $notification->message,



                            [







                                'notification_id' =>



                                    $notification->id,







                                'destination' =>



                                    'confidential_files',







                                'file_id' =>



                                    $file->id,







                                'type' =>



                                    $notification->type,







                            ]



                        );







                    } catch (\Throwable $e) {







                        logger()->warning(



                            'CyberShield push notification could not be sent.',



                            [







                                'user_id' =>



                                    $admin->id,







                                'notification_id' =>



                                    $notification->id,







                                'message' =>



                                    $e->getMessage(),







                            ]



                        );



                    }



                }



            }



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



                'Upload File',







            'module' =>



                'Employee Files',







            'description' =>



                'Uploaded file: ' .



                $originalFileName .



                ' | File Type: ' .



                strtoupper($fileType) .



                ' | Classification: ' .



                ucfirst($classification) .



                ' | Sensitivity Score: ' .



                number_format(



                    $sensitivityScore,



                    2



                ) .



                ' | Sensitivity Level: ' .



                $sensitivityLevel .



                ' | Approval Status: ' .



                $approvalStatus,







            'status' =>



                'Success',







        ]);











        /*



        |--------------------------------------------------------------------------



        | FINAL USER MESSAGE



        |--------------------------------------------------------------------------



        */







        if (



            $classification === 'public'



        ) {







            $message =



                'File uploaded and automatically approved as Public.';







        } elseif (



            $classification === 'internal'



        ) {







            $message =



                'File uploaded and classified as Internal. Administrator approval is required before the file is encrypted and approved.';







        } else {







            $message =



                'File uploaded and classified as Confidential. Administrator approval is required before the file is encrypted and approved.';



        }











        return redirect()



            ->back()



            ->with(



                'success',



                $message



            );



    }











    /*



    |--------------------------------------------------------------------------



    | DOWNLOAD FILE



    |--------------------------------------------------------------------------



    */







    public function download($id)



    {



        /*



        |--------------------------------------------------------------------------



        | CHECK BLOCKED ACCOUNT



        |--------------------------------------------------------------------------



        */







        if (



            in_array(



                auth()->user()->status,



                [



                    'Blocked',



                    'Permanently Blocked'



                ],



                true



            )



        ) {







            Auth::logout();







            return redirect()



                ->route('login')



                ->withErrors([



                    'email' =>



                        'Your account has been permanently blocked by the administrator.'



                ]);



        }











        /*



        |--------------------------------------------------------------------------



        | FIND FILE



        |--------------------------------------------------------------------------



        */







        $file =



            EmployeeFile::findOrFail($id);











        /*



        |--------------------------------------------------------------------------



        | OWNERSHIP CHECK



        |--------------------------------------------------------------------------



        */







        if (



            $file->user_id != Auth::id()



        ) {







            abort(403);



        }











        /*



        |--------------------------------------------------------------------------



        | APPROVAL CHECK



        |--------------------------------------------------------------------------



        |



        | Public files are automatically approved.



        | Internal and Confidential files must be approved.



        |



        */







        if (



            strtolower($file->classification) !== 'public'



            &&



            $file->approval_status !== 'Approved'



        ) {







            return redirect()



                ->back()



                ->with(



                    'error',



                    'This file has not been approved by the Administrator.'



                );



        }











        /*



        |--------------------------------------------------------------------------



        | CHECK PHYSICAL FILE



        |--------------------------------------------------------------------------



        */







        if (



            !$file->file_path ||



            !Storage::exists(



                $file->file_path



            )



        ) {







            return redirect()



                ->back()



                ->with(



                    'error',



                    'The requested file could not be found.'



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



                'Download File',







            'module' =>



                'Employee Files',







            'description' =>



                'Downloaded file: ' .



                $file->file_name,







            'status' =>



                'Success',







        ]);











        /*



        |--------------------------------------------------------------------------



        | ENCRYPTED FILE



        |--------------------------------------------------------------------------



        |



        | Compatibility support for files that were encrypted by



        | the previous implementation.



        |



        */







        if (



            $file->is_encrypted



        ) {







            $encryptionService =



                new EncryptionService();











            $encryptedContent =



                Storage::get(



                    $file->file_path



                );











            if (empty($file->encryption_key)) {



                return redirect()

                    ->back()

                    ->with(

                        'error',

                        'The encryption key for this file is missing.'

                    );

            }



            try {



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

                        $encryptedContent,

                        $binaryKey

                    );



            } catch (\Throwable $e) {



                logger()->error(

                    'Employee file decryption failed: ' .

                    $e->getMessage()

                );



                return redirect()

                    ->back()

                    ->with(

                        'error',

                        'The file could not be decrypted.'

                    );

            }











            app(UserBehaviorService::class)->record(



                Auth::user(),



                UserBehaviorService::FILE_DOWNLOAD,



                $file,



                strlen($decryptedContent)



            );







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



                    addslashes($file->file_name) .



                    '"'



                );



        }











        /*



        |--------------------------------------------------------------------------



        | NORMAL FILE



        |--------------------------------------------------------------------------



        */







        $downloadBytes = 0;







        try {



            $downloadBytes = (int) Storage::size($file->file_path);



        } catch (\Throwable $e) {



            $downloadBytes = 0;



        }







        app(UserBehaviorService::class)->record(



            Auth::user(),



            UserBehaviorService::FILE_DOWNLOAD,



            $file,



            $downloadBytes



        );







        return Storage::download(



            $file->file_path,



            $file->file_name



        );



    }











    /*



    |--------------------------------------------------------------------------



    | DETERMINE DOWNLOAD MIME TYPE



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







        ];







        return $mimeTypes[$extension]



            ?? 'application/octet-stream';



    }











    /*



    |--------------------------------------------------------------------------



    | DELETE FILE



    |--------------------------------------------------------------------------



    */







    public function destroy($id)



    {



        /*



        |--------------------------------------------------------------------------



        | CHECK BLOCKED ACCOUNT



        |--------------------------------------------------------------------------



        */







        if (



            in_array(



                auth()->user()->status,



                [



                    'Blocked',



                    'Permanently Blocked'



                ],



                true



            )



        ) {







            Auth::logout();







            return redirect()



                ->route('login')



                ->withErrors([



                    'email' =>



                        'Your account has been permanently blocked by the administrator.'



                ]);



        }











        /*



        |--------------------------------------------------------------------------



        | FIND FILE



        |--------------------------------------------------------------------------



        */







        $file =



            EmployeeFile::findOrFail($id);











        /*



        |--------------------------------------------------------------------------



        | OWNERSHIP CHECK



        |--------------------------------------------------------------------------



        */







        if (



            $file->user_id != Auth::id()



        ) {







            abort(403);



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



                'Delete File',







            'module' =>



                'Employee Files',







            'description' =>



                'Deleted file: ' .



                $file->file_name,







            'status' =>



                'Success',







        ]);











        app(UserBehaviorService::class)->record(



            Auth::user(),



            UserBehaviorService::FILE_DELETE,



            $file



        );







        /*



        |--------------------------------------------------------------------------



        | SOFT DELETE



        |--------------------------------------------------------------------------



        */







        $file->delete();











        return redirect()



            ->back()



            ->with(



                'success',



                'File moved to File History successfully.'



            );



    }











    /*



    |--------------------------------------------------------------------------



    | FILE HISTORY



    |--------------------------------------------------------------------------



    */







    public function fileHistory()



    {



        $files =



            EmployeeFile::onlyTrashed()



                ->where(



                    'user_id',



                    Auth::id()



                )



                ->latest()



                ->paginate(10)



                ->withQueryString();











        return view(



            'employee.file-history',



            compact('files')



        );



    }











    /*



    |--------------------------------------------------------------------------



    | RESTORE FILE



    |--------------------------------------------------------------------------



    */







    public function restore($id)



    {



        $file =



            EmployeeFile::onlyTrashed()



                ->findOrFail($id);











        /*



        |--------------------------------------------------------------------------



        | OWNERSHIP CHECK



        |--------------------------------------------------------------------------



        */







        if (



            $file->user_id != Auth::id()



        ) {







            abort(403);



        }











        /*



        |--------------------------------------------------------------------------



        | RESTORE



        |--------------------------------------------------------------------------



        */







        $file->restore();











        return redirect()



            ->route(



                'employee.file.history'



            )



            ->with(



                'success',



                'File restored successfully.'



            );



    }











    /*



    |--------------------------------------------------------------------------



    | PERMANENTLY DELETE FILE



    |--------------------------------------------------------------------------



    */







    public function forceDelete($id)



    {



        $file =



            EmployeeFile::onlyTrashed()



                ->findOrFail($id);











        /*



        |--------------------------------------------------------------------------



        | OWNERSHIP CHECK



        |--------------------------------------------------------------------------



        */







        if (



            $file->user_id != Auth::id()



        ) {







            abort(403);



        }











        /*



        |--------------------------------------------------------------------------



        | DELETE PHYSICAL FILE



        |--------------------------------------------------------------------------



        */







        if (



            $file->file_path &&



            Storage::exists(



                $file->file_path



            )



        ) {







            Storage::delete(



                $file->file_path



            );



        }











        /*



        |--------------------------------------------------------------------------



        | DELETE DATABASE RECORD



        |--------------------------------------------------------------------------



        */







        $file->forceDelete();











        return redirect()



            ->route(



                'employee.file.history'



            )



            ->with(



                'success',



                'File permanently deleted.'



            );



    }



}
