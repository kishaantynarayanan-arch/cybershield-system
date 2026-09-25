<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaveRequestController extends Controller
{
    // Employee - View Leave Requests
    public function index()
    {
        $leaveRequests = LeaveRequest::where('user_id', Auth::id())
                            ->latest()
                            ->get();

        return view('employee.leave', compact('leaveRequests'));
    }

    // Employee - Submit Leave Request
    public function store(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'reason'     => 'required|string|max:500',
        ]);

        LeaveRequest::create([
            'user_id'    => Auth::id(),
            'start_date' => $request->start_date,
            'end_date'   => $request->end_date,
            'reason'     => $request->reason,
            'status'     => 'Pending',
        ]);

        return redirect()->back()->with('success', 'Leave request submitted successfully.');
    }
}