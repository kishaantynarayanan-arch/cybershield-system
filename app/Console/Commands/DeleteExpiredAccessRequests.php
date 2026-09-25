<?php

namespace App\Console\Commands;

use App\Models\AccessRequest;
use App\Models\FileShare;
use App\Models\Notification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DeleteExpiredAccessRequests extends Command
{
    protected $signature = 'access-requests:delete-expired';

    protected $description =
        'Delete approved access requests and access-request shares two days after access expires';

    public function handle(): int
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

        $deleted = 0;

        foreach ($expiredShares as $share) {

            DB::transaction(
                function () use (
                    $share,
                    &$deleted
                ) {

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

                    $deleted++;
                }
            );
        }

        $this->info(
            $deleted .
            ' expired access permission record(s) deleted.'
        );

        return self::SUCCESS;
    }
}
