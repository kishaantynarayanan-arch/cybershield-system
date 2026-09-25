<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EmployeeFile;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    /**
     * Return dashboard statistics for the Flutter Administrator app.
     */
    public function index(): JsonResponse
    {
        // Employee statistics
        $totalEmployees = User::where('role', 'employee')->count();

        $approvedEmployees = User::where('role', 'employee')
            ->where('status', 'Approved')
            ->count();

        $pendingEmployees = User::where('role', 'employee')
            ->where('status', 'Pending')
            ->count();

        // Confidential files waiting for Administrator review
        $pendingConfidentialFiles = EmployeeFile::where(
            'classification',
            'confidential'
        )
            ->where('approval_status', 'Pending')
            ->count();

        // Threat alerts are based on confidential files
        // that require Administrator attention.
        $threatAlerts = EmployeeFile::where(
            'classification',
            'confidential'
        )
            ->where('approval_status', 'Pending')
            ->count();

        // Risk statistics
        $lowRisk = EmployeeFile::whereRaw(
            'LOWER(sensitivity_level) = ?',
            ['low']
        )->count();

        $mediumRisk = EmployeeFile::whereRaw(
            'LOWER(sensitivity_level) = ?',
            ['medium']
        )->count();

        $highRisk = EmployeeFile::whereRaw(
            'LOWER(sensitivity_level) = ?',
            ['high']
        )->count();

        // File statistics
        $totalFiles = EmployeeFile::count();

        $publicFiles = EmployeeFile::where(
            'classification',
            'public'
        )->count();

        $internalFiles = EmployeeFile::where(
            'classification',
            'internal'
        )->count();

        $confidentialFiles = EmployeeFile::where(
            'classification',
            'confidential'
        )->count();

        // File approval statistics
        $approvedFiles = EmployeeFile::where(
            'approval_status',
            'Approved'
        )->count();

        $pendingFiles = EmployeeFile::where(
            'approval_status',
            'Pending'
        )->count();

        $rejectedFiles = EmployeeFile::where(
            'approval_status',
            'Rejected'
        )->count();

        return response()->json([
            'success' => true,

            'data' => [
                'employees' => [
                    'total' => $totalEmployees,
                    'approved' => $approvedEmployees,
                    'pending' => $pendingEmployees,
                ],

                'security' => [
                    'threat_alerts' => $threatAlerts,
                    'pending_confidential_files' => $pendingConfidentialFiles,
                ],

                'risk' => [
                    'low' => $lowRisk,
                    'medium' => $mediumRisk,
                    'high' => $highRisk,
                ],

                'files' => [
                    'total' => $totalFiles,
                    'public' => $publicFiles,
                    'internal' => $internalFiles,
                    'confidential' => $confidentialFiles,
                    'approved' => $approvedFiles,
                    'pending' => $pendingFiles,
                    'rejected' => $rejectedFiles,
                ],
            ],
        ]);
    }
}