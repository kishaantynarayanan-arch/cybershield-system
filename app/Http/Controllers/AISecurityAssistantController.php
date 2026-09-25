<?php







namespace App\Http\Controllers;







use App\Models\User;



use App\Models\SecurityAlert;



use App\Models\BehaviorPrediction;



use App\Models\EmployeeFile;



use App\Models\UserActivityLog;



use App\Models\AccessRequest;



use Illuminate\Http\Request;



use Barryvdh\DomPDF\Facade\Pdf;



use Carbon\Carbon;







class AISecurityAssistantController extends Controller



{



    /*



    |--------------------------------------------------------------------------



    | AI SECURITY ASSISTANT DASHBOARD



    |--------------------------------------------------------------------------



    */



    public function index(Request $request)



    {
        $requestedAlertId = (int) $request->query('alert_id', 0);




        $employees = User::where('role', 'employee')



            ->orderBy('name')



            ->get();







        $alerts = SecurityAlert::with(['employee', 'file'])



            ->whereIn('alert_type', ['AI Behaviour Anomaly', 'Malicious File Detected'])



            ->latest()



            ->take(20)



            ->get();







        $securityAlerts = SecurityAlert::with(['employee', 'file'])
            ->whereIn('alert_type', [
                'AI Behaviour Anomaly',
                'Malicious File Detected',
            ])
            ->where(function ($query) use ($requestedAlertId) {
                $query->whereIn('status', [
                    'New',
                    'Investigated',
                ]);

                if ($requestedAlertId > 0) {
                    $query->orWhere('id', $requestedAlertId);
                }
            })
            ->latest()
            ->get();







        $totalEmployees = User::where('role', 'employee')->count();







        $blockedAccounts = User::where('role', 'employee')



            ->where('status', 'Blocked')



            ->count();







        $totalAlerts = SecurityAlert::where(



            'alert_type',



            'AI Behaviour Anomaly'



        )->count();







        $activeAlerts = SecurityAlert::where(



            'alert_type',



            'AI Behaviour Anomaly'



        )



            ->whereIn('status', [



                'New',



                'Alert',



                'Pending',



                'Active',



            ])



            ->count();







        $highRiskAlerts = SecurityAlert::where(



            'alert_type',



            'AI Behaviour Anomaly'



        )



            ->where('sensitivity_level', 'High')



            ->count();







        $graphLabels = [];



        $normalBehaviour = [];



        $suspiciousBehaviour = [];







        for ($i = 6; $i >= 0; $i--) {



            $date = Carbon::now()->subDays($i)->startOfDay();



            $endOfDay = $date->copy()->endOfDay();







            $graphLabels[] = $date->format('d M');







            $normalBehaviour[] = BehaviorPrediction::whereBetween(



                'predicted_at',



                [$date, $endOfDay]



            )



                ->where('prediction', 'Normal')



                ->count();







            $suspiciousBehaviour[] = BehaviorPrediction::whereBetween(



                'predicted_at',



                [$date, $endOfDay]



            )



                ->where('prediction', 'Suspicious')



                ->count();



        }







        $normalActivity = $normalBehaviour;



        $alertActivity = $suspiciousBehaviour;







        return view('admin.ai-security-assistant', compact(



            'employees',



            'alerts',



            'securityAlerts',



            'totalEmployees',



            'blockedAccounts',



            'totalAlerts',



            'activeAlerts',



            'highRiskAlerts',



            'graphLabels',



            'normalActivity',



            'alertActivity',



            'normalBehaviour',



            'suspiciousBehaviour',
            'requestedAlertId'



        ));



    }







    /*



    |--------------------------------------------------------------------------



    | LIVE SECURITY GRAPH DATA



    |--------------------------------------------------------------------------



    */



    public function liveGraphData()



    {



        $graphLabels = [];



        $normalBehaviour = [];



        $suspiciousBehaviour = [];







        for ($i = 6; $i >= 0; $i--) {



            $date = Carbon::now()->subDays($i)->startOfDay();



            $endOfDay = $date->copy()->endOfDay();







            $graphLabels[] = $date->format('d M');







            $normalBehaviour[] = BehaviorPrediction::whereBetween(



                'predicted_at',



                [$date, $endOfDay]



            )



                ->where('prediction', 'Normal')



                ->count();







            $suspiciousBehaviour[] = BehaviorPrediction::whereBetween(



                'predicted_at',



                [$date, $endOfDay]



            )



                ->where('prediction', 'Suspicious')



                ->count();



        }







        $totalAlerts = SecurityAlert::where(



            'alert_type',



            'AI Behaviour Anomaly'



        )->count();







        $activeAlerts = SecurityAlert::where(



            'alert_type',



            'AI Behaviour Anomaly'



        )



            ->whereIn('status', [



                'New',



                'Alert',



                'Pending',



                'Active',



            ])



            ->count();







        $highRiskAlerts = SecurityAlert::where(



            'alert_type',



            'AI Behaviour Anomaly'



        )



            ->where('sensitivity_level', 'High')



            ->count();







        return response()->json([



            'success' => true,



            'labels' => $graphLabels,



            'normalBehaviour' => $normalBehaviour,



            'suspiciousBehaviour' => $suspiciousBehaviour,



            'normalActivity' => $normalBehaviour,



            'alertActivity' => $suspiciousBehaviour,



            'totalAlerts' => $totalAlerts,



            'activeAlerts' => $activeAlerts,



            'highRiskAlerts' => $highRiskAlerts,



            'updatedAt' => now()->format('H:i:s'),



        ]);



    }







    /*



    |--------------------------------------------------------------------------



    | ACCESS CONTROL REPORT



    |--------------------------------------------------------------------------



    */



    public function accessControlReport(Request $request)

    {

        [$period, $start, $end] =

            $this->resolvePeriod($request);



        $reportData =

            $this->buildAccessControlReportData(

                $start,

                $end,

                $period

            );



        return view(

            'admin.ai-reports.access-control',

            array_merge(

                [

                    'period' => $period,

                    'start' => $start,

                    'end' => $end,

                ],

                $reportData

            )

        );

    }





    public function downloadAccessControlReport(Request $request)

    {

        [$period, $start, $end] =

            $this->resolvePeriod($request);



        $reportData =

            $this->buildAccessControlReportData(

                $start,

                $end,

                $period

            );



        $pdf = Pdf::loadView(

            'admin.ai-reports.pdf.access-control',

            array_merge(

                [

                    'period' => $period,

                    'start' => $start,

                    'end' => $end,

                ],

                $reportData

            )

        );



        return $pdf->download(

            'CyberShield_Access_Control_' .

            $period .

            '_' .

            now()->format('Ymd_His') .

            '.pdf'

        );

    }





    /*



    |--------------------------------------------------------------------------



    | EMPLOYEE SECURITY REPORT



    |--------------------------------------------------------------------------



    */



    public function employeeReport(Request $request)



    {



        $employees = User::where('role', 'employee')



            ->orderBy('name')



            ->get();







        return view('admin.employee-security-report', [



            'employees' => $employees,



            'employee' => null,



            'period' => $this->sanitizePeriod($request->input('period', 'week')),



            'start' => null,



            'end' => null,



            'predictions' => collect(),



            'latestPrediction' => null,



            'predictionStats' => $this->emptyPredictionStats(),



            'activitySummary' => $this->emptyActivitySummary(),



            'riskTrendLabels' => [],



            'riskTrendValues' => [],
            'effectivePrediction' => 'No Data',
            'effectiveRiskLevel' => 'No Data',
            'effectiveRiskScore' => 0,
            'effectiveRiskReason' => null,
            'securityOverrideActive' => false,



        ]);



    }







    public function employeeAnalysis(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:users,id',
            'period' => 'nullable|in:day,week,month',
        ]);

        [$period, $start, $end] = $this->resolvePeriod($request);

        $employee = User::where('role', 'employee')
            ->findOrFail($request->employee_id);

        $employees = User::where('role', 'employee')
            ->orderBy('name')
            ->get();

        $predictions = BehaviorPrediction::where('user_id', $employee->id)
            ->whereBetween('predicted_at', [$start, $end])
            ->orderBy('predicted_at')
            ->get();

        $latestPrediction = $predictions->last();
        $predictionStats = $this->predictionStats($predictions);

        $activeMalwareAlert = SecurityAlert::where('employee_id', $employee->id)
            ->where('alert_type', 'Malicious File Detected')
            ->whereIn('status', ['New', 'Alert', 'Pending', 'Active', 'Open'])
            ->latest()
            ->first();

        $effectivePrediction = $latestPrediction->prediction ?? 'No Data';
        $effectiveRiskLevel = $latestPrediction->risk_level ?? 'No Data';
        $effectiveRiskScore = round((float) ($latestPrediction->risk_score ?? 0), 2);
        $effectiveRiskReason = null;
        $securityOverrideActive = false;

        if ($activeMalwareAlert) {
            $effectivePrediction = 'Suspicious';
            $effectiveRiskLevel = 'High';
            $effectiveRiskScore = 100;
            $effectiveRiskReason = $activeMalwareAlert->description;
            $securityOverrideActive = true;
        }

        $activitySummary = $this->employeeActivitySummary(
            $employee->id,
            $start,
            $end
        );

        $activitySummary['malware_detected'] =
            UserActivityLog::where('user_id', $employee->id)
                ->where('event_type', 'malware_detected_upload')
                ->whereBetween('created_at', [$start, $end])
                ->count();

        $riskTrendLabels = [];
        $riskTrendValues = [];

        foreach ($predictions as $row) {
            $score = round((float) $row->risk_score, 2);

            if (
                $activeMalwareAlert &&
                $row->predicted_at &&
                $row->predicted_at->greaterThanOrEqualTo($activeMalwareAlert->created_at)
            ) {
                $score = 100;
            }

            $riskTrendLabels[] = $period === 'day'
                ? optional($row->predicted_at)->format('H:i')
                : optional($row->predicted_at)->format('d M');

            $riskTrendValues[] = $score;
        }

        if ($activeMalwareAlert) {
            $riskTrendLabels[] = $period === 'day'
                ? optional($activeMalwareAlert->created_at)->format('H:i')
                : optional($activeMalwareAlert->created_at)->format('d M');
            $riskTrendValues[] = 100;

            $riskTrendLabels[] = $period === 'day'
                ? now()->format('H:i')
                : now()->format('d M');
            $riskTrendValues[] = 100;
        }

        return view(
            'admin.employee-security-report',
            compact(
                'employees',
                'employee',
                'period',
                'start',
                'end',
                'predictions',
                'latestPrediction',
                'predictionStats',
                'activitySummary',
                'riskTrendLabels',
                'riskTrendValues',
                'effectivePrediction',
                'effectiveRiskLevel',
                'effectiveRiskScore',
                'effectiveRiskReason',
                'securityOverrideActive'
            )
        );
    }







    public function downloadEmployeeSecurityReport(Request $request)



    {



        $request->validate([



            'employee_id' => 'required|exists:users,id',



            'period' => 'nullable|in:day,week,month',



        ]);







        [$period, $start, $end] = $this->resolvePeriod($request);







        $employee = User::where('role', 'employee')



            ->findOrFail($request->employee_id);







        $predictions = BehaviorPrediction::where(



            'user_id',



            $employee->id



        )



            ->whereBetween('predicted_at', [$start, $end])



            ->orderByDesc('predicted_at')



            ->get();







        $latestPrediction = $predictions->first();



        $predictionStats = $this->predictionStats($predictions);



        $activitySummary = $this->employeeActivitySummary(



            $employee->id,



            $start,



            $end



        );







        $pdf = Pdf::loadView(



            'admin.ai-reports.pdf.employee-security',



            compact(



                'employee',



                'period',



                'start',



                'end',



                'predictions',



                'latestPrediction',



                'predictionStats',



                'activitySummary'



            )



        );







        return $pdf->download(



            'CyberShield_Employee_Security_' .



            $employee->id .



            '_' .



            $period .



            '_' .



            now()->format('Ymd_His') .



            '.pdf'



        );



    }







    /*



    |--------------------------------------------------------------------------



    | USER BEHAVIOUR REPORT



    |--------------------------------------------------------------------------



    */



    public function threatReport(Request $request)



    {



        [$period, $start, $end] = $this->resolvePeriod($request);







        $employees = User::where('role', 'employee')



            ->orderBy('name')



            ->get();







        $predictions = BehaviorPrediction::with('user')



            ->whereBetween('predicted_at', [$start, $end])



            ->latest('predicted_at')



            ->get();







        $statistics = [



            'employees' => $employees->count(),



            'total' => $predictions->count(),



            'normal' => $predictions->where('prediction', 'Normal')->count(),



            'suspicious' => $predictions->where('prediction', 'Suspicious')->count(),



            'low' => $predictions->where('risk_level', 'Low')->count(),



            'medium' => $predictions->where('risk_level', 'Medium')->count(),



            'high' => $predictions->where('risk_level', 'High')->count(),



        ];







        $employeeBehaviour = $employees



            ->map(function ($employee) use ($predictions) {



                $items = $predictions->where('user_id', $employee->id);



                $latest = $items->sortByDesc('predicted_at')->first();







                return [



                    'employee' => $employee,



                    'latest' => $latest,



                    'total' => $items->count(),



                    'normal' => $items->where('prediction', 'Normal')->count(),



                    'suspicious' => $items->where('prediction', 'Suspicious')->count(),



                    'average_risk' => $items->count() > 0



                        ? round((float) $items->avg('risk_score'), 2)



                        : 0,



                ];



            })



            ->sortByDesc('average_risk')



            ->values();







        return view('admin.ai-reports.threat', compact(



            'period',



            'start',



            'end',



            'statistics',



            'employeeBehaviour',



            'predictions'



        ));



    }







    public function downloadThreatReport(Request $request)



    {



        [$period, $start, $end] = $this->resolvePeriod($request);







        $employees = User::where('role', 'employee')



            ->orderBy('name')



            ->get();







        $predictions = BehaviorPrediction::with('user')



            ->whereBetween('predicted_at', [$start, $end])



            ->latest('predicted_at')



            ->get();







        $statistics = [



            'employees' => $employees->count(),



            'total' => $predictions->count(),



            'normal' => $predictions->where('prediction', 'Normal')->count(),



            'suspicious' => $predictions->where('prediction', 'Suspicious')->count(),



            'low' => $predictions->where('risk_level', 'Low')->count(),



            'medium' => $predictions->where('risk_level', 'Medium')->count(),



            'high' => $predictions->where('risk_level', 'High')->count(),



        ];







        $employeeBehaviour = $employees



            ->map(function ($employee) use ($predictions) {



                $items = $predictions->where('user_id', $employee->id);



                $latest = $items->sortByDesc('predicted_at')->first();







                return [



                    'employee' => $employee,



                    'latest' => $latest,



                    'total' => $items->count(),



                    'normal' => $items->where('prediction', 'Normal')->count(),



                    'suspicious' => $items->where('prediction', 'Suspicious')->count(),



                    'average_risk' => $items->count() > 0



                        ? round((float) $items->avg('risk_score'), 2)



                        : 0,



                ];



            })



            ->sortByDesc('average_risk')



            ->values();







        $pdf = Pdf::loadView(



            'admin.ai-reports.pdf.user-behaviour',



            compact(



                'period',



                'start',



                'end',



                'statistics',



                'employeeBehaviour',



                'predictions'



            )



        );







        return $pdf->download(



            'CyberShield_User_Behaviour_' .



            $period .



            '_' .



            now()->format('Ymd_His') .



            '.pdf'



        );



    }







    /*



    |--------------------------------------------------------------------------



    | FILE SECURITY REPORT



    |--------------------------------------------------------------------------



    */



    public function fileSecurityReport(Request $request)



    {



        [$period, $start, $end] = $this->resolvePeriod($request);







        $files = EmployeeFile::with('user')



            ->whereBetween('created_at', [$start, $end])



            ->latest()



            ->get();







        $statistics = $this->fileStatistics($files);







        return view('admin.ai-reports.file', compact(



            'period',



            'start',



            'end',



            'files',



            'statistics'



        ));



    }







    public function downloadFileSecurityReport(Request $request)



    {



        [$period, $start, $end] = $this->resolvePeriod($request);







        $files = EmployeeFile::with('user')



            ->whereBetween('created_at', [$start, $end])



            ->latest()



            ->get();







        $statistics = $this->fileStatistics($files);







        $pdf = Pdf::loadView(



            'admin.ai-reports.pdf.file-security',



            compact(



                'period',



                'start',



                'end',



                'files',



                'statistics'



            )



        );







        return $pdf->download(



            'CyberShield_File_Security_' .



            $period .



            '_' .



            now()->format('Ymd_His') .



            '.pdf'



        );



    }







    /*



    |--------------------------------------------------------------------------



    | SECURITY ALERT VIEWED



    |--------------------------------------------------------------------------



    */



    public function markAlertAsViewed($id)
    {
        $alert = SecurityAlert::whereIn(
            'alert_type',
            [
                'AI Behaviour Anomaly',
                'Malicious File Detected',
            ]
        )->findOrFail($id);

        $alert->viewed_at = now();

        if (strtolower((string) $alert->status) === 'new') {
            $alert->status = 'Investigated';
        }

        $alert->save();

        return redirect()
            ->route(
                'admin.ai.assistant',
                ['alert_id' => $alert->id]
            )
            ->with(
                'success',
                'Security alert acknowledged. Review the details, then resolve the alert or block the employee if required.'
            );
    }







    /*



    |--------------------------------------------------------------------------



    | HELPERS



    |--------------------------------------------------------------------------



    */



    private function sanitizePeriod(?string $period): string



    {



        return in_array(



            $period,



            ['day', 'week', 'month'],



            true



        ) ? $period : 'week';



    }







    private function resolvePeriod(Request $request): array



    {



        $period = $this->sanitizePeriod(



            $request->input('period', 'week')



        );







        $end = now()->endOfDay();







        if ($period === 'day') {



            $start = now()->subDay()->startOfHour();



        } elseif ($period === 'month') {



            $start = now()->subMonth()->startOfDay();



        } else {



            $start = now()->subWeek()->startOfDay();



        }







        return [$period, $start, $end];



    }







    private function emptyPredictionStats(): array



    {



        return [



            'total' => 0,



            'normal' => 0,



            'suspicious' => 0,



            'high' => 0,



            'medium' => 0,



            'low' => 0,



            'averageRisk' => 0,



            'averageConfidence' => 0,



        ];



    }







    private function predictionStats($predictions): array



    {



        if ($predictions->count() === 0) {



            return $this->emptyPredictionStats();



        }







        return [



            'total' => $predictions->count(),



            'normal' => $predictions->where('prediction', 'Normal')->count(),



            'suspicious' => $predictions->where('prediction', 'Suspicious')->count(),



            'high' => $predictions->where('risk_level', 'High')->count(),



            'medium' => $predictions->where('risk_level', 'Medium')->count(),



            'low' => $predictions->where('risk_level', 'Low')->count(),



            'averageRisk' => round((float) $predictions->avg('risk_score'), 2),



            'averageConfidence' => round((float) $predictions->avg('confidence'), 2),



        ];



    }







    private function emptyActivitySummary(): array



    {



        return [



            'successful_logins' => 0,



            'failed_logins' => 0,



            'uploads' => 0,



            'downloads' => 0,



            'deletes' => 0,



            'permission_denied' => 0,



            'failed_keys' => 0,



            'new_ip' => 0,



            'new_device' => 0,



        ];



    }







    private function employeeActivitySummary(



        int $userId,



        Carbon $start,



        Carbon $end



    ): array {



        $logs = UserActivityLog::where(



            'user_id',



            $userId



        )



            ->whereBetween('created_at', [$start, $end])



            ->get();







        return [



            'successful_logins' => $logs->where('event_type', 'login_success')->count(),



            'failed_logins' => $logs->where('event_type', 'login_failed')->count(),



            'uploads' => $logs->where('event_type', 'file_upload')->count(),



            'downloads' => $logs->where('event_type', 'file_download')->count(),



            'deletes' => $logs->where('event_type', 'file_delete')->count(),



            'permission_denied' => $logs->where('event_type', 'permission_denied')->count(),



            'failed_keys' => $logs->where('event_type', 'failed_key')->count(),



            'new_ip' => $logs->where('is_new_ip', true)->count(),



            'new_device' => $logs->where('is_new_device', true)->count(),



        ];



    }







    private function fileStatistics($files): array



    {



        return [



            'total' => $files->count(),



            'public' => $files->filter(



                fn ($file) =>



                    strtolower((string) $file->classification) === 'public'



            )->count(),



            'internal' => $files->filter(



                fn ($file) =>



                    strtolower((string) $file->classification) === 'internal'



            )->count(),



            'confidential' => $files->filter(



                fn ($file) =>



                    strtolower((string) $file->classification) === 'confidential'



            )->count(),



            'encrypted' => $files->where('is_encrypted', true)->count(),



            'approved' => $files->where('approval_status', 'Approved')->count(),



            'rejected' => $files->where('approval_status', 'Rejected')->count(),



            'pending' => $files->where('approval_status', 'Pending')->count(),



            'clean' => $files->where('malware_status', 'Clean')->count(),



            'malicious' => $files->where('malware_status', 'Malicious')->count(),



            'malware_pending' => $files->where('malware_status', 'Pending')->count(),



            'malware_error' => $files->where('malware_status', 'Error')->count(),



        ];



    }







    private function buildAccessControlReportData(

        Carbon $start,

        Carbon $end,

        string $period

    ): array {

        $accessRequests =

            AccessRequest::with(['employee', 'file'])

                ->whereBetween(

                    'created_at',

                    [$start, $end]

                )

                ->latest()

                ->get();





        $activity =

            UserActivityLog::whereBetween(

                'created_at',

                [$start, $end]

            )

                ->whereIn(

                    'event_type',

                    [

                        'access_request',

                        'access_request_rejected',

                        'permission_denied',

                        'failed_key',

                        'direct_share',

                        'protected_view',

                        'file_download',

                    ]

                )

                ->latest()

                ->get();





        /*

        |--------------------------------------------------------------------------

        | Resolve Classification From Actual File

        |--------------------------------------------------------------------------

        */



        $fileIds =

            $activity

                ->pluck('file_id')

                ->filter()

                ->unique()

                ->values();





        $fileMap =

            EmployeeFile::withTrashed()

                ->whereIn(

                    'id',

                    $fileIds

                )

                ->get()

                ->keyBy('id');





        $protectedActivity =

            $activity

                ->whereIn(

                    'event_type',

                    [

                        'protected_view',

                        'file_download',

                    ]

                )

                ->map(function ($row) use ($fileMap) {



                    $linkedFile =

                        $row->file_id

                            ? $fileMap->get(

                                $row->file_id

                            )

                            : null;



                    $classification =

                        $linkedFile

                            ? $linkedFile->classification

                            : $row->classification;



                    $row->resolved_classification =

                        strtolower(

                            trim(

                                (string) $classification

                            )

                        );



                    return $row;

                });





        $internalAccess =

            $protectedActivity

                ->filter(function ($row) {

                    return

                        $row->resolved_classification

                        === 'internal';

                })

                ->count();





        $confidentialAccess =

            $protectedActivity

                ->filter(function ($row) {

                    return

                        $row->resolved_classification

                        === 'confidential';

                })

                ->count();





        $otherProtectedAccess =

            $protectedActivity

                ->filter(function ($row) {

                    return !in_array(

                        $row->resolved_classification,

                        [

                            'internal',

                            'confidential',

                        ],

                        true

                    );

                })

                ->count();





        $employeeMap =

            User::whereIn(

                'id',

                $activity

                    ->pluck('user_id')

                    ->filter()

                    ->unique()

                    ->values()

            )

                ->get()

                ->keyBy('id');





        $stats = [

            'submitted' =>

                $accessRequests->count(),



            'approved' =>

                $accessRequests

                    ->where(

                        'status',

                        'Approved'

                    )

                    ->count(),



            'rejected' =>

                $accessRequests

                    ->where(

                        'status',

                        'Rejected'

                    )

                    ->count(),



            'pending' =>

                $accessRequests

                    ->where(

                        'status',

                        'Pending'

                    )

                    ->count(),



            'permission_denied' =>

                $activity

                    ->where(

                        'event_type',

                        'permission_denied'

                    )

                    ->count(),



            'failed_key' =>

                $activity

                    ->where(

                        'event_type',

                        'failed_key'

                    )

                    ->count(),



            'direct_share' =>

                $activity

                    ->where(

                        'event_type',

                        'direct_share'

                    )

                    ->count(),



            'internal_access' =>

                $internalAccess,



            'confidential_access' =>

                $confidentialAccess,



            'other_protected_access' =>

                $otherProtectedAccess,



            'protected_access_total' =>

                $protectedActivity->count(),

        ];





        $trend =

            $this->buildAccessTrend(

                $start,

                $end,

                $period

            );





        return [

            'accessRequests' =>

                $accessRequests,



            'activity' =>

                $activity,



            'protectedActivity' =>

                $protectedActivity,



            'employeeMap' =>

                $employeeMap,



            'stats' =>

                $stats,



            'trend' =>

                $trend,

        ];

    }





    private function buildAccessTrend(



        Carbon $start,



        Carbon $end,



        string $period



    ): array {



        $labels = [];



        $permissionDenied = [];



        $failedKeys = [];







        if ($period === 'day') {



            $cursor = $start->copy()->startOfHour();



            $last = $end->copy()->endOfHour();







            while ($cursor->lte($last)) {



                $bucketStart = $cursor->copy();



                $bucketEnd = $cursor->copy()->endOfHour();







                $labels[] = $cursor->format('H:i');







                $permissionDenied[] =



                    UserActivityLog::whereBetween(



                        'created_at',



                        [$bucketStart, $bucketEnd]



                    )



                        ->where(



                            'event_type',



                            'permission_denied'



                        )



                        ->count();







                $failedKeys[] =



                    UserActivityLog::whereBetween(



                        'created_at',



                        [$bucketStart, $bucketEnd]



                    )



                        ->where(



                            'event_type',



                            'failed_key'



                        )



                        ->count();







                $cursor->addHour();



            }



        } else {



            $cursor = $start->copy()->startOfDay();



            $last = $end->copy()->startOfDay();







            while ($cursor->lte($last)) {



                $bucketStart = $cursor->copy()->startOfDay();



                $bucketEnd = $cursor->copy()->endOfDay();







                $labels[] = $cursor->format('d M');







                $permissionDenied[] =



                    UserActivityLog::whereBetween(



                        'created_at',



                        [$bucketStart, $bucketEnd]



                    )



                        ->where(



                            'event_type',



                            'permission_denied'



                        )



                        ->count();







                $failedKeys[] =



                    UserActivityLog::whereBetween(



                        'created_at',



                        [$bucketStart, $bucketEnd]



                    )



                        ->where(



                            'event_type',



                            'failed_key'



                        )



                        ->count();







                $cursor->addDay();



            }



        }







        return [



            'labels' => $labels,



            'permissionDenied' => $permissionDenied,



            'failedKeys' => $failedKeys,



        ];



    }




    /*
    |--------------------------------------------------------------------------
    | RESOLVE SECURITY ALERT
    |--------------------------------------------------------------------------
    */

    public function resolveAlert($id)
    {
        $alert = SecurityAlert::whereIn(
            'alert_type',
            [
                'AI Behaviour Anomaly',
                'Malicious File Detected',
            ]
        )->findOrFail($id);

        $alert->status = 'Resolved';
        $alert->viewed_at = $alert->viewed_at ?: now();
        $alert->save();

        return redirect()
            ->route('admin.ai.assistant')
            ->with(
                'success',
                'Security alert resolved successfully.'
            );
    }

}
