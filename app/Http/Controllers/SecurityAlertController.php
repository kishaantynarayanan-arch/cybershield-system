<?php

namespace App\Http\Controllers;

use App\Models\SecurityAlert;

class SecurityAlertController extends Controller
{
    // Admin views AI-generated security alerts
    public function index()
    {
        $alerts = SecurityAlert::with('employee')
                    ->latest()
                    ->get();

        return view('admin.security-alerts', compact('alerts'));
    }
}