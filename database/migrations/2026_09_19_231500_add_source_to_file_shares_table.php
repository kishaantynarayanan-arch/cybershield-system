<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('file_shares', 'source')) {
            Schema::table('file_shares', function (Blueprint $table) {
                $table->string('source', 30)
                    ->nullable()
                    ->after('status')
                    ->index();
            });
        }

        if (Schema::hasTable('access_requests')) {
            $shares = DB::table('file_shares')
                ->whereNull('source')
                ->select('id', 'file_id', 'shared_user_id', 'created_at')
                ->get();

            foreach ($shares as $share) {
                $query = DB::table('access_requests')
                    ->where('file_id', $share->file_id)
                    ->where('employee_id', $share->shared_user_id)
                    ->where('status', 'Approved');

                if (
                    $share->created_at &&
                    Schema::hasColumn('access_requests', 'reviewed_at')
                ) {
                    $created = Carbon::parse($share->created_at);

                    $query->whereBetween('reviewed_at', [
                        $created->copy()->subMinutes(10),
                        $created->copy()->addMinutes(10),
                    ]);
                }

                $source = $query->exists()
                    ? 'access_request'
                    : 'direct_share';

                DB::table('file_shares')
                    ->where('id', $share->id)
                    ->update([
                        'source' => $source,
                    ]);
            }
        } else {
            DB::table('file_shares')
                ->whereNull('source')
                ->update([
                    'source' => 'direct_share',
                ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('file_shares', 'source')) {
            Schema::table('file_shares', function (Blueprint $table) {
                $table->dropIndex(['source']);
                $table->dropColumn('source');
            });
        }
    }
};