<?php

namespace App\Imports;

use App\Mail\EmployeeAccountCreated;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class EmployeesImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
     * Import employees from Excel.
     */
    public function model(array $row)
    {
        /*
        |--------------------------------------------------------------------------
        | READ EXCEL VALUES
        |--------------------------------------------------------------------------
        */

        $name = isset($row['name'])
            ? trim((string) $row['name'])
            : '';

        $email = isset($row['email'])
            ? trim((string) $row['email'])
            : '';

        $plainPassword = isset($row['password'])
            ? trim((string) $row['password'])
            : '';


        /*
        |--------------------------------------------------------------------------
        | IGNORE COMPLETELY EMPTY ROWS
        |--------------------------------------------------------------------------
        */

        if (
            $name === '' &&
            $email === '' &&
            $plainPassword === ''
        ) {
            return null;
        }


        /*
        |--------------------------------------------------------------------------
        | GENERATE PASSWORD IF EMPTY
        |--------------------------------------------------------------------------
        */

        if ($plainPassword === '') {
            $plainPassword = Str::random(10);
        }


        /*
        |--------------------------------------------------------------------------
        | CREATE EMPLOYEE
        |--------------------------------------------------------------------------
        */

        $employee = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($plainPassword),
            'role' => 'employee',
            'status' => 'Approved',
             'requires_qr' => false,
        ]);


        /*
        |--------------------------------------------------------------------------
        | SEND ACCOUNT EMAIL
        |--------------------------------------------------------------------------
        */

        Mail::to($employee->email)->send(
            new EmployeeAccountCreated(
                $employee,
                $plainPassword
            )
        );


        return $employee;
    }


    /**
     * Excel validation rules.
     */
    public function rules(): array
    {
        return [

            /*
            |--------------------------------------------------------------------------
            | NAME
            |--------------------------------------------------------------------------
            |
            | nullable allows completely blank Excel rows to pass validation.
            | We handle completely blank rows inside model().
            |
            */

            'name' => [
                'nullable',
                'string',
                'max:255',
            ],


            /*
            |--------------------------------------------------------------------------
            | EMAIL
            |--------------------------------------------------------------------------
            */

            'email' => [
                'nullable',
                'email',
                'max:255',
                'unique:users,email',
            ],


            /*
            |--------------------------------------------------------------------------
            | PASSWORD
            |--------------------------------------------------------------------------
            */

            'password' => [
                'nullable',
                'string',
                'min:6',
            ],
        ];
    }


    /**
     * Custom validation messages.
     */
    public function customValidationMessages(): array
    {
        return [
            'name.string' =>
                'The employee name must be text.',

            'name.max' =>
                'The employee name cannot exceed 255 characters.',

            'email.email' =>
                'Please enter a valid employee email address.',

            'email.unique' =>
                'This email address already exists in the system.',

            'email.max' =>
                'The employee email cannot exceed 255 characters.',

            'password.min' =>
                'The password must be at least 6 characters.',
        ];
    }


    /**
     * First row contains Excel headings.
     */
    public function headingRow(): int
    {
        return 1;
    }
}