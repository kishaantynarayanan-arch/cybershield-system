@extends('layouts.employee')

@section('content')

<style>
    .my-requests-page {
        padding: 0 0 40px;
    }

    .my-requests-title {
        color: #ffffff;
        font-size: 42px;
        font-weight: 700;
        margin-bottom: 0;
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .my-requests-heading {
        margin-bottom: 28px;
    }

    .my-requests-description {
        color: #8fa6c8;
        font-size: 14px;
        font-weight: 400;
        line-height: 1.45;
        margin: 6px 0 0 58px;
    }

    .requests-card {
        background: #111827;
        border: 1px solid rgba(148, 163, 184, .10);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 12px 30px rgba(0, 0, 0, .20);
    }

    .requests-card-header {
        padding: 18px 20px;
        border-bottom: 1px solid rgba(148, 163, 184, .10);
        color: #f8fafc;
        font-size: 18px;
        font-weight: 700;
    }

    .requests-card-subtitle {
        margin-top: 4px;
        color: #7f93ad;
        font-size: 13px;
        font-weight: 400;
    }

    .requests-card-body {
        padding: 18px;
    }

    .requests-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        color: #dbe5f3;
        background: #0f172a;
        border-radius: 12px;
        overflow: hidden;
    }

    .requests-table th,
    .requests-table td {
        border-right: 1px solid rgba(148, 163, 184, .09);
        border-bottom: 1px solid rgba(148, 163, 184, .09);
        padding: 14px 12px;
        vertical-align: middle;
    }

    .requests-table th:last-child,
    .requests-table td:last-child {
        border-right: 0;
    }

    .requests-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .requests-table th {
        background: #1e293b;
        color: #9fb5d1;
        font-weight: 700;
        white-space: nowrap;
        text-transform: uppercase;
        letter-spacing: .03em;
        font-size: 11px;
    }

    .requests-table td {
        background: #0f172a;
        color: #dbe5f3;
    }

    .requests-table tbody tr:hover td {
        background: #131e31;
    }

    .file-name {
        font-weight: 600;
        color: #f8fafc;
    }

    .muted-text {
        color: #8da2bf;
        font-size: 13px;
    }

    .permission-badge,
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 11px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .permission-view {
        background: rgba(59, 130, 246, .14);
        color: #93c5fd;
        border: 1px solid rgba(59, 130, 246, .24);
    }

    .permission-download {
        background: rgba(20, 184, 166, .14);
        color: #5eead4;
        border: 1px solid rgba(20, 184, 166, .24);
    }

    .status-pending {
        background: rgba(245, 158, 11, .14);
        color: #fcd34d;
        border: 1px solid rgba(245, 158, 11, .24);
    }

    .status-approved {
        background: rgba(34, 197, 94, .14);
        color: #86efac;
        border: 1px solid rgba(34, 197, 94, .24);
    }

    .status-rejected {
        background: rgba(239, 68, 68, .14);
        color: #fca5a5;
        border: 1px solid rgba(239, 68, 68, .24);
    }

    .status-expired {
        background: rgba(100, 116, 139, .18);
        color: #cbd5e1;
        border: 1px solid rgba(148, 163, 184, .20);
    }

    .auto-delete-countdown {
        margin-top: 6px;
        color: #f59e0b;
        font-size: 11px;
        font-weight: 700;
        line-height: 1.35;
        white-space: nowrap;
    }

    .auto-delete-countdown i {
        margin-right: 4px;
    }

    .action-group {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }

    .btn-request {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        border: 0;
    }

    .btn-view {
        background: #2563eb;
        color: #ffffff;
    }

    .btn-download {
        background: #16a34a;
        color: #ffffff;
    }

    .btn-cancel {
        background: #dc2626;
        color: #ffffff;
    }

    .access-period {
        min-width: 155px;
        font-size: 12px;
        line-height: 1.55;
        color: #b6c5d8;
    }

    .access-period strong {
        color: #f8fafc;
    }

    .empty-row {
        text-align: center;
        color: #8da2bf;
        padding: 28px !important;
        background: #0f172a !important;
    }


    /* =========================================================
       CYBERSHIELD CUSTOM PAGINATION
    ========================================================== */

    .pagination-wrapper {
        margin-top: 24px;
        width: 100%;
        display: flex;
        justify-content: center;
    }

    .pagination-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 11px;
    }

    .cyber-pagination {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 7px;
    }

    .cyber-page-btn {
        min-width: 40px;
        height: 40px;
        padding: 0 13px;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        background: #111c2f;
        border: 1px solid #2c4160;
        border-radius: 9px;

        color: #a9c5e8 !important;
        font-size: 13px;
        font-weight: 600;
        line-height: 1;

        text-decoration: none !important;

        transition:
            background-color .18s ease,
            border-color .18s ease,
            color .18s ease,
            transform .18s ease,
            box-shadow .18s ease;
    }

    .cyber-page-btn:hover {
        background: #1a2b45;
        border-color: #3b82f6;
        color: #ffffff !important;
        transform: translateY(-1px);
        text-decoration: none !important;
    }

    .cyber-page-btn.active {
        background: #2563eb;
        border-color: #3b82f6;
        color: #ffffff !important;
        box-shadow: 0 4px 14px rgba(37, 99, 235, .30);
    }

    .cyber-page-btn.disabled {
        opacity: .38;
        cursor: default;
        pointer-events: none;
    }

    .cyber-page-arrow {
        min-width: auto;
        padding-left: 15px;
        padding-right: 15px;
        gap: 6px;
    }

    .cyber-pagination-dots {
        min-width: 30px;
        height: 40px;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        color: #7189a8;
        font-size: 14px;
        font-weight: 700;
    }

    .pagination-information {
        color: #7890ad;
        font-size: 12px;
        font-weight: 500;
        text-align: center;
    }

    .pagination-information strong {
        color: #a8c4e7;
        font-weight: 600;
    }


    @media (max-width: 768px) {
        .my-requests-title {
            font-size: 32px;
        }

        .my-requests-description {
            margin-left: 46px;
        }
    }

    @media (max-width: 600px) {
        .cyber-pagination {
            gap: 5px;
        }

        .cyber-page-btn {
            min-width: 36px;
            height: 36px;
            padding: 0 10px;
            font-size: 12px;
        }

        .cyber-page-arrow span {
            display: none;
        }

        .cyber-page-arrow {
            width: 36px;
            padding: 0;
        }

        .cyber-pagination-dots {
            min-width: 22px;
            height: 36px;
        }
    }
</style>


@php

    $getShare = function ($accessRequest) {
        return $accessRequest->share ?? null;
    };


    $getState = function ($accessRequest) use ($getShare) {

        if ($accessRequest->status === 'Rejected') {
            return 'Rejected';
        }


        if ($accessRequest->status === 'Pending') {
            return 'Pending';
        }


        if ($accessRequest->status === 'Approved') {

            $share = $getShare($accessRequest);


            if ($share && $share->expiry_date) {

                try {

                    if (\Carbon\Carbon::parse($share->expiry_date)->isPast()) {
                        return 'Expired';
                    }

                } catch (\Throwable $e) {
                    // Keep Approved if expiry cannot be parsed.
                }

            }


            return 'Approved';
        }


        return $accessRequest->status;
    };

@endphp



<div class="container-fluid my-requests-page">

    <div class="my-requests-heading">

        <h1 class="my-requests-title">

            <i class="bi bi-send"></i>

            My Requests

        </h1>


        <p class="my-requests-description">

            Track your file access requests and view their current approval status.

        </p>

    </div>



    @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

    @endif



    @if(session('error'))

        <div class="alert alert-danger">

            {{ session('error') }}

        </div>

    @endif



    <div class="requests-card">

        <div class="requests-card-header">

            My Access Requests


            <div class="requests-card-subtitle">

                Files you have requested access to.

            </div>

        </div>



        <div class="requests-card-body">


            <div class="table-responsive">


                <table class="requests-table">


                    <thead>

                        <tr>

                            <th>File</th>

                            <th>Owner</th>

                            <th>Requested</th>

                            <th>Permission</th>

                            <th>Access Period</th>

                            <th>Status</th>

                            <th>Action</th>

                        </tr>

                    </thead>



                    <tbody>


                    @forelse($requests as $accessRequest)


                        @php

                            $share = $getShare($accessRequest);

                            $state = $getState($accessRequest);

                            $permission = $share->permission ?? null;


                            $autoDeleteText = null;


                            if (
                                $state === 'Expired' &&
                                $share &&
                                $share->expiry_date
                            ) {

                                try {

                                    $expiryAt = \Carbon\Carbon::parse(
                                        $share->expiry_date
                                    );


                                    $deleteAt = $expiryAt->copy()->addDays(2);


                                    if ($deleteAt->isFuture()) {

                                        $remainingMinutes =
                                            now()->diffInMinutes(
                                                $deleteAt,
                                                false
                                            );


                                        $remainingMinutes =
                                            max(
                                                0,
                                                (int) ceil($remainingMinutes)
                                            );


                                        $days =
                                            intdiv(
                                                $remainingMinutes,
                                                1440
                                            );


                                        $hours =
                                            intdiv(
                                                $remainingMinutes % 1440,
                                                60
                                            );


                                        $minutes =
                                            $remainingMinutes % 60;


                                        if ($days > 0) {

                                            $autoDeleteText =
                                                'Auto delete in ' .
                                                $days .
                                                ' day' .
                                                ($days === 1 ? '' : 's') .
                                                ' ' .
                                                $hours .
                                                ' hour' .
                                                ($hours === 1 ? '' : 's');

                                        } elseif ($hours > 0) {

                                            $autoDeleteText =
                                                'Auto delete in ' .
                                                $hours .
                                                ' hour' .
                                                ($hours === 1 ? '' : 's') .
                                                ' ' .
                                                $minutes .
                                                ' min';

                                        } else {

                                            $autoDeleteText =
                                                'Auto delete in ' .
                                                $minutes .
                                                ' min';
                                        }

                                    } else {

                                        $autoDeleteText =
                                            'Pending automatic deletion';
                                    }

                                } catch (\Throwable $e) {

                                    $autoDeleteText = null;
                                }

                            }

                        @endphp



                        <tr>


                            {{-- FILE --}}
                            <td>

                                <div class="file-name">

                                    <i class="bi bi-file-earmark-text me-1 text-primary"></i>

                                    {{ $accessRequest->file->file_name ?? 'Unknown File' }}

                                </div>

                            </td>



                            {{-- OWNER --}}
                            <td>

                                {{ $accessRequest->file->user->name ?? 'Unknown Owner' }}

                            </td>



                            {{-- REQUESTED --}}
                            <td>

                                <i class="bi bi-calendar3 me-1"></i>

                                {{ $accessRequest->created_at
                                    ? $accessRequest->created_at->format('d M Y H:i')
                                    : '-' }}

                            </td>



                            {{-- PERMISSION --}}
                            <td>


                                @if($permission === 'view')

                                    <span class="permission-badge permission-view">

                                        <i class="bi bi-eye"></i>

                                        View Only

                                    </span>


                                @elseif($permission === 'download')

                                    <span class="permission-badge permission-download">

                                        <i class="bi bi-download"></i>

                                        Download Only

                                    </span>


                                @elseif($state === 'Rejected')

                                    <span class="muted-text">
                                        Not Granted
                                    </span>


                                @else

                                    <span class="muted-text">
                                        Pending
                                    </span>

                                @endif


                            </td>



                            {{-- ACCESS PERIOD --}}
                            <td>


                                @if($share)


                                    <div class="access-period">


                                        <strong>

                                            <i class="bi bi-unlock me-1"></i>

                                            Opened:

                                        </strong>

                                        <br>


                                        {{ $share->created_at
                                            ? $share->created_at->format('d M Y h:i A')
                                            : '-' }}



                                        @if($share->expiry_date)

                                            <br><br>


                                            <strong>

                                                <i class="bi bi-lock me-1"></i>

                                                Closed:

                                            </strong>

                                            <br>


                                            {{ \Carbon\Carbon::parse($share->expiry_date)
                                                ->format('d M Y h:i A') }}


                                        @endif


                                    </div>


                                @else


                                    <span class="muted-text">
                                        -
                                    </span>


                                @endif


                            </td>



                            {{-- STATUS --}}
                            <td>


                                @if($state === 'Pending')


                                    <span class="status-badge status-pending">

                                        <i class="bi bi-hourglass-split"></i>

                                        Pending

                                    </span>



                                @elseif($state === 'Approved')


                                    <span class="status-badge status-approved">

                                        <i class="bi bi-check-circle"></i>

                                        Approved

                                    </span>



                                @elseif($state === 'Expired')


                                    <span class="status-badge status-expired">

                                        <i class="bi bi-clock-history"></i>

                                        Expired

                                    </span>



                                    @if($autoDeleteText)


                                        <div class="auto-delete-countdown">

                                            <i class="bi bi-trash3"></i>

                                            {{ $autoDeleteText }}

                                        </div>


                                    @endif



                                @else


                                    <span class="status-badge status-rejected">

                                        <i class="bi bi-x-circle"></i>

                                        {{ $state }}

                                    </span>


                                @endif


                            </td>



                            {{-- ACTION --}}
                            <td>


                                <div class="action-group">


                                    @if($accessRequest->status === 'Pending')


                                        <form
                                            action="{{ route('employee.request.cancel', $accessRequest->id) }}"
                                            method="POST"
                                            style="display:inline;"
                                        >

                                            @csrf

                                            @method('DELETE')


                                            <button
                                                type="submit"
                                                class="btn-request btn-cancel"
                                                onclick="return confirm('Cancel this access request?')"
                                            >

                                                <i class="bi bi-x-circle"></i>

                                                Cancel

                                            </button>


                                        </form>



                                    @elseif($state === 'Approved' && $share)


                                        <a
                                            href="{{ route('employee.shared.view', $share->id) }}"
                                            class="btn-request btn-view"
                                            target="_blank"
                                        >

                                            <i class="bi bi-eye"></i>

                                            View

                                        </a>



                                        @if($permission === 'download')


                                            <a
                                                href="{{ route('employee.shared.download', $share->id) }}"
                                                class="btn-request btn-download"
                                            >

                                                <i class="bi bi-download"></i>

                                                Download

                                            </a>


                                        @endif



                                    @elseif($state === 'Expired')


                                        <span class="status-badge status-expired">

                                            Access Expired

                                        </span>



                                    @else


                                        <span class="muted-text">
                                            -
                                        </span>


                                    @endif


                                </div>


                            </td>


                        </tr>



                    @empty


                        <tr>


                            <td colspan="7" class="empty-row">


                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>


                                You have not requested access to any files.


                            </td>


                        </tr>


                    @endforelse


                    </tbody>


                </table>


            </div>



            {{-- =====================================================
                 CYBERSHIELD CUSTOM PAGINATION
            ====================================================== --}}

            @if($requests->hasPages())


                @php

                    $requests->appends(request()->except('page'));


                    $currentPage = $requests->currentPage();

                    $lastPage = $requests->lastPage();


                    $startPage = max(
                        1,
                        $currentPage - 2
                    );


                    $endPage = min(
                        $lastPage,
                        $currentPage + 2
                    );


                    if (($endPage - $startPage) < 4) {


                        if ($startPage === 1) {


                            $endPage = min(
                                $lastPage,
                                5
                            );


                        } elseif ($endPage === $lastPage) {


                            $startPage = max(
                                1,
                                $lastPage - 4
                            );


                        }

                    }

                @endphp



                <div class="pagination-wrapper">


                    <div class="pagination-container">


                        <div class="cyber-pagination">



                            {{-- PREVIOUS --}}

                            @if($requests->onFirstPage())


                                <span
                                    class="cyber-page-btn cyber-page-arrow disabled"
                                    aria-disabled="true"
                                >

                                    <i class="bi bi-chevron-left"></i>

                                    <span>
                                        Previous
                                    </span>

                                </span>


                            @else


                                <a
                                    href="{{ $requests->previousPageUrl() }}"
                                    class="cyber-page-btn cyber-page-arrow"
                                    rel="prev"
                                >

                                    <i class="bi bi-chevron-left"></i>

                                    <span>
                                        Previous
                                    </span>

                                </a>


                            @endif



                            {{-- FIRST PAGE --}}

                            @if($startPage > 1)


                                <a
                                    href="{{ $requests->url(1) }}"
                                    class="cyber-page-btn"
                                >

                                    1

                                </a>



                                @if($startPage > 2)


                                    <span class="cyber-pagination-dots">

                                        ...

                                    </span>


                                @endif


                            @endif



                            {{-- PAGE NUMBERS --}}

                            @for(
                                $page = $startPage;
                                $page <= $endPage;
                                $page++
                            )


                                @if($page === $currentPage)


                                    <span
                                        class="cyber-page-btn active"
                                        aria-current="page"
                                    >

                                        {{ $page }}

                                    </span>


                                @else


                                    <a
                                        href="{{ $requests->url($page) }}"
                                        class="cyber-page-btn"
                                    >

                                        {{ $page }}

                                    </a>


                                @endif


                            @endfor



                            {{-- LAST PAGE --}}

                            @if($endPage < $lastPage)


                                @if($endPage < ($lastPage - 1))


                                    <span class="cyber-pagination-dots">

                                        ...

                                    </span>


                                @endif



                                <a
                                    href="{{ $requests->url($lastPage) }}"
                                    class="cyber-page-btn"
                                >

                                    {{ $lastPage }}

                                </a>


                            @endif



                            {{-- NEXT --}}

                            @if($requests->hasMorePages())


                                <a
                                    href="{{ $requests->nextPageUrl() }}"
                                    class="cyber-page-btn cyber-page-arrow"
                                    rel="next"
                                >

                                    <span>
                                        Next
                                    </span>

                                    <i class="bi bi-chevron-right"></i>


                                </a>


                            @else


                                <span
                                    class="cyber-page-btn cyber-page-arrow disabled"
                                    aria-disabled="true"
                                >

                                    <span>
                                        Next
                                    </span>

                                    <i class="bi bi-chevron-right"></i>


                                </span>


                            @endif


                        </div>



                        <div class="pagination-information">


                            Showing


                            <strong>
                                {{ $requests->firstItem() }}
                            </strong>


                            to


                            <strong>
                                {{ $requests->lastItem() }}
                            </strong>


                            of


                            <strong>
                                {{ $requests->total() }}
                            </strong>


                            requests


                        </div>


                    </div>


                </div>


            @endif


        </div>


    </div>


</div>


@endsection