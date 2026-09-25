<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AdminFile;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class HistoryController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | ADMIN - History / Recycle Bin
    |--------------------------------------------------------------------------
    |
    | Handles deleted Employees and deleted Admin Files.
    |
    */

    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | DELETED EMPLOYEES
        |--------------------------------------------------------------------------
        */

        $employees = User::onlyTrashed()
            ->where(
                'role',
                'employee'
            )
            ->latest(
                'deleted_at'
            )
            ->get();


        /*
        |--------------------------------------------------------------------------
        | DELETED ADMIN FILES
        |--------------------------------------------------------------------------
        */

        $files = AdminFile::onlyTrashed()
            ->where(
                'admin_id',
                Auth::id()
            )
            ->latest(
                'deleted_at'
            )
            ->get();


        /*
        |--------------------------------------------------------------------------
        | COUNTS
        |--------------------------------------------------------------------------
        */

        $employeeCount =
            $employees->count();

        $fileCount =
            $files->count();


        /*
        |--------------------------------------------------------------------------
        | HISTORY PAGE
        |--------------------------------------------------------------------------
        */

        return view(
            'admin.history',
            compact(
                'employees',
                'files',
                'employeeCount',
                'fileCount'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | RESTORE EMPLOYEE
    |--------------------------------------------------------------------------
    */

    public function restoreEmployee($id)
    {
        $employee = User::onlyTrashed()
            ->where(
                'role',
                'employee'
            )
            ->findOrFail($id);


        $employee->restore();


        /*
        |--------------------------------------------------------------------------
        | AUDIT LOG
        |--------------------------------------------------------------------------
        */

        AuditLog::create([
            'user_id' =>
                Auth::id(),

            'action' =>
                'Restore Employee',

            'module' =>
                'History',

            'description' =>
                'Restored employee: ' .
                $employee->name .
                ' (' .
                $employee->email .
                ')',

            'status' =>
                'Success',
        ]);


        return redirect()
            ->route(
                'admin.history'
            )
            ->with(
                'success',
                'Employee restored successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | PERMANENTLY DELETE EMPLOYEE
    |--------------------------------------------------------------------------
    */

    public function forceDeleteEmployee($id)
    {
        $employee = User::onlyTrashed()
            ->where(
                'role',
                'employee'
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
                'Permanently Delete Employee',

            'module' =>
                'History',

            'description' =>
                'Permanently deleted employee: ' .
                $employee->name .
                ' (' .
                $employee->email .
                ')',

            'status' =>
                'Success',
        ]);


        /*
        |--------------------------------------------------------------------------
        | PERMANENT DELETE
        |--------------------------------------------------------------------------
        */

        $employee->forceDelete();


        return redirect()
            ->route(
                'admin.history'
            )
            ->with(
                'success',
                'Employee permanently deleted.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | RESTORE ADMIN FILE
    |--------------------------------------------------------------------------
    */

    public function restoreFile($id)
    {
        $file = AdminFile::onlyTrashed()
            ->where(
                'admin_id',
                Auth::id()
            )
            ->findOrFail($id);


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
                'History',

            'description' =>
                'Restored admin file: ' .
                $file->file_name,

            'status' =>
                'Success',
        ]);


        return redirect()
            ->route(
                'admin.history'
            )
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

    public function forceDeleteFile($id)
    {
        $file = AdminFile::onlyTrashed()
            ->where(
                'admin_id',
                Auth::id()
            )
            ->findOrFail($id);


        /*
        |--------------------------------------------------------------------------
        | DELETE ACTUAL STORED FILE
        |--------------------------------------------------------------------------
        |
        | The database record is not enough.
        | The encrypted/normal file stored on disk
        | must also be permanently removed.
        |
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
                'History',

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
            ->route(
                'admin.history'
            )
            ->with(
                'success',
                'Admin file permanently deleted.'
            );
    }
}