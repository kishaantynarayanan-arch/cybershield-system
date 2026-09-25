<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\AdminFile;
use App\Models\EmployeeFile;
use Illuminate\Support\Facades\Storage;

class DeleteExpiredHistory extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'history:delete-expired';

    /**
     * The console command description.
     */
    protected $description =
        'Permanently delete employees, admin files and employee files that have been in history for more than 30 days';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        /*
        |--------------------------------------------------------------------------
        | DELETE EMPLOYEES AFTER 30 DAYS
        |--------------------------------------------------------------------------
        */

        $expiredEmployees = User::onlyTrashed()
            ->where('role', 'employee')
            ->where(
                'deleted_at',
                '<=',
                now()->subDays(30)
            )
            ->get();

        $employeeCount = 0;

        foreach ($expiredEmployees as $employee) {

            $employee->forceDelete();

            $employeeCount++;
        }


        /*
        |--------------------------------------------------------------------------
        | DELETE ADMIN FILES AFTER 30 DAYS
        |--------------------------------------------------------------------------
        */

        $expiredFiles = AdminFile::onlyTrashed()
            ->where(
                'deleted_at',
                '<=',
                now()->subDays(30)
            )
            ->get();

        $fileCount = 0;

        foreach ($expiredFiles as $file) {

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

            $file->forceDelete();

            $fileCount++;
        }


        /*
        |--------------------------------------------------------------------------
        | DELETE EMPLOYEE FILES AFTER 30 DAYS
        |--------------------------------------------------------------------------
        */

        $expiredEmployeeFiles =
            EmployeeFile::onlyTrashed()
                ->where(
                    'deleted_at',
                    '<=',
                    now()->subDays(30)
                )
                ->get();

        $employeeFileCount = 0;

        foreach ($expiredEmployeeFiles as $file) {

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

            $file->forceDelete();

            $employeeFileCount++;
        }


        /*
        |--------------------------------------------------------------------------
        | COMMAND RESULT
        |--------------------------------------------------------------------------
        */

        $this->info(
            $employeeCount .
            ' expired employee account(s) deleted.'
        );

        $this->info(
            $fileCount .
            ' expired admin file(s) deleted.'
        );

        $this->info(
            $employeeFileCount .
            ' expired employee file(s) deleted.'
        );

        return Command::SUCCESS;
    }
}