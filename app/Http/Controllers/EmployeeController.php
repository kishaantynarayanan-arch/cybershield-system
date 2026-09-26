<?php







namespace App\Http\Controllers;







use App\Models\User;



use Illuminate\Http\Request;



use Illuminate\Support\Facades\Auth;



use Illuminate\Support\Facades\Storage;



use Illuminate\Support\Facades\Hash;



use Illuminate\Support\Facades\Mail;



use Illuminate\Support\Facades\DB;



use Illuminate\Validation\Rule;



use Carbon\Carbon;



use App\Models\FileShare;



use App\Models\AccessRequest;



use App\Models\EmployeeFile;

use App\Models\BehaviorPrediction;



use App\Models\Notification;



use App\Mail\FileAccessOneTimeKeyMail;

use App\Services\UserBehaviorService;

use Barryvdh\DomPDF\Facade\Pdf;

use PhpOffice\PhpWord\IOFactory as PhpWordIOFactory;

use PhpOffice\PhpSpreadsheet\IOFactory as SpreadsheetIOFactory;

use PhpOffice\PhpSpreadsheet\Writer\Html as SpreadsheetHtmlWriter;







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

            ->latest()

            ->paginate(10);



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

        /*
        |--------------------------------------------------------------------------
        | LATEST AI USER BEHAVIOUR
        |--------------------------------------------------------------------------
        */

        $latestBehaviorPrediction = BehaviorPrediction::where(
                'user_id',
                $employee->id
            )
            ->orderByDesc('predicted_at')
            ->orderByDesc('id')
            ->first();

        /*
        |--------------------------------------------------------------------------
        | DEFAULT VALUES
        |--------------------------------------------------------------------------
        |
        | These defaults allow the employee details page to load even when
        | this employee does not have a saved behaviour prediction yet.
        |
        */

        $behaviorPrediction = 'Normal';
        $behaviorRiskLevel = 'Low';
        $behaviorRiskScore = 0.0;

        /*
        |--------------------------------------------------------------------------
        | USE LATEST SAVED AI RESULT
        |--------------------------------------------------------------------------
        */

        if ($latestBehaviorPrediction) {
            $behaviorPrediction =
                $latestBehaviorPrediction->prediction ?? 'Normal';

            $behaviorRiskLevel =
                $latestBehaviorPrediction->risk_level ?? 'Low';

            $behaviorRiskScore =
                (float) ($latestBehaviorPrediction->risk_score ?? 0);
        }

        return view(
            'admin.employee-details',
            compact(
                'employee',
                'latestBehaviorPrediction',
                'behaviorPrediction',
                'behaviorRiskLevel',
                'behaviorRiskScore'
            )
        );
    }











    /*



    |--------------------------------------------------------------------------



    | EMPLOYEE - Dashboard



    |--------------------------------------------------------------------------



    |



    | Employee uploads documents.



    |



    | AI Security Assistant analyzes the document.



    |



    | Public:



    | Automatically approved and stored normally.



    |



    | Internal:



    | Automatically approved and encrypted.



    |



    | Confidential:



    | Encrypted and sent to Administrator for review.



    |



    */







    public function dashboard()
    {
        $employee = Auth::user();


        /*
        |--------------------------------------------------------------------------
        | LATEST AI BEHAVIOUR RISK
        |--------------------------------------------------------------------------
        |
        | The employee security status shown on the dashboard comes from the
        | latest saved behaviour prediction produced by the CyberShield AI
        | behaviour model. It is not based on document classification.
        |
        */

        $latestBehaviorPrediction =
            BehaviorPrediction::where(
                'user_id',
                $employee->id
            )
                ->orderByDesc('predicted_at')
                ->orderByDesc('id')
                ->first();


        /*
        |--------------------------------------------------------------------------
        | DEFAULT BEHAVIOUR VALUES
        |--------------------------------------------------------------------------
        */

        $behaviorRiskLevel = 'Low';

        $behaviorRiskScore = 0.0;

        $behaviorPrediction = 'Normal';

        $behaviorConfidence = null;


        if ($latestBehaviorPrediction) {

            $behaviorRiskLevel =
                $latestBehaviorPrediction->risk_level
                ?? 'Low';

            $behaviorRiskScore =
                (float) (
                    $latestBehaviorPrediction->risk_score
                    ?? 0
                );

            $behaviorPrediction =
                $latestBehaviorPrediction->prediction
                ?? 'Normal';

            $behaviorConfidence =
                $latestBehaviorPrediction->confidence;
        }


        /*
        |--------------------------------------------------------------------------
        | EMPLOYEE-FRIENDLY AI SECURITY STATUS
        |--------------------------------------------------------------------------
        |
        | Low    -> Normal
        | Medium -> Medium Risk
        | High   -> High Risk
        |
        */

        if (
            strcasecmp(
                (string) $behaviorRiskLevel,
                'High'
            ) === 0
        ) {

            $employeeSecurityStatus = 'High Risk';

            $employeeSecurityClass = 'danger';

            $employeeSecurityIcon =
                'bi-exclamation-triangle-fill';

        } elseif (
            strcasecmp(
                (string) $behaviorRiskLevel,
                'Medium'
            ) === 0
        ) {

            $employeeSecurityStatus =
                'Medium Risk';

            $employeeSecurityClass =
                'warning';

            $employeeSecurityIcon =
                'bi-exclamation-circle-fill';

        } else {

            $employeeSecurityStatus =
                'Normal';

            $employeeSecurityClass =
                'success';

            $employeeSecurityIcon =
                'bi-shield-check';
        }


        /*
        |--------------------------------------------------------------------------
        | FILE STATISTICS
        |--------------------------------------------------------------------------
        */

        $totalFiles =
            $employee->files()
                ->count();


        $secureFiles =
            $employee->files()
                ->where(
                    'is_encrypted',
                    true
                )
                ->count();


        $sharedFiles =
            FileShare::where(
                'owner_id',
                $employee->id
            )
                ->where(
                    'status',
                    'active'
                )
                ->count();


        $sharedWithMe =
            FileShare::where(
                'shared_user_id',
                $employee->id
            )
                ->where(
                    'status',
                    'active'
                )
                ->count();


        /*
        |--------------------------------------------------------------------------
        | STORAGE USAGE
        |--------------------------------------------------------------------------
        */

        $storageLimit =
            200 * 1024 * 1024;

        $usedStorage = 0;


        $employeeFiles =
            $employee->files()
                ->get();


        foreach ($employeeFiles as $file) {

            if (
                !empty($file->file_path)
                &&
                Storage::exists(
                    $file->file_path
                )
            ) {

                try {

                    $usedStorage +=
                        Storage::size(
                            $file->file_path
                        );

                } catch (\Throwable $e) {

                    logger()->warning(
                        'Unable to calculate employee file size.',
                        [
                            'user_id' =>
                                $employee->id,

                            'file_id' =>
                                $file->id,

                            'file_path' =>
                                $file->file_path,

                            'error' =>
                                $e->getMessage(),
                        ]
                    );
                }
            }
        }


        $remainingStorage =
            max(
                0,
                $storageLimit - $usedStorage
            );


        $storagePercentage =
            $storageLimit > 0
                ? round(
                    (
                        $usedStorage
                        /
                        $storageLimit
                    ) * 100
                )
                : 0;


        $storagePercentage =
            min(
                100,
                $storagePercentage
            );


        /*
        |--------------------------------------------------------------------------
        | STORAGE PROGRESS COLOUR
        |--------------------------------------------------------------------------
        */

        if ($storagePercentage <= 60) {

            $storageColor =
                'bg-success';

        } elseif ($storagePercentage <= 85) {

            $storageColor =
                'bg-warning';

        } else {

            $storageColor =
                'bg-danger';
        }


        /*
        |--------------------------------------------------------------------------
        | LATEST DOCUMENT AI ANALYSIS
        |--------------------------------------------------------------------------
        |
        | This is separate from the behaviour AI risk above.
        |
        */

        $latestAnalysis =
            EmployeeFile::where(
                'user_id',
                $employee->id
            )
                ->latest()
                ->first();


        /*
        |--------------------------------------------------------------------------
        | DEFAULT DOCUMENT AI ANALYSIS VALUES
        |--------------------------------------------------------------------------
        */

        $analysisClassification =
            null;

        $analysisSensitivityScore =
            null;

        $analysisSensitivityLevel =
            null;

        $analysisDescription =
            null;

        $analysisRecommendation =
            null;

        $analysisFileName =
            null;

        $analysisDate =
            null;

        $analysisStatus =
            'No Analysis';


        /*
        |--------------------------------------------------------------------------
        | GET LATEST DOCUMENT ANALYSIS
        |--------------------------------------------------------------------------
        */

        if ($latestAnalysis) {

            $analysisClassification =
                $latestAnalysis->classification;

            $analysisSensitivityScore =
                $latestAnalysis->sensitivity_score;

            $analysisSensitivityLevel =
                $latestAnalysis->sensitivity_level;

            $analysisDescription =
                $latestAnalysis->ai_description;

            $analysisRecommendation =
                $latestAnalysis->ai_recommendation;

            $analysisFileName =
                $latestAnalysis->file_name;

            $analysisDate =
                $latestAnalysis->created_at;


            /*
            |--------------------------------------------------------------------------
            | DETERMINE DOCUMENT ANALYSIS STATUS
            |--------------------------------------------------------------------------
            */

            $latestClassification =
                strtolower(
                    (string)
                    $latestAnalysis->classification
                );


            if (
                in_array(
                    $latestClassification,
                    [
                        'internal',
                        'confidential'
                    ],
                    true
                )
            ) {

                if (
                    $latestAnalysis->approval_status
                    === 'Pending'
                ) {

                    $analysisStatus =
                        'Administrator Review';

                } elseif (
                    $latestAnalysis->approval_status
                    === 'Approved'
                ) {

                    $analysisStatus =
                        'Approved';

                } elseif (
                    $latestAnalysis->approval_status
                    === 'Rejected'
                ) {

                    $analysisStatus =
                        'Rejected';

                } else {

                    $analysisStatus =
                        'Administrator Review';
                }

            } else {

                $analysisStatus =
                    'Completed';
            }
        }


        /*
        |--------------------------------------------------------------------------
        | RECENT DOCUMENT AI ANALYSES
        |--------------------------------------------------------------------------
        */

        $recentAnalyses =
            EmployeeFile::where(
                'user_id',
                $employee->id
            )
                ->latest()
                ->take(5)
                ->get();


        /*
        |--------------------------------------------------------------------------
        | RETURN DASHBOARD
        |--------------------------------------------------------------------------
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

                'storageColor',

                'latestAnalysis',

                'analysisClassification',

                'analysisSensitivityScore',

                'analysisSensitivityLevel',

                'analysisDescription',

                'analysisRecommendation',

                'analysisFileName',

                'analysisDate',

                'analysisStatus',

                'recentAnalyses',

                'latestBehaviorPrediction',

                'behaviorRiskLevel',

                'behaviorRiskScore',

                'behaviorPrediction',

                'behaviorConfidence',

                'employeeSecurityStatus',

                'employeeSecurityClass',

                'employeeSecurityIcon'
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











        $totalFiles =



            $employee->files()->count();











        $secureFiles =



            $employee->files()



                ->where(



                    'is_encrypted',



                    true



                )



                ->count();











        $sharedFiles =



            FileShare::where(



                'owner_id',



                $employee->id



            )



            ->where(



                'status',



                'active'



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







            'name' =>



                'required|string|max:255',







            'email' => [



                'required',



                'email',



                Rule::unique('users')



                    ->ignore($employee->id),



            ],







        ]);











        $employee->update([







            'name' =>



                $request->name,







            'email' =>



                $request->email,







        ]);











        return redirect()



            ->route(



                'employee.profile'



            )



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











        $path =



            $request->file(



                'profile_photo'



            )->store(



                'profile_photos',



                'public'



            );











        $employee->profile_photo =



            $path;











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











        $employee->password =



            Hash::make(



                $request->password



            );











        $employee->save();











        return redirect()



            ->route(



                'employee.profile'



            )



            ->with(



                'success',



                'Password updated successfully.'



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

        $otpVerified =
            (bool) ($employee->otp_verified ?? false);

        $accountStatus =
            $employee->status ?? 'Unknown';

        $totalFiles =
            $employee->files()->count();

        $encryptedFiles =
            $employee->files()
                ->where(
                    'is_encrypted',
                    true
                )
                ->count();

        $storageLimitMb =
            (int) config(
                'cybershield.employee_storage_limit_mb'
            );

        $storageLimit =
            $storageLimitMb * 1024 * 1024;

        $usedStorage = 0;

        $files =
            $employee->files()->get();

        foreach ($files as $file) {

            if (empty($file->file_path)) {
                continue;
            }

            try {

                if (
                    Storage::exists(
                        $file->file_path
                    )
                ) {
                    $usedStorage +=
                        Storage::size(
                            $file->file_path
                        );
                }

            } catch (\Throwable $e) {

                logger()->warning(
                    'Unable to calculate employee settings storage usage.',
                    [
                        'user_id' =>
                            $employee->id,

                        'file_id' =>
                            $file->id,

                        'file_path' =>
                            $file->file_path,

                        'error' =>
                            $e->getMessage(),
                    ]
                );
            }
        }

        $remainingStorage =
            max(
                0,
                $storageLimit - $usedStorage
            );

        $storagePercentage =
            $storageLimit > 0
                ? round(
                    ($usedStorage / $storageLimit) * 100
                )
                : 0;

        $storagePercentage =
            min(
                100,
                $storagePercentage
            );

        $totalNotifications =
            Notification::where(
                'user_id',
                $employee->id
            )
                ->count();

        $unreadNotifications =
            Notification::where(
                'user_id',
                $employee->id
            )
                ->where(
                    'is_read',
                    false
                )
                ->count();

        return view(
            'employee.settings',
            compact(
                'employee',
                'otpVerified',
                'accountStatus',
                'totalFiles',
                'encryptedFiles',
                'usedStorage',
                'remainingStorage',
                'storageLimit',
                'storageLimitMb',
                'storagePercentage',
                'totalNotifications',
                'unreadNotifications'
            )
        );
    }


    public function accessRequests(Request $request)



{


    // Remove access-request records that expired more than 2 days ago.
    $this->purgeExpiredAccessRequests();



    /*



    |--------------------------------------------------------------------------



    | SELECTED REQUEST ID



    |--------------------------------------------------------------------------



    */







    $selectedRequestId = $request->query('request');



    $reviewRequest = $request->boolean('review');











    /*



    |--------------------------------------------------------------------------



    | FIND WHICH TABLE THE REQUEST BELONGS TO



    |--------------------------------------------------------------------------



    */







    $selectedRequest = null;



    $selectedRequestType = null;











    if ($selectedRequestId) {







        /*



        |--------------------------------------------------------------------------



        | FIRST:



        | Request made by another employee for MY file



        |--------------------------------------------------------------------------



        */







        $selectedRequest = AccessRequest::with([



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







            $selectedRequestType = 'owner';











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



        | SECOND:



        | Request made BY current employee



        |--------------------------------------------------------------------------



        */







        if (!$selectedRequest) {







            $selectedRequest = AccessRequest::with([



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







                $selectedRequestType = 'requester';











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



    | DETERMINE PAGE FOR MY ACCESS REQUESTS



    |--------------------------------------------------------------------------



    */







    $myRequestsPage = 1;











    if (



        $selectedRequest &&



        $selectedRequestType === 'requester'



    ) {







        $allRequestIds = AccessRequest::where(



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



                    $requestPosition / 10



                ) + 1;



        }







    }











    /*



    |--------------------------------------------------------------------------



    | DETERMINE PAGE FOR REQUESTS FOR MY FILES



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



                    $requestPosition / 10



                ) + 1;



        }







    }











    /*



    |--------------------------------------------------------------------------



    | MY ACCESS REQUESTS



    |--------------------------------------------------------------------------



    */







    $requests = AccessRequest::with([



        'file',



        'employee'



    ])



    ->where(



        'employee_id',



        Auth::id()



    )



    ->latest()



    ->paginate(



        10,



        ['*'],



        'my_requests_page',



        $myRequestsPage



    );











    /*



    |--------------------------------------------------------------------------



    | ATTACH SHARE INFORMATION



    |--------------------------------------------------------------------------



    */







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



    | REQUESTS FOR MY FILES



    |--------------------------------------------------------------------------



    */







    $ownerRequests = AccessRequest::with([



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



        10,



        ['*'],



        'owner_requests_page',



        $ownerRequestsPage



    );











    /*



    |--------------------------------------------------------------------------



    | ATTACH SHARE INFORMATION



    |--------------------------------------------------------------------------



    */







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











    /*



    |--------------------------------------------------------------------------



    | RETURN VIEW



    |--------------------------------------------------------------------------



    */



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
    | PURGE EXPIRED ACCESS REQUESTS AFTER 2 DAYS
    |--------------------------------------------------------------------------
    |
    | Only FileShare records created from an access request are considered.
    | Direct shares are not touched.
    |
    | Once an approved share has been expired for more than 2 days:
    | - related notifications are deleted
    | - the expired FileShare is deleted
    | - the matching approved AccessRequest is deleted
    |
    */
    private function purgeExpiredAccessRequests(): void
    {
        $cutoff = now()->subDays(2);

        $expiredShares = FileShare::where(
                'source',
                'access_request'
            )
            ->whereNotNull(
                'expiry_date'
            )
            ->where(
                'expiry_date',
                '<=',
                $cutoff
            )
            ->get();

        foreach ($expiredShares as $share) {

            DB::transaction(
                function () use ($share) {

                    $accessRequest =
                        AccessRequest::where(
                                'file_id',
                                $share->file_id
                            )
                            ->where(
                                'employee_id',
                                $share->shared_user_id
                            )
                            ->where(
                                'status',
                                'Approved'
                            )
                            ->where(
                                'reviewed_at',
                                '<=',
                                $share->created_at
                                    ? $share->created_at->copy()->addMinute()
                                    : now()
                            )
                            ->latest(
                                'reviewed_at'
                            )
                            ->first();

                    if ($accessRequest) {

                        Notification::where(
                            'access_request_id',
                            $accessRequest->id
                        )->delete();

                    }

                    $share->delete();

                    if ($accessRequest) {
                        $accessRequest->delete();
                    }
                }
            );
        }
    }


    /*



    |--------------------------------------------------------------------------



    | EMPLOYEE - Request Access



    |--------------------------------------------------------------------------



    */







    public function requestAccess(



        Request $request,



        $id



    ) {







        if (



            Auth::user()->status === 'Blocked'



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











        $file =



            EmployeeFile::findOrFail(



                $id



            );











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











        if (



            strtolower(



                $file->classification



            ) === 'public'



        ) {







            return back()



                ->with(



                    'error',



                    'Public files can be viewed directly.'



                );



        }











        /*



        |--------------------------------------------------------------------------



        | Confidential Files Must Be Approved



        |--------------------------------------------------------------------------



        */







        if (



            in_array(



                strtolower((string) $file->classification),



                ['internal', 'confidential'],



                true



            )



            &&



            $file->approval_status !== 'Approved'



        ) {







            return back()



                ->with(



                    'error',



                    'This protected file has not been approved by the Administrator.'



                );



        }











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











        $accessRequest = AccessRequest::create([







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





        app(UserBehaviorService::class)->record(

            Auth::user(),

            UserBehaviorService::ACCESS_REQUEST,

            $file

        );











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



                Auth::user()->name .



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



    */







    public function availableFiles()



    {



        $files = EmployeeFile::where(



                'user_id',



                '!=',



                Auth::id()



            )



            ->where(



                function ($query) {

                    // Public files are immediately available.



                    $query->where(



                        'classification',



                        'public'



                    )







                    // Internal and Confidential files appear only after

                    // Administrator approval and encryption.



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



                            );







                        }



                    );







                }



            )



            ->latest()



            ->paginate(10);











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



        $file = EmployeeFile::where(



                'id',



                $id



            )



            ->where(



                'classification',



                'public'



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







        $absolutePath = Storage::path($file->file_path);



        $extension = strtolower(

            $file->file_type

            ?: pathinfo($file->file_name, PATHINFO_EXTENSION)

        );



        $pdfFileName = pathinfo($file->file_name, PATHINFO_FILENAME) . '.pdf';







        /*

        |--------------------------------------------------------------------------

        | PUBLIC FILE VIEW

        |--------------------------------------------------------------------------

        |

        | Public files use one View button only.

        | The response is shown as PDF whenever possible so the browser's normal

        | PDF toolbar provides the download button automatically.

        |

        */



        if ($extension === 'pdf') {



            return response()->file(

                $absolutePath,

                [

                    'Content-Type' => 'application/pdf',

                    'Content-Disposition' => 'inline; filename="' . $pdfFileName . '"',

                ]

            );

        }







        try {



            if ($extension === 'docx') {



                $phpWord = PhpWordIOFactory::load($absolutePath);

                $tempHtml = tempnam(sys_get_temp_dir(), 'cybershield_public_docx\_');



                $writer = PhpWordIOFactory::createWriter($phpWord, 'HTML');

                $writer->save($tempHtml);



                $html = file_get_contents($tempHtml) ?: '';

                @unlink($tempHtml);



                return Pdf::loadHTML($html)

                    ->setPaper('a4')

                    ->stream($pdfFileName);

            }







            if (in_array($extension, ['xlsx', 'xls'], true)) {



                $spreadsheet = SpreadsheetIOFactory::load($absolutePath);

                $tempHtml = tempnam(sys_get_temp_dir(), 'cybershield_public_sheet\_');



                $writer = new SpreadsheetHtmlWriter($spreadsheet);

                $writer->save($tempHtml);



                $html = file_get_contents($tempHtml) ?: '';

                @unlink($tempHtml);



                return Pdf::loadHTML($html)

                    ->setPaper('a4', 'landscape')

                    ->stream($pdfFileName);

            }







            if ($extension === 'txt') {



                $text = file_get_contents($absolutePath) ?: '';



                $html = '<!doctype html><html><head><meta charset="UTF-8">'

                    . '<style>body{font-family:DejaVu Sans,sans-serif;font-size:12px;line-height:1.5;}'

                    . 'pre{white-space:pre-wrap;word-wrap:break-word;}</style></head><body><pre>'

                    . e($text)

                    . '</pre></body></html>';



                return Pdf::loadHTML($html)

                    ->setPaper('a4')

                    ->stream($pdfFileName);

            }







            if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {



                $mime = Storage::mimeType($file->file_path) ?: 'image/jpeg';

                $base64 = base64_encode(file_get_contents($absolutePath) ?: '');



                $html = '<!doctype html><html><head><meta charset="UTF-8">'

                    . '<style>body{margin:0;text-align:center;}img{max-width:100%;height:auto;}</style>'

                    . '</head><body><img src="data:' . e($mime) . ';base64,' . $base64 . '"></body></html>';



                return Pdf::loadHTML($html)

                    ->setPaper('a4')

                    ->stream($pdfFileName);

            }



        } catch (\Throwable $e) {



            logger()->warning(

                'CyberShield public preview PDF conversion failed.',

                [

                    'file_id' => $file->id,

                    'file_name' => $file->file_name,

                    'extension' => $extension,

                    'error' => $e->getMessage(),

                ]

            );

        }







        /*

        |--------------------------------------------------------------------------

        | FALLBACK

        |--------------------------------------------------------------------------

        | If a format cannot be converted to PDF, keep the existing inline browser

        | behaviour instead of blocking access to the Public file.

        */



        $content = Storage::get($file->file_path);



        return response($content)

            ->header(

                'Content-Type',

                Storage::mimeType($file->file_path)

                ?? 'application/octet-stream'

            )

            ->header(

                'Content-Disposition',

                'inline; filename="' . $file->file_name . '"'

            );



    }







    /*



    |--------------------------------------------------------------------------



    | EMPLOYEE - Download Public File



    |--------------------------------------------------------------------------



    */







    public function downloadPublicFile($id)



    {



        $file = EmployeeFile::where(



                'id',



                $id



            )



            ->where(



                'classification',



                'public'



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











        $downloadBytes = 0;



        try {



            $downloadBytes = (int) Storage::size(



                $file->file_path



            );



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



    | ADMIN - Employee History



    |--------------------------------------------------------------------------



    */







    public function history()



    {



                /*
        |--------------------------------------------------------------------------
        | 30-DAY HISTORY RETENTION
        |--------------------------------------------------------------------------
        |
        | Items are permanently deleted once they reach 30 days in History.
        |
        */
        $this->purgeExpiredHistory();

$employees =



            User::onlyTrashed()



                ->where(



                    'role',



                    'employee'



                )



                ->latest(



                    'deleted_at'



                )



                ->get();







        $files =



            EmployeeFile::onlyTrashed()



                ->with('user')



                ->latest(



                    'deleted_at'



                )



                ->get();







        $employeeCount = $employees->count();



        $fileCount = $files->count();







        return view(



            'admin.history',



            compact(



                'employees',



                'employeeCount',



                'files',



                'fileCount'



            )



        );



    }











    /*



    |--------------------------------------------------------------------------



    | ADMIN - Restore Employee



    |--------------------------------------------------------------------------



    */







    public function restoreEmployee($id)



    {



                // Expired items cannot be restored after the 30-day deadline.
        $this->purgeExpiredHistory();

$employee = User::onlyTrashed()



            ->where('role', 'employee')



            ->findOrFail($id);







        $employee->restore();







        return redirect()



            ->route('admin.history')



            ->with('success', 'Employee restored successfully.');



    }











    /*



    |--------------------------------------------------------------------------



    | ADMIN - Permanently Delete Employee



    |--------------------------------------------------------------------------



    */







    public function forceDeleteEmployee($id)



    {



        $employee = User::onlyTrashed()



            ->where('role', 'employee')



            ->findOrFail($id);







        $employee->forceDelete();







        return redirect()



            ->route('admin.history')



            ->with('success', 'Employee permanently deleted successfully.');



    }











    /*



    |--------------------------------------------------------------------------



    | ADMIN - Restore Deleted File



    |--------------------------------------------------------------------------



    */







    public function restoreFile($id)



    {



                // Expired items cannot be restored after the 30-day deadline.
        $this->purgeExpiredHistory();

$file = EmployeeFile::onlyTrashed()



            ->findOrFail($id);







        $file->restore();







        return redirect()



            ->route('admin.history')



            ->with('success', 'File restored successfully.');



    }











    /*



    |--------------------------------------------------------------------------



    | ADMIN - Permanently Delete File



    |--------------------------------------------------------------------------



    */







    public function forceDeleteFile($id)



    {



        $file = EmployeeFile::onlyTrashed()



            ->findOrFail($id);







        if (



            !empty($file->file_path) &&



            Storage::exists($file->file_path)



        ) {



            Storage::delete($file->file_path);



        }







        $file->forceDelete();







        return redirect()



            ->route('admin.history')



            ->with('success', 'File permanently deleted successfully.');



    }











    
    /*
    |--------------------------------------------------------------------------
    | PURGE EXPIRED HISTORY ITEMS
    |--------------------------------------------------------------------------
    |
    | Retention is exactly 30 days from deleted_at.
    | Files are also removed from physical storage before force deleting.
    |
    */

    private function purgeExpiredHistory(): void
    {
        $cutoff = now()->subDays(30);

        $expiredFiles = EmployeeFile::onlyTrashed()
            ->where('deleted_at', '<=', $cutoff)
            ->get();

        foreach ($expiredFiles as $file) {
            try {
                if (
                    !empty($file->file_path) &&
                    Storage::exists($file->file_path)
                ) {
                    Storage::delete($file->file_path);
                }
            } catch (\Throwable $e) {
                logger()->warning(
                    'Expired history file could not be removed from storage.',
                    [
                        'file_id' => $file->id,
                        'file_path' => $file->file_path,
                        'message' => $e->getMessage(),
                    ]
                );
            }

            $file->forceDelete();
        }

        $expiredEmployees = User::onlyTrashed()
            ->where('role', 'employee')
            ->where('deleted_at', '<=', $cutoff)
            ->get();

        foreach ($expiredEmployees as $employee) {
            try {
                $employee->forceDelete();
            } catch (\Throwable $e) {
                logger()->warning(
                    'Expired employee history record could not be permanently deleted.',
                    [
                        'employee_id' => $employee->id,
                        'message' => $e->getMessage(),
                    ]
                );
            }
        }
    }


/*



    |--------------------------------------------------------------------------



    | EMPLOYEE - File Access Requests



    |--------------------------------------------------------------------------



    */







    public function fileRequests($id)



    {
        $this->purgeExpiredAccessRequests();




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

        /*
        |--------------------------------------------------------------------------
        | CYBERSHIELD_CONFIDENTIAL_VIEW_ONLY_BACKEND
        |--------------------------------------------------------------------------
        |
        | Confidential files have only one employee permission:
        | View Only.
        |
        */

        if (
            strtolower(
                trim(
                    (string) $file->classification
                )
            ) === 'confidential'
            &&
            $request->permission !== 'view'
        ) {

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Confidential files can only be granted View Only access.'
                );

        }






        /*



        |--------------------------------------------------------------------------



        | Confidential Files Are View Only



        |--------------------------------------------------------------------------



        |



        | Confidential documents must never be granted Download permission.



        | Internal documents may still use View Only or Download Only.



        |



        */







        if (



            strtolower(



                (string) $file->classification



            ) === 'confidential'



            &&



            $request->permission !== 'view'



        ) {







            return back()



                ->with(



                    'error',



                    'Confidential files are View Only. Download permission cannot be granted.'



                );



        }











        /*



        |--------------------------------------------------------------------------



        | Confidential File Must Be Administrator Approved



        |--------------------------------------------------------------------------



        */







        if (



            in_array(



                strtolower((string) $file->classification),



                ['internal', 'confidential'],



                true



            )



            &&



            $file->approval_status !== 'Approved'



        ) {







            return back()



                ->with(



                    'error',



                    'This protected file has not been approved by the Administrator.'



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



        | Start Time Validation



        |--------------------------------------------------------------------------



        |



        | HTML time inputs submit hours and minutes only. For example, choosing



        | 01:56 becomes 01:56:00. If the form is submitted at 01:56:20,



        | isPast() would incorrectly treat the selected current minute as past.



        | Compare at minute precision instead.



        |



        */







        if (



            $start->lt(



                now()->startOfMinute()



            )



        ) {







            return back()



                ->with(



                    'error',



                    'The access start date and time cannot be earlier than the current time.'



                );



        }











        if ($expiry->lessThanOrEqualTo($start)) {







            return back()



                ->with(



                    'error',



                    'The expiry date and time must be after the access start date and time.'



                );



        }











        if ($expiry->isPast()) {







            return back()



                ->with(



                    'error',



                    'The expiry date and time must be in the future.'



                );



        }











        /*



        |--------------------------------------------------------------------------



        | Generate One-Time Secure Access Key



        |--------------------------------------------------------------------------



        |



        | This is NOT the AES-256 file encryption key.



        | The actual AES key remains protected inside Laravel/MySQL.



        |



        */







        $rawKey = strtoupper(



            bin2hex(



                random_bytes(6)



            )



        );







        $oneTimeKey =



            'CS-' .



            substr($rawKey, 0, 4) .



            '-' .



            substr($rawKey, 4, 4) .



            '-' .



            substr($rawKey, 8, 4);











        /*



        |--------------------------------------------------------------------------



        | Requesting Employee



        |--------------------------------------------------------------------------



        */







        $requestingEmployee =



            User::where(



                'id',



                $accessRequest->employee_id



            )



            ->where(



                'role',



                'employee'



            )



            ->firstOrFail();











        /*



        |--------------------------------------------------------------------------



        | Create Share + Send Gmail + Complete Approval



        |--------------------------------------------------------------------------



        */







        try {







            $share = DB::transaction(

                function () use (



                    $request,



                    $accessRequest,



                    $file,



                    $start,



                    $expiry,



                    $requestingEmployee,



                    $oneTimeKey



                ) {







                    $share = FileShare::create([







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



                        'source' =>



                            'access_request',







                        /*



                        | Store only the HASH.



                        | The plain one-time key exists only long enough



                        | to be emailed to the requester.



                        */







                        'one_time_key_hash' =>



                            Hash::make(



                                $oneTimeKey



                            ),







                        'key_attempted_at' =>



                            null,







                        'key_attempt_count' =>



                            0,







                        'key_locked_at' =>



                            null,







                        'key_used_at' =>



                            null,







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



                    | Resolve Owner's New Access Request Notification



                    |--------------------------------------------------------------------------



                    */







                    Notification::where(



                            'user_id',



                            Auth::id()



                        )



                        ->where(



                            'access_request_id',



                            $accessRequest->id



                        )



                        ->where(



                            'title',



                            'New Access Request'



                        )



                        ->where(



                            'is_resolved',



                            false



                        )



                        ->update([



                            'is_resolved' =>



                                true,







                            'resolved_at' =>



                                now(),



                        ]);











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



                            '. A one-time access key has been sent to your registered email address. Approved downloads are delivered as encrypted CyberShield packages, not plaintext files.',







                        'type' =>



                            'success',







                    ]);




                    return $share;

                }

            );
            /*
            |--------------------------------------------------------------------------
            | Send One-Time Key AFTER Approval Is Committed
            |--------------------------------------------------------------------------
            |
            | Important:
            | Email failure must not undo a valid owner approval.
            | The request/share are already committed at this point.
            */
            Mail::to(
                $requestingEmployee->email
            )->send(
                new FileAccessOneTimeKeyMail(
                    $requestingEmployee,
                    $file,
                    $share,
                    $oneTimeKey
                )
            );

        } catch (\Throwable $e) {







            logger()->error(



                'Access request key email failed after approval: ' .



                $e->getMessage()



            );







            return back()



                ->with(



                    'error',



                    'Access was approved, but the one-time access key email could not be sent. Ask the employee to use Generate & Send New Access Key from My Requests.'



                );



        }











        return back()



            ->with(



                'success',



                'Access request approved. A one-time access key was sent to the employee registered email address.'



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











        $file =



            EmployeeFile::findOrFail(



                $accessRequest->file_id



            );











        if (



            $file->user_id !=



            Auth::id()



        ) {







            abort(403);



        }











        $accessRequest->status =



            'Rejected';











        $accessRequest->reviewed_by =



            Auth::id();











        $accessRequest->reviewed_at =



            now();







        $accessRequest->save();





        $requestingEmployee = User::find($accessRequest->employee_id);



        if ($requestingEmployee) {



            app(UserBehaviorService::class)->record(



                $requestingEmployee,



                UserBehaviorService::ACCESS_REQUEST_REJECTED,



                $file



            );



        }











        /*



        |--------------------------------------------------------------------------



        | Resolve Owner's New Access Request Notification



        |--------------------------------------------------------------------------



        */







        Notification::where(



                'user_id',



                Auth::id()



            )



            ->where(



                'access_request_id',



                $accessRequest->id



            )



            ->where(



                'title',



                'New Access Request'



            )



            ->where(



                'is_resolved',



                false



            )



            ->update([



                'is_resolved' =>



                    true,







                'resolved_at' =>



                    now(),



            ]);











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

a