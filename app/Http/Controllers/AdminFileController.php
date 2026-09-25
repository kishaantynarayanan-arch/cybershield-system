<?php



namespace App\Http\Controllers;



use App\Models\AdminFile;

use App\Models\AuditLog;

use App\Services\EncryptionService;



use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Http;

use Illuminate\Support\Facades\Storage;



use Smalot\PdfParser\Parser as PdfParser;

use PhpOffice\PhpWord\IOFactory;



class AdminFileController extends Controller

{

    /*

    |--------------------------------------------------------------------------

    | ADMIN FILES

    |--------------------------------------------------------------------------

    |

    | Admin-uploaded files are completely separate from Employee files.

    |

    | Admin uploads

    |       ↓

    | AI Classification

    |       ↓

    | Public / Internal / Confidential

    |       ↓

    | Stored immediately

    |

    | NO approval

    | NO pending status

    | NO approve/reject

    |

    |--------------------------------------------------------------------------

    */





    /*

    |--------------------------------------------------------------------------

    | DISPLAY ADMIN FILES

    |--------------------------------------------------------------------------

    */



    public function index()

    {

        $files = AdminFile::where(

            'admin_id',

            Auth::id()

        )

        ->oldest()

        ->paginate(10);



        return view(

            'admin.admin-files',

            compact('files')

        );

    }





    /*

    |--------------------------------------------------------------------------

    | EXTRACT DOCUMENT TEXT

    |--------------------------------------------------------------------------

    |

    | Supported:

    | TXT

    | PDF

    | DOCX

    |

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



                return file_get_contents(

                    $uploadedFile->getRealPath()

                );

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



                return $pdf->getText();

            }





            /*

            |--------------------------------------------------------------------------

            | DOCX

            |--------------------------------------------------------------------------

            */



            if ($extension === 'docx') {



                $phpWord = IOFactory::load(

                    $uploadedFile->getRealPath()

                );



                $text = '';



                foreach (

                    $phpWord->getSections()

                    as $section

                ) {



                    foreach (

                        $section->getElements()

                        as $element

                    ) {



                        if (

                            method_exists(

                                $element,

                                'getText'

                            )

                        ) {



                            $text .=

                                $element->getText() .

                                ' ';

                        }





                        if (

                            method_exists(

                                $element,

                                'getElements'

                            )

                        ) {



                            foreach (

                                $element->getElements()

                                as $child

                            ) {



                                if (

                                    method_exists(

                                        $child,

                                        'getText'

                                    )

                                ) {



                                    $text .=

                                        $child->getText() .

                                        ' ';

                                }

                            }

                        }

                    }

                }



                return $text;

            }





            /*

            |--------------------------------------------------------------------------

            | UNSUPPORTED FILE

            |--------------------------------------------------------------------------

            */



            return '';



        } catch (\Throwable $e) {



            logger()->error(

                'Admin document text extraction failed: ' .

                $e->getMessage()

            );



            return '';

        }

    }





    /*

    |--------------------------------------------------------------------------

    | UPLOAD ADMIN FILE

    |--------------------------------------------------------------------------

    */



    public function store(Request $request)

    {

        /*

        |--------------------------------------------------------------------------

        | VALIDATE FILE

        |--------------------------------------------------------------------------

        */



        $request->validate([

            'file' =>

                'required|file|max:5120',

        ]);





        $uploadedFile =

            $request->file('file');





        /*

        |--------------------------------------------------------------------------

        | FILE INFORMATION

        |--------------------------------------------------------------------------

        */



        $originalFileName =

            $uploadedFile->getClientOriginalName();



        $fileType =

            strtolower(

                $uploadedFile->getClientOriginalExtension()

            );



        $fileSizeMb =

            round(

                $uploadedFile->getSize()

                / 1024

                / 1024,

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

        | EXTRACT TEXT FOR AI

        |--------------------------------------------------------------------------

        */



        $documentText =

            $this->extractDocumentText(

                $uploadedFile

            );





        /*

        |--------------------------------------------------------------------------

        | DEFAULT AI FAIL-SAFE

        |--------------------------------------------------------------------------

        */



        $classification =

            'confidential';



        $classificationConfidence =

            0;



        $sensitivityScore =

            100;



        $sensitivityLevel =

            'High';



        $aiDescription =

            'AI Security Assistant was unavailable during document analysis.';



        $aiRecommendation =

            'The document was stored securely using encrypted storage.';





        /*

        |--------------------------------------------------------------------------

        | AI DOCUMENT CLASSIFICATION

        |--------------------------------------------------------------------------

        */



        try {



            $classificationResponse =

                Http::withHeaders([

                    'X-API-KEY' =>

                        env('CYBERSHIELD_API_KEY'),



                    'Content-Type' =>

                        'application/json',

                ])

                ->timeout(30)

                ->post(

                    rtrim(env('CYBERSHIELD_AI_URL', 'http\://127.0.0.1:8001'), '/') . '/classify-document',

                    [



                        'text' =>

                            $documentText,



                        'filename' =>

                            $originalFileName,



                        'file_extension' =>

                            $fileType,



                    ]

                );





            $classificationAI =

                $classificationResponse->json();





            logger()->info(

                'CyberShield Admin Document Classification Result',

                $classificationAI ?? []

            );





            /*

            |--------------------------------------------------------------------------

            | CHECK AI RESPONSE

            |--------------------------------------------------------------------------

            */



            if (

                !$classificationResponse->successful()

            ) {



                throw new \Exception(

                    $classificationAI['error']

                    ??

                    'AI document classification failed.'

                );

            }





            /*

            |--------------------------------------------------------------------------

            | GET CLASSIFICATION

            |--------------------------------------------------------------------------

            */



            $classification =

                strtolower(

                    $classificationAI['classification']

                    ??

                    'confidential'

                );





            /*

            |--------------------------------------------------------------------------

            | NORMALIZE CLASSIFICATION

            |--------------------------------------------------------------------------

            */



            if (

                !in_array(

                    $classification,

                    [

                        'public',

                        'internal',

                        'confidential',

                    ]

                )

            ) {



                $classification =

                    'confidential';

            }





            /*

            |--------------------------------------------------------------------------

            | CLASSIFICATION CONFIDENCE

            |--------------------------------------------------------------------------

            */



            $classificationConfidence =

                (float) (

                    $classificationAI['confidence']

                    ?? 0

                );





            /*

            |--------------------------------------------------------------------------

            | AI DESCRIPTION

            |--------------------------------------------------------------------------

            */



            $aiDescription =

                $classificationAI['description']

                ??

                'AI document analysis completed.';





            /*

            |--------------------------------------------------------------------------

            | AI RECOMMENDATION

            |--------------------------------------------------------------------------

            */



            $aiRecommendation =

                $classificationAI['recommendation']

                ??

                'Document stored according to its AI classification.';



        } catch (\Throwable $e) {



            logger()->error(

                'CyberShield Admin Document Classification Error: ' .

                $e->getMessage()

            );





            /*

            |--------------------------------------------------------------------------

            | FAIL-SAFE

            |--------------------------------------------------------------------------

            */



            $classification =

                'confidential';



            $classificationConfidence =

                0;



            $sensitivityScore =

                100;



            $sensitivityLevel =

                'High';



            $aiDescription =

                'AI Security Assistant was unavailable during document classification.';



            $aiRecommendation =

                'The document was stored securely using encrypted storage.';

        }





        /*

        |--------------------------------------------------------------------------

        | FILE SENSITIVITY

        |--------------------------------------------------------------------------

        |

        | Admin file sensitivity is determined by the trained document classifier.

        | User Behaviour AI is intentionally limited to employee activity and is

        | not mixed into document classification.

        |

        */



        if ($classification === 'public') {

            $sensitivityLevel = 'Low';

        } elseif ($classification === 'internal') {

            $sensitivityLevel = 'Medium';

        } else {

            $sensitivityLevel = 'High';

        }



        $sensitivityScore = max(

            0,

            min(100, $classificationConfidence)

        );





        /*

        |--------------------------------------------------------------------------

        | ENCRYPTION SERVICE

        |--------------------------------------------------------------------------

        */



        $encryptionService =

            new EncryptionService();





        /*

        |--------------------------------------------------------------------------

        | PUBLIC ADMIN FILE

        |--------------------------------------------------------------------------

        |

        | Public:

        | - Normal storage

        | - No encryption

        | - Immediately available

        | - No approval

        |

        |--------------------------------------------------------------------------

        */



        if (

            $classification === 'public'

        ) {



            $fileName =

                uniqid() .

                '_' .

                $originalFileName;





            $path =

                'admin_files/' .

                $fileName;





            Storage::put(

                $path,

                $fileContent

            );





            $isEncrypted =

                false;

        }





        /*

        |--------------------------------------------------------------------------

        | INTERNAL ADMIN FILE

        |--------------------------------------------------------------------------

        |

        | Internal:

        | - Encrypted

        | - Immediately available

        | - No approval

        |

        |--------------------------------------------------------------------------

        */



        elseif (

            $classification === 'internal'

        ) {



            $encryptionResult =
                $encryptionService->encrypt(
                    $fileContent
                );

            /*
             * EncryptionService::encrypt() returns an array containing:
             * - container : encrypted binary payload
             * - key       : binary encryption key
             *
             * Storage::put() requires a string, so store a self-contained
             * JSON package. The binary encrypted container is base64 encoded,
             * while the key uses EncryptionService::encodeKey().
             */
            $encryptedPackage = json_encode(
                [
                    'format' => 'cybershield_admin_v2',
                    'container' => base64_encode(
                        $encryptionResult['container']
                    ),
                    'key' => $encryptionService->encodeKey(
                        $encryptionResult['key']
                    ),
                ],
                JSON_UNESCAPED_SLASHES
            );

            if ($encryptedPackage === false) {
                throw new \RuntimeException(
                    'Unable to create encrypted admin file package.'
                );
            }

            $fileName =
                uniqid() .
                '.enc';

            $path =
                'admin_files/' .
                $fileName;

            Storage::put(
                $path,
                $encryptedPackage
            );





            $isEncrypted =

                true;

        }





        /*

        |--------------------------------------------------------------------------

        | CONFIDENTIAL ADMIN FILE

        |--------------------------------------------------------------------------

        |

        | IMPORTANT:

        |

        | This is an ADMIN file.

        |

        | It is encrypted immediately.

        |

        | THERE IS NO APPROVAL STATUS.

        |

        |--------------------------------------------------------------------------

        */



        else {



            $encryptionResult =
                $encryptionService->encrypt(
                    $fileContent
                );

            /*
             * EncryptionService::encrypt() returns an array containing:
             * - container : encrypted binary payload
             * - key       : binary encryption key
             *
             * Storage::put() requires a string, so store a self-contained
             * JSON package. The binary encrypted container is base64 encoded,
             * while the key uses EncryptionService::encodeKey().
             */
            $encryptedPackage = json_encode(
                [
                    'format' => 'cybershield_admin_v2',
                    'container' => base64_encode(
                        $encryptionResult['container']
                    ),
                    'key' => $encryptionService->encodeKey(
                        $encryptionResult['key']
                    ),
                ],
                JSON_UNESCAPED_SLASHES
            );

            if ($encryptedPackage === false) {
                throw new \RuntimeException(
                    'Unable to create encrypted admin file package.'
                );
            }

            $fileName =
                uniqid() .
                '.enc';

            $path =
                'admin_files/' .
                $fileName;

            Storage::put(
                $path,
                $encryptedPackage
            );





            $isEncrypted =

                true;

        }





        /*

        |--------------------------------------------------------------------------

        | CREATE ADMIN FILE RECORD

        |--------------------------------------------------------------------------

        */



        $file =

            AdminFile::create([

                'admin_id' =>

                    Auth::id(),



                'file_name' =>

                    $originalFileName,



                'file_path' =>

                    $path,



                'file_type' =>

                    $fileType,



                'classification' =>

                    $classification,



                'is_encrypted' =>

                    $isEncrypted,



                'sensitivity_score' =>

                    $sensitivityScore,



                'sensitivity_level' =>

                    $sensitivityLevel,



                'ai_description' =>

                    $aiDescription,



                'ai_recommendation' =>

                    $aiRecommendation,



                'classification_confidence' =>

                    $classificationConfidence,

            ]);





        /*

        |--------------------------------------------------------------------------

        | AUDIT LOG

        |--------------------------------------------------------------------------

        |

        | Admin upload is recorded as an Admin File action.

        |

        |--------------------------------------------------------------------------

        */



        AuditLog::create([

            'user_id' =>

                Auth::id(),



            'action' =>

                'Upload Admin File',



            'module' =>

                'Admin File Management',



            'description' =>

                'Uploaded admin file: ' .

                $originalFileName .

                ' | Classification: ' .

                ucfirst($classification) .

                ' | Classification Confidence: ' .

                number_format(

                    $classificationConfidence,

                    2

                ) .

                '% | Sensitivity Score: ' .

                number_format(

                    $sensitivityScore,

                    2

                ) .

                '% | Sensitivity Level: ' .

                $sensitivityLevel,



            'status' =>

                'Success',

        ]);





        /*

        |--------------------------------------------------------------------------

        | SUCCESS MESSAGE

        |--------------------------------------------------------------------------

        */



        if (

            $classification === 'public'

        ) {



            $message =

                'File uploaded successfully and classified as Public.';



        } elseif (

            $classification === 'internal'

        ) {



            $message =

                'File uploaded successfully, encrypted and classified as Internal.';



        } else {



            $message =

                'File uploaded successfully, encrypted and classified as Confidential.';

        }





        /*

        |--------------------------------------------------------------------------

        | RETURN

        |--------------------------------------------------------------------------

        */



        return redirect()

            ->route('admin.files')

            ->with(

                'success',

                $message

            );

    }







    /*

    |--------------------------------------------------------------------------

    | VIEW ADMIN FILE

    |--------------------------------------------------------------------------

    */



    public function view($id)

    {

        $file =

            AdminFile::where(

                'admin_id',

                Auth::id()

            )

            ->findOrFail($id);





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

                    'The admin file could not be found.'

                );

        }





        if (

            !Storage::exists(

                $file->file_path

            )

        ) {



            return redirect()

                ->back()

                ->with(

                    'error',

                    'The admin file could not be found.'

                );

        }





        /*

        |--------------------------------------------------------------------------

        | READ FILE

        |--------------------------------------------------------------------------

        */



        try {



            $content =

                Storage::get(

                    $file->file_path

                );



        } catch (\Throwable $e) {



            logger()->error(

                'Admin file could not be read: ' .

                $e->getMessage()

            );



            return redirect()

                ->back()

                ->with(

                    'error',

                    'The admin file could not be read.'

                );

        }





        /*

        |--------------------------------------------------------------------------

        | DECRYPT IF NECESSARY

        |--------------------------------------------------------------------------

        */



        if (

            $file->is_encrypted

        ) {



            try {



                $encryptionService =

                    new EncryptionService();



                $package = json_decode(
                    $content,
                    true
                );

                if (
                    is_array($package) &&
                    ($package['format'] ?? null) === 'cybershield_admin_v2' &&
                    isset($package['container'], $package['key'])
                ) {
                    $encryptedContainer = base64_decode(
                        $package['container'],
                        true
                    );

                    if ($encryptedContainer === false) {
                        throw new \RuntimeException(
                            'Encrypted admin file container is invalid.'
                        );
                    }

                    $binaryKey = $encryptionService->decodeKey(
                        $package['key']
                    );

                    $content = $encryptionService->decrypt(
                        $encryptedContainer,
                        $binaryKey
                    );
                } else {
                    /*
                     * Legacy fallback for older admin files.
                     */
                    $content = $encryptionService->decrypt(
                        $content
                    );
                }



            } catch (\Throwable $e) {



                logger()->error(

                    'Admin file decryption failed: ' .

                    $e->getMessage()

                );



                return redirect()

                    ->back()

                    ->with(

                        'error',

                        'The admin file could not be decrypted.'

                    );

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

                'View Admin File',



            'module' =>

                'Admin File Management',



            'description' =>

                'Viewed admin file: ' .

                $file->file_name,



            'status' =>

                'Success',

        ]);





        /*

        |--------------------------------------------------------------------------

        | RETURN FILE

        |--------------------------------------------------------------------------

        */



        return response(

            $content

        )

        ->header(

            'Content-Type',

            $this->getMimeType(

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

    | DOWNLOAD ADMIN FILE

    |--------------------------------------------------------------------------

    */



    public function download($id)

    {

        $file =

            AdminFile::where(

                'admin_id',

                Auth::id()

            )

            ->findOrFail($id);





        /*

        |--------------------------------------------------------------------------

        | CHECK FILE

        |--------------------------------------------------------------------------

        */



        if (

            !$file->file_path

        ) {



            return redirect()

                ->back()

                ->with(

                    'error',

                    'The admin file could not be found.'

                );

        }





        if (

            !Storage::exists(

                $file->file_path

            )

        ) {



            return redirect()

                ->back()

                ->with(

                    'error',

                    'The admin file could not be found.'

                );

        }





        /*

        |--------------------------------------------------------------------------

        | READ FILE

        |--------------------------------------------------------------------------

        */



        try {



            $content =

                Storage::get(

                    $file->file_path

                );



        } catch (\Throwable $e) {



            logger()->error(

                'Admin file download failed: ' .

                $e->getMessage()

            );



            return redirect()

                ->back()

                ->with(

                    'error',

                    'The admin file could not be downloaded.'

                );

        }





        /*

        |--------------------------------------------------------------------------

        | DECRYPT IF NECESSARY

        |--------------------------------------------------------------------------

        */



        if (

            $file->is_encrypted

        ) {



            try {



                $encryptionService =

                    new EncryptionService();



                $package = json_decode(
                    $content,
                    true
                );

                if (
                    is_array($package) &&
                    ($package['format'] ?? null) === 'cybershield_admin_v2' &&
                    isset($package['container'], $package['key'])
                ) {
                    $encryptedContainer = base64_decode(
                        $package['container'],
                        true
                    );

                    if ($encryptedContainer === false) {
                        throw new \RuntimeException(
                            'Encrypted admin file container is invalid.'
                        );
                    }

                    $binaryKey = $encryptionService->decodeKey(
                        $package['key']
                    );

                    $content = $encryptionService->decrypt(
                        $encryptedContainer,
                        $binaryKey
                    );
                } else {
                    /*
                     * Legacy fallback for older admin files.
                     */
                    $content = $encryptionService->decrypt(
                        $content
                    );
                }



            } catch (\Throwable $e) {



                logger()->error(

                    'Admin file decryption failed during download: ' .

                    $e->getMessage()

                );



                return redirect()

                    ->back()

                    ->with(

                        'error',

                        'The admin file could not be decrypted.'

                    );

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

                'Download Admin File',



            'module' =>

                'Admin File Management',



            'description' =>

                'Downloaded admin file: ' .

                $file->file_name,



            'status' =>

                'Success',

        ]);





        /*

        |--------------------------------------------------------------------------

        | DOWNLOAD

        |--------------------------------------------------------------------------

        */



        return response(

            $content

        )

        ->header(

            'Content-Type',

            $this->getMimeType(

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

    | ADMIN - DELETE ADMIN FILE

    |--------------------------------------------------------------------------

    |

    | The Admin File is soft deleted.

    |

    | This means:

    |

    | Admin Files

    |      ↓

    | Delete

    |      ↓

    | History

    |      ↓

    | Restore OR Permanently Delete

    |

    | The physical file is NOT deleted here because it

    | must still be available for restoration.

    |

    |--------------------------------------------------------------------------

    */



    public function destroy($id)

    {

        $file =

            AdminFile::where(

                'admin_id',

                Auth::id()

            )

            ->findOrFail($id);





        /*

        |--------------------------------------------------------------------------

        | AUDIT LOG

        |--------------------------------------------------------------------------

        */



        AuditLog::create([

            'user_id' =>

                Auth::id(),



            'action' =>

                'Delete Admin File',



            'module' =>

                'Admin File Management',



            'description' =>

                'Deleted admin file: ' .

                $file->file_name,



            'status' =>

                'Success',

        ]);





        /*

        |--------------------------------------------------------------------------

        | SOFT DELETE

        |--------------------------------------------------------------------------

        */



        $file->delete();





        return redirect()

            ->route(

                'admin.files'

            )

            ->with(

                'success',

                'Admin file moved to History successfully.'

            );

    }



    /*

|--------------------------------------------------------------------------

| RESTORE ADMIN FILE

|--------------------------------------------------------------------------

*/



public function restore($id)

{

    $file = AdminFile::onlyTrashed()

        ->where(

            'admin_id',

            Auth::id()

        )

        ->findOrFail($id);





    /*

    |--------------------------------------------------------------------------

    | RESTORE

    |--------------------------------------------------------------------------

    */



    $file->restore();





    /*

    |--------------------------------------------------------------------------

    | AUDIT LOG

    |--------------------------------------------------------------------------

    */



    AuditLog::create([

        'user_id' =>

            Auth::id(),



        'action' =>

            'Restore Admin File',



        'module' =>

            'Admin File Management',



        'description' =>

            'Restored admin file: ' .

            $file->file_name,



        'status' =>

            'Success',

    ]);





    return redirect()

        ->route('admin.history')

        ->with(

            'success',

            'Admin file restored successfully.'

        );

}





/*

|--------------------------------------------------------------------------

| PERMANENTLY DELETE ADMIN FILE

|--------------------------------------------------------------------------

*/



public function forceDelete($id)

{

    $file = AdminFile::onlyTrashed()

        ->where(

            'admin_id',

            Auth::id()

        )

        ->findOrFail($id);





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

        | AUDIT LOG

        |--------------------------------------------------------------------------

        */



        AuditLog::create([

            'user_id' =>

                Auth::id(),



            'action' =>

                'Permanently Delete Admin File',



            'module' =>

                'Admin File Management',



            'description' =>

                'Permanently deleted admin file: ' .

                $file->file_name,



            'status' =>

                'Success',

        ]);





        /*

        |--------------------------------------------------------------------------

        | PERMANENT DATABASE DELETE

        |--------------------------------------------------------------------------

        */



        $file->forceDelete();





        return redirect()

            ->route('admin.history')

            ->with(

                'success',

                'Admin file permanently deleted.'

            );

    }

    /*

    |--------------------------------------------------------------------------

    | MIME TYPE

    |--------------------------------------------------------------------------

    */



    private function getMimeType($fileName)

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



            'csv' =>

                'text/csv',



            'jpg' =>

                'image/jpeg',



            'jpeg' =>

                'image/jpeg',



            'png' =>

                'image/png',



            'gif' =>

                'image/gif',



            'zip' =>

                'application/zip',

        ];





        return $mimeTypes[$extension]

            ??

            'application/octet-stream';

    }

}