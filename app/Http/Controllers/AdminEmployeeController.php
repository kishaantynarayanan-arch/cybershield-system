<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\EmployeesImport;

class AdminEmployeeController extends Controller
{
    public function import(Request $request)
    {
        $request->validate([
            'employee_excel' => [
                'required',
                'file',
                'mimes:xlsx,xls,csv',
            ],
        ]);

        Excel::import(
            new EmployeesImport,
            $request->file('employee_excel')
        );

        return redirect()
            ->route('admin.employees')
            ->with(
                'success',
                'Employees imported successfully. Account emails have been sent.'
            );
    }
}