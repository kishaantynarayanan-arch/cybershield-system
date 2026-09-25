<?php

namespace App\Http\Controllers;

use App\Models\SecurityAlert;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;


class SecurityController extends Controller
{
    // Dashboard
    public function dashboard()
    {
        $totalAlerts = SecurityAlert::count();

        $highRiskAlerts = SecurityAlert::where('sensitivity_level', 'High')->count();

        $employees = User::where('role', 'employee')->count();

        $blockedAccounts = User::where('status', 'Blocked')->count();

        $recentAlerts = SecurityAlert::latest()->take(5)->get();

        return view('security.dashboard', compact(
            'totalAlerts',
            'highRiskAlerts',
            'employees',
            'blockedAccounts',
            'recentAlerts'
        ));
    }

    // Security Alerts
        public function alerts()
        {
            $alerts = \App\Models\SecurityAlert::with('employee')
                        ->latest()
                        ->get();

            return view('security.alerts', compact('alerts'));
        }

    // Investigations
        public function investigate($id)
        {
            $alert = SecurityAlert::with(['employee', 'file'])->findOrFail($id);

            return view('security.investigations', compact('alert'));
        }

        public function storeReport(Request $request, $id)
        {
            $request->validate([
                'remarks' => 'required|string',
                'result'  => 'required|string',
            ]);

            $alert = SecurityAlert::with('employee')->findOrFail($id);

            // Prevent duplicate investigation reports
            if ($alert->report) {
                return redirect()
                    ->route('security.reports')
                    ->with('error', 'This alert has already been investigated.');
            }

            // Save report
            Report::create([
                'employee_id'         => $alert->employee_id,
                'security_officer_id' => auth()->id(),
                'security_alert_id'   => $alert->id,
                'sensitivity_score'          => $alert->sensitivity_score,
                'sensitivity_level'          => $alert->sensitivity_level,
                'remarks'             => $request->remarks,
                'result'              => $request->result,
                'action_taken'        => $request->action_taken ?? 'None',
                'status'              => 'Submitted',
            ]);

            // Update Security Alert
            // Update Security Alert
$alert->status = 'Investigated';
$alert->investigated_by = auth()->id();
$alert->investigated_at = Carbon::now();
$alert->investigation_report = $request->remarks;
$alert->save();

/*
|--------------------------------------------------------------------------
| TEMPORARILY BLOCK EMPLOYEE IF CONFIRMED THREAT
|--------------------------------------------------------------------------
*/
if ($request->result == 'Confirmed Threat') {

    $employee = User::find($alert->employee_id);

    if ($employee) {

        $employee->status = 'Blocked';

        $employee->save();

    }
}

return redirect()
    ->route('security.reports')
    ->with('success', 'Investigation report submitted successfully.');
}
    // Blocked Accounts
public function blockedAccounts()
{
        $blockedEmployees = User::where('role', 'employee')
            ->where('status', 'Blocked')
            ->latest()
            ->get();

        return view(
            'security.blocked-accounts',
            compact('blockedEmployees')
        );
    }


    // Reports Submitted
    public function reports()
    {
        $reports = Report::with([
            'employee',
            'securityOfficer'
        ])->latest()->get();

        return view('security.reports', compact('reports'));
    }


    // View Report
    public function viewReport($id)
    {
        $report = Report::with([
            'employee',
            'securityOfficer',
            'securityAlert'
        ])->findOrFail($id);

        return view('security.view-report', compact('report'));
    }


    // Edit Report
    public function editReport($id)
    {
        $report = Report::with([
            'employee',
            'securityOfficer'
        ])->findOrFail($id);

        return view('security.edit-report', compact('report'));
    }


    // Update Report
    public function updateReport(Request $request, $id)
    {
        $request->validate([
            'remarks' => 'required|string',
            'result' => 'required|string',
            'action_taken' => 'required|string',
        ]);

        $report = Report::findOrFail($id);

        // Don't allow editing after admin reviews
        if ($report->status == 'Reviewed') {

            return redirect()
                ->route('security.reports')
                ->with('error', 'This report has already been reviewed and cannot be edited.');

        }

        $report->remarks = $request->remarks;
        $report->result = $request->result;
        $report->action_taken = $request->action_taken;

        $report->save();

        return redirect()
            ->route('security.reports')
            ->with('success', 'Investigation report updated successfully.');
    }


    // Profile
        public function profile()
    {
        $user = auth()->user();

        return view('security.profile', compact('user'));
    }

        public function updateProfilePhoto(Request $request)
    {
        $request->validate([
            'profile_photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = auth()->user();

        // Delete old photo
        if ($user->profile_photo &&
            Storage::disk('public')->exists($user->profile_photo)) {

            Storage::disk('public')->delete($user->profile_photo);

        }

        // Upload new photo
        $path = $request->file('profile_photo')
                        ->store('profile_photos', 'public');

        $user->profile_photo = $path;

        $user->save();

        return back()->with(
            'success',
            'Profile photo updated successfully.'
        );
    }

    public function removeProfilePhoto()
    {
        $user = auth()->user();

        if ($user->profile_photo &&
            Storage::disk('public')->exists($user->profile_photo)) {

            Storage::disk('public')->delete($user->profile_photo);

        }

        $user->profile_photo = null;

        $user->save();

        return back()->with(
            'success',
            'Profile photo removed successfully.'
        );
    }

    // Settings
    public function settings()
    {
        return view('security.settings');
    }

    public function updateSettings(Request $request)
    {
        $request->validate([

            'name' => 'required|string|max:255',

            'email' => 'required|email|unique:users,email,'.auth()->id(),

            'current_password' => 'nullable',

            'password' => 'nullable|confirmed|min:8',

        ]);

        $user = auth()->user();

        // Update profile
        $user->name = $request->name;
        $user->email = $request->email;

        // Update password if entered
        if($request->filled('password'))
        {
            if(!Hash::check($request->current_password, $user->password))
            {
                return back()->withErrors([
                    'current_password' => 'Current password is incorrect.'
                ]);
            }

            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with(
            'success',
            'Settings updated successfully.'
        );
    }

}