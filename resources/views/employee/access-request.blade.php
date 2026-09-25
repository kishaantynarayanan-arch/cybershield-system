@extends('layouts.employee')



@section('content')



<style>



    /* ==========================================================

       ACCESS REQUEST PAGE

    ========================================================== */



    .access-page {
        padding: 0 0 40px;
        margin-top: 0;
    }



    .access-page-header {

        display: flex;

        justify-content: space-between;

        align-items: center;

        margin-bottom: 28px;

    }



    .access-page-header-left {

        display: flex;

        align-items: center;

        gap: 16px;

    }



    .access-page-header-icon {

        width: 58px;

        height: 58px;

        border-radius: 16px;

        background: linear-gradient(135deg, #3159d9, #5d7df5);

        display: flex;

        align-items: center;

        justify-content: center;

        font-size: 28px;

        color: white;

        box-shadow: 0 8px 20px rgba(49, 89, 217, 0.25);

    }



    .access-page-header h1 {

        margin: 0;

        font-size: 32px;

        font-weight: 700;

        color: #ffffff;

    }



    .access-page-header p {

        margin: 4px 0 0;

        color: #8fa6c8;

        font-size: 14px;

    }





    /* ==========================================================

       MAIN CARD

    ========================================================== */



    .access-card {

        background: #111827;

        border: 1px solid rgba(148, 163, 184, 0.12);

        border-radius: 18px;

        padding: 24px;

        margin-bottom: 24px;

        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.18);

    }



    .access-card-header {

        display: flex;

        justify-content: space-between;

        align-items: center;

        margin-bottom: 20px;

    }



    .access-card-title {

        display: flex;

        align-items: center;

        gap: 11px;

    }



    .access-card-title-icon {

        width: 40px;

        height: 40px;

        border-radius: 11px;

        display: flex;

        align-items: center;

        justify-content: center;

        background: rgba(59, 130, 246, 0.12);

        color: #60a5fa;

        font-size: 19px;

    }



    .access-card-title h4 {

        margin: 0;

        color: #ffffff;

        font-size: 18px;

        font-weight: 600;

    }



    .access-card-title small {

        display: block;

        margin-top: 3px;

        color: #64748b;

        font-size: 12px;

    }





    /* ==========================================================

       REQUEST DETAILS

    ========================================================== */



    .request-detail-card {

        background: #0f172a;

        border: 1px solid rgba(148, 163, 184, 0.12);

        border-radius: 15px;

        padding: 20px;

        margin-bottom: 24px;

    }



    .request-detail-header {

        display: flex;

        justify-content: space-between;

        align-items: center;

        margin-bottom: 22px;

    }



    .request-detail-header h4 {

        margin: 0;

        color: #ffffff;

        font-weight: 600;

    }



    .request-detail-header small {

        color: #64748b;

    }



    .detail-box {

        background: #111827;

        border: 1px solid rgba(148, 163, 184, 0.12);

        border-radius: 12px;

        padding: 15px 17px;

        height: 100%;

    }



    .detail-label {

        font-size: 12px;

        color: #64748b;

        margin-bottom: 6px;

    }



    .detail-value {

        color: #f8fafc;

        font-weight: 600;

        font-size: 14px;

    }



    .detail-value i {

        color: #60a5fa;

        margin-right: 5px;

    }



    .detail-sub {

        display: block;

        color: #64748b;

        font-size: 12px;

        margin-top: 4px;

    }





    /* ==========================================================

       TABLE

    ========================================================== */



    .request-table-wrapper {

        overflow-x: auto;

        border-radius: 13px;

    }



    .request-table {

        width: 100%;

        margin: 0;

        border-collapse: separate;

        border-spacing: 0;

        min-width: 950px;

    }



    .request-table thead th {

        background: #1e293b;

        color: #94a3b8;

        border: none;

        padding: 14px 15px;

        font-size: 11px;

        font-weight: 700;

        text-transform: uppercase;

        letter-spacing: .5px;

        white-space: nowrap;

    }



    .request-table tbody td {

        background: #0f172a;

        color: #e2e8f0;

        border-top: 1px solid rgba(148, 163, 184, 0.08);

        padding: 16px 15px;

        vertical-align: middle;

        font-size: 13px;

    }



    .request-table tbody tr {

        transition: .2s ease;

    }



    .request-table tbody tr:hover td {

        background: #172033;

    }



    /* ==========================================================

    NOTIFICATION ACCESS REQUEST HIGHLIGHT

    ========================================================== */



    .notification-request-highlight,

    .notification-request-highlight td {

        background: rgba(255, 193, 7, 0.12) !important;

    }



    .notification-request-highlight {

        box-shadow: inset 0 0 0 2px rgba(255, 193, 7, 0.45);

    }





    /* ==========================================================

       FILE NAME

    ========================================================== */



    .file-name {

        display: flex;

        align-items: center;

        gap: 9px;

        font-weight: 600;

        color: #f8fafc;

        max-width: 260px;

    }



    .file-icon {

        width: 34px;

        height: 34px;

        min-width: 34px;

        border-radius: 9px;

        background: rgba(59, 130, 246, .12);

        color: #60a5fa;

        display: flex;

        align-items: center;

        justify-content: center;

    }



    .file-name-text {

        overflow: hidden;

        text-overflow: ellipsis;

        white-space: nowrap;

    }





    /* ==========================================================

       EMPLOYEE

    ========================================================== */



    .employee-name {

        font-weight: 600;

        color: #f8fafc;

    }



    .employee-email {

        display: block;

        color: #64748b;

        font-size: 11px;

        margin-top: 3px;

    }





    /* ==========================================================

       BADGES

    ========================================================== */



    .status-badge {

        display: inline-flex;

        align-items: center;

        gap: 6px;

        padding: 6px 11px;

        border-radius: 20px;

        font-size: 11px;

        font-weight: 600;

        white-space: nowrap;

    }



    .status-pending {

        background: rgba(245, 158, 11, .13);

        color: #fbbf24;

    }



    .status-approved {

        background: rgba(34, 197, 94, .13);

        color: #4ade80;

    }



    .status-rejected {

        background: rgba(239, 68, 68, .13);

        color: #f87171;

    }



    .status-expired {

        background: rgba(100, 116, 139, .18);

        color: #94a3b8;

    }



    .permission-badge {

        display: inline-flex;

        align-items: center;

        gap: 6px;

        padding: 6px 10px;

        border-radius: 8px;

        font-size: 11px;

        font-weight: 600;

    }



    .permission-view {

        background: rgba(59, 130, 246, .13);

        color: #60a5fa;

    }



    .permission-download {

        background: rgba(20, 184, 166, .13);

        color: #2dd4bf;

    }





    /* ==========================================================

       DATE

    ========================================================== */



    .date-normal {

        color: #cbd5e1;

        font-size: 12px;

    }



    .date-expired {

        color: #f87171;

        font-size: 12px;

    }



    .date-normal i,

    .date-expired i {

        margin-right: 5px;

    }





    /* ==========================================================

       ACTION BUTTONS

    ========================================================== */



    .action-group {

        display: flex;

        gap: 6px;

        flex-wrap: wrap;

    }



    .action-btn {

        border-radius: 8px !important;

        font-size: 11px !important;

        font-weight: 600 !important;

        padding: 7px 11px !important;

        white-space: nowrap;

    }



    .btn-view {

        background: rgba(59, 130, 246, .12);

        color: #60a5fa;

        border: 1px solid rgba(59, 130, 246, .25);

    }



    .btn-view:hover {

        background: #2563eb;

        color: white;

    }



    .btn-download {

        background: rgba(34, 197, 94, .12);

        color: #4ade80;

        border: 1px solid rgba(34, 197, 94, .25);

    }



    .btn-download:hover {

        background: #16a34a;

        color: white;

    }



    .btn-review {

        background: #3159d9;

        color: white;

        border: none;

    }



    .btn-review:hover {

        background: #2448b8;

        color: white;

    }



    .btn-closed {

        background: #1e293b;

        color: #64748b;

        border: 1px solid rgba(148, 163, 184, .12);

    }





    /* ==========================================================

       EMPTY STATE

    ========================================================== */



    .empty-state {

        text-align: center;

        padding: 45px 20px !important;

        color: #64748b !important;

    }



    .empty-state-icon {

        width: 55px;

        height: 55px;

        border-radius: 50%;

        background: #1e293b;

        display: flex;

        align-items: center;

        justify-content: center;

        margin: 0 auto 12px;

        font-size: 23px;

        color: #64748b;

    }





    /* ==========================================================

       APPROVAL FORM

    ========================================================== */



    .approval-box {

        background: #0f172a;

        border: 1px solid rgba(148, 163, 184, .12);

        border-radius: 14px;

        padding: 22px;

    }



    .approval-box h5 {

        color: #ffffff;

        font-weight: 600;

        margin-bottom: 18px;

    }



    .approval-box label {

        color: #cbd5e1;

        font-size: 13px;

        font-weight: 500;

    }





    /* ==========================================================

       RESPONSIVE

    ========================================================== */



    @media (max-width: 768px) {



        .access-page-header {

            align-items: flex-start;

        }



        .access-page-header h1 {

            font-size: 25px;

        }



        .access-card {

            padding: 16px;

        }



        .access-page-header-icon {

            width: 48px;

            height: 48px;

            font-size: 22px;

        }



    }





/* ==========================================================
   REQUESTS FOR MY FILES - REMOVE ONLY THE TOPBAR GAP
   Do not change any page/card/table design below.
   ========================================================== */

body .main > .topbar {
    position: relative !important;
    top: -24px !important;
    margin-bottom: -24px !important;
}



/* ==========================================================
   COMPACT REASON FOR REQUEST BOX ONLY
   ========================================================== */

.reason-request-box {
    height: auto !important;
    min-height: 0 !important;
    padding: 14px 17px !important;
}

.reason-request-box .detail-label {
    margin-bottom: 7px !important;
}

.reason-request-box .detail-value {
    margin: 0 !important;
    line-height: 1.45 !important;
}

</style>





<div class="container-fluid access-page">





    {{-- ==========================================================

         PAGE HEADER

    ========================================================== --}}



    <div class="access-page-header">



        <div class="access-page-header-left">



            <div class="access-page-header-icon">

                <i class="bi bi-folder-check"></i>

            </div>



            <div>



                <h1>Access Requests</h1>



                <p>

                    Manage employee access permissions and shared files.

                </p>



            </div>



        </div>



    </div>







    {{-- ==========================================================

         SELECTED REQUEST FROM NOTIFICATION

    ========================================================== --}}



     @if($reviewRequest && $selectedRequest)



        @php



            $selectedShare = $selectedRequest->share;



            $selectedExpired = false;



            if (

                $selectedShare &&

                (

                    $selectedShare->status === 'expired'

                    ||

                    (

                        $selectedShare->expiry_date &&

                        \Carbon\Carbon::parse(

                            $selectedShare->expiry_date

                        )->isPast()

                    )

                )

            ) {



                $selectedExpired = true;



            }



        @endphp





        <div class="request-detail-card">



            <div class="request-detail-header">



                <div>



                    <h4>

                        <i class="bi bi-person-check me-2"></i>

                        Access Request Details

                    </h4>



                    <small>

                        Review and manage this employee's access request.

                    </small>



                </div>



                <a

                    href="{{ route('employee.requests') }}"

                    class="btn btn-sm btn-outline-light"

                >



                    <i class="bi bi-arrow-left me-1"></i>



                    Back



                </a>



            </div>





            {{-- REQUEST INFORMATION --}}



            <div class="row g-3 mb-4">



                <div class="col-md-6">



                    <div class="detail-box">



                        <div class="detail-label">

                            REQUESTED BY

                        </div>



                        <div class="detail-value">



                            <i class="bi bi-person-circle"></i>



                            {{ $selectedRequest->employee->name }}



                        </div>



                        <span class="detail-sub">

                            {{ $selectedRequest->employee->email }}

                        </span>



                    </div>



                </div>





                <div class="col-md-6">



                    <div class="detail-box">



                        <div class="detail-label">

                            FILE

                        </div>



                        <div class="detail-value">



                            <i class="bi bi-file-earmark-text"></i>



                            {{ $selectedRequest->file->file_name }}



                        </div>



                    </div>



                </div>





                <div class="col-md-6">



                    <div class="detail-box">



                        <div class="detail-label">

                            REQUESTED DATE

                        </div>



                        <div class="detail-value">



                            <i class="bi bi-calendar3"></i>



                            {{ $selectedRequest->created_at->format('d M Y H:i') }}



                        </div>



                    </div>



                </div>





                <div class="col-md-6">



                    <div class="detail-box">



                        <div class="detail-label">

                            CURRENT STATUS

                        </div>



                        <div class="mt-1">



                            @if($selectedRequest->status === 'Pending')



                                <span class="status-badge status-pending">

                                    <i class="bi bi-hourglass-split"></i>

                                    Pending

                                </span>



                            @elseif($selectedRequest->status === 'Approved')



                                @if($selectedExpired)



                                    <span class="status-badge status-expired">

                                        <i class="bi bi-clock-history"></i>

                                        Expired

                                    </span>



                                @else



                                    <span class="status-badge status-approved">

                                        <i class="bi bi-check-circle"></i>

                                        Approved

                                    </span>



                                @endif



                            @elseif($selectedRequest->status === 'Rejected')



                                <span class="status-badge status-rejected">

                                    <i class="bi bi-x-circle"></i>

                                    Rejected

                                </span>



                            @else



                                <span class="status-badge status-expired">

                                    {{ $selectedRequest->status }}

                                </span>



                            @endif



                        </div>



                    </div>



                </div>



            </div>





            {{-- REASON --}}



            <div class="detail-box reason-request-box mb-4">



                <div class="detail-label">

                    REASON FOR REQUEST

                </div>



                <div class="detail-value">



                    <i class="bi bi-chat-left-text"></i>



                    {{ $selectedRequest->reason ?? 'No reason provided.' }}



                </div>



            </div>





            {{-- APPROVED --}}



            @if(

                $selectedRequest->status === 'Approved'

                &&

                $selectedShare

            )



                <div class="alert alert-success">



                    <div class="fw-bold mb-2">



                        <i class="bi bi-check-circle me-1"></i>



                        Access Approved



                    </div>



                    <div>

                        Employee:

                        <strong>

                            {{ $selectedRequest->employee->name }}

                        </strong>

                    </div>



                    <div>



                        Permission:



                        <strong>



                            @if($selectedShare->permission === 'download')



                                Download Only



                            @else



                                View Only



                            @endif



                        </strong>



                    </div>



                    <div>



                        Due Date & Time:



                        <strong>



                            {{ \Carbon\Carbon::parse(

                                $selectedShare->expiry_date

                            )->format('d M Y H:i') }}



                        </strong>



                    </div>



                    @if($selectedExpired)



                        <div class="mt-2 text-danger fw-bold">



                            <i class="bi bi-clock-history me-1"></i>



                            This access permission has expired.



                        </div>



                    @endif



                </div>





            {{-- REJECTED --}}



            @elseif(

                $selectedRequest->status === 'Rejected'

            )



                <div class="alert alert-danger">



                    <i class="bi bi-x-circle me-1"></i>



                    This access request was rejected.



                </div>





            {{-- PENDING --}}



            @elseif(

                $selectedRequest->status === 'Pending'

            )



                <div class="approval-box">



                    <h5>



                        <i class="bi bi-shield-check me-2"></i>



                        Manage Access Permission



                    </h5>





                    <form

                        action="{{ route(

                            'employee.request.approve',

                            $selectedRequest->id

                        ) }}"

                        method="POST"

                    >



                        @csrf



                      <div class="row g-3">



                        {{-- PERMISSION --}}

                        <div class="col-md-4">



                            <label class="form-label">

                                Permission

                            </label>



                            <select

                                name="permission"

                                class="form-select"

                                required

                            >



                                <option value="">

                                    Select Permission

                                </option>



                                <option value="view">

                                    View Only

                                </option>



                                <option value="download">

                                    Download

                                </option>



                            </select>



                        </div>





                        {{-- OPENED DATE --}}

                        <div class="col-md-4">



                            <label class="form-label">

                                Opened Date

                            </label>



                            <input

                                type="date"

                                name="start_date"

                                class="form-control"

                                min="{{ date('Y-m-d') }}"

                                required

                            >



                        </div>





                        {{-- OPEN TIME --}}

                        <div class="col-md-4">



                            <label class="form-label">

                                Open Time

                            </label>



                            <input

                                type="time"

                                name="start_time"

                                class="form-control"

                                required

                            >



                        </div>





                        {{-- CLOSED DATE --}}

                        <div class="col-md-4">



                            <label class="form-label">

                                Closed Date

                            </label>



                            <input

                                type="date"

                                name="expiry_date"

                                class="form-control"

                                min="{{ date('Y-m-d') }}"

                                required

                            >



                        </div>





                        {{-- CLOSE TIME --}}

                        <div class="col-md-4">



                            <label class="form-label">

                                Close Time

                            </label>



                            <input

                                type="time"

                                name="expiry_time"

                                class="form-control"

                                required

                            >



                        </div>



                    </div>





                        <div class="mt-4 d-flex gap-2 align-items-center flex-wrap">



                            <button

                                type="submit"

                                class="btn btn-success"

                            >



                                <i class="bi bi-check-circle me-1"></i>



                                Approve Access



                            </button>



                            <button

                                type="submit"

                                class="btn btn-danger"

                                form="rejectAccessForm"

                            >



                                <i class="bi bi-x-circle me-1"></i>



                                Reject



                            </button>



                        </div>



                    </form>





                    <form

                        id="rejectAccessForm"

                        action="{{ route(

                            'employee.request.reject',

                            $selectedRequest->id

                        ) }}"

                        method="POST"

                        class="d-none"

                    >



                        @csrf



                    </form>



                </div>



            @endif



        </div>



    @endif







    @if(!request()->boolean('review'))

    {{-- ==========================================================

         REQUESTS FOR MY FILES

    ========================================================== --}}



    <div class="access-card">



        <div class="access-card-header">



            <div class="access-card-title">



                <div class="access-card-title-icon">

                    <i class="bi bi-person-lines-fill"></i>

                </div>



                <div>



                    <h4>

                        Requests for My Files

                    </h4>



                    <small>

                        Employees who requested access to your files.

                    </small>



                </div>



            </div>



        </div>





        <div class="request-table-wrapper">



            <table class="request-table">



                <thead>



                    <tr>

                        <th>Requested By</th>

                        <th>File</th>

                        <th>Requested</th>

                        <th>Permission</th>

                        <th>Access Period</th>

                        <th>Status</th>

                        <th>Action</th>



                    </tr>



                </thead>





                <tbody>



                @forelse($ownerRequests as $ownerRequest)



                    @php



                        $ownerShare = $ownerRequest->share;



                        $ownerExpired = false;



                        if (

                            $ownerShare &&

                            (

                                $ownerShare->status === 'expired'

                                ||

                                (

                                    $ownerShare->expiry_date &&

                                    \Carbon\Carbon::parse(

                                        $ownerShare->expiry_date

                                    )->isPast()

                                )

                            )

                        ) {



                            $ownerExpired = true;



                        }



                    @endphp





                    <tr

                        class="{{ request('request') == $ownerRequest->id && !request()->boolean('review') ? 'notification-request-highlight' : '' }}"

                        id="owner-request-row-{{ $ownerRequest->id }}"

                    >



                        {{-- EMPLOYEE --}}



                        <td>



                            <div class="employee-name">



                                <i class="bi bi-person-circle me-1"></i>



                                {{ $ownerRequest->employee->name ?? 'Deleted / Unavailable Employee' }}



                            </div>



                            <span class="employee-email">



                                {{ $ownerRequest->employee->email ?? 'Account unavailable' }}



                            </span>



                        </td>



                        {{-- FILE --}}



                        <td>



                            <div class="file-name">



                                <div class="file-icon">



                                    <i class="bi bi-file-earmark-text"></i>



                                </div>



                                <span class="file-name-text">



                                    {{ $ownerRequest->file->file_name ?? 'File unavailable' }}



                                </span>



                            </div>



                        </td>





                        {{-- REQUEST DATE --}}



                        <td>



                            <span class="date-normal">



                                <i class="bi bi-calendar3"></i>

                                {{ $ownerRequest->created_at->format('d M Y H:i') }}

                            </span>



                        </td>



                        {{-- PERMISSION --}}



                        <td>



                            @if(

                                $ownerRequest->status === 'Approved'

                                &&

                                $ownerShare

                            )



                                @if(

                                    $ownerShare->permission === 'download'

                                )



                                    <span class="permission-badge permission-download">



                                        <i class="bi bi-download"></i>



                                        Download Only



                                    </span>



                                @else



                                    <span class="permission-badge permission-view">



                                        <i class="bi bi-eye"></i>



                                        View Only



                                    </span>



                                @endif



                            @elseif(

                                $ownerRequest->status === 'Rejected'

                            )



                                <span class="text-secondary">

                                    Not Granted

                                </span>



                            @else



                                <span class="text-secondary">

                                    Pending

                                </span>



                            @endif



                        </td>



                        {{-- ACCESS PERIOD --}}



<td>

    @if(

        $ownerRequest->status === 'Approved'

        &&

        $ownerShare

    )



        {{-- OPENED DATE & TIME --}}

        @if($ownerShare->start_date)



            <div class="date-normal">

                <strong>

                    <i class="bi bi-unlock me-1"></i>

                    Opened:

                </strong>



                <br>



                {{

                    \Carbon\Carbon::parse(

                        $ownerShare->start_date

                    )->format('d M Y')

                }}



                <br>



                <small>

                    {{

                        \Carbon\Carbon::parse(

                            $ownerShare->start_date

                        )->format('h:i A')

                    }}

                </small>

            </div>



        @endif





        {{-- CLOSED DATE & TIME --}}

        @if($ownerShare->expiry_date)



            <div class="mt-2 date-normal">

                <strong>

                    <i class="bi bi-lock me-1"></i>

                    Closed:

                </strong>



                <br>



                {{

                    \Carbon\Carbon::parse(

                        $ownerShare->expiry_date

                    )->format('d M Y')

                }}



                <br>



                <small>

                    {{

                        \Carbon\Carbon::parse(

                            $ownerShare->expiry_date

                        )->format('h:i A')

                    }}

                </small>

            </div>



        @endif



    @else



        <span class="text-secondary">

            -

        </span>



    @endif

</td>



                        {{-- STATUS --}}



                        <td>



                            @if(

                                $ownerRequest->status === 'Pending'

                            )



                                <span class="status-badge status-pending">

                                    <i class="bi bi-hourglass-split"></i>

                                    Pending

                                </span>



                            @elseif(

                                $ownerRequest->status === 'Approved'

                            )



                                @if($ownerExpired)



                                    <span class="status-badge status-expired">

                                        <i class="bi bi-clock-history"></i>

                                        Expired

                                    </span>



                                @else



                                    <span class="status-badge status-approved">

                                        <i class="bi bi-check-circle"></i>

                                        Approved

                                    </span>



                                @endif



                            @elseif(

                                $ownerRequest->status === 'Rejected'

                            )



                                <span class="status-badge status-rejected">

                                    <i class="bi bi-x-circle"></i>

                                    Rejected

                                </span>



                            @else



                                <span class="status-badge status-expired">

                                    {{ $ownerRequest->status }}

                                </span>



                            @endif



                        </td>





                        {{-- ACTION --}}



                        <td>



                            <div class="action-group">



                                @if(

                                    $ownerRequest->status === 'Pending'

                                )



                                    <a href="{{ route(

                                                'employee.requests',

                                                [

                                                    'request' => $ownerRequest->id,

                                                    'review' => 1

                                                ]

                                            ) }}"

                                            class="btn action-btn btn-review"

                                        >



                                        <i class="bi bi-eye me-1"></i>



                                        Review



                                    </a>



                                @else



                                    <a

                                        href="{{ route(

                                            'employee.requests',

                                            [

                                                'request' => $ownerRequest->id,

                                                'review' => 1

                                            ]

                                        ) }}"

                                        class="btn action-btn btn-view"

                                    >



                                        <i class="bi bi-info-circle me-1"></i>



                                        View



                                    </a>



                                @endif



                            </div>



                        </td>



                    </tr>





                @empty



                    <tr>



                        <td

                            colspan="7"

                            class="empty-state"

                        >



                            <div class="empty-state-icon">



                                <i class="bi bi-inbox"></i>



                            </div>



                            No employees have requested access

                            to your files yet.



                        </td>



                    </tr>



                @endforelse



                </tbody>



            </table>



        </div>



        @if($ownerRequests->hasPages())



            <div class="d-flex justify-content-center mt-4">



                {{ $ownerRequests->appends(

                    request()->except('owner_requests_page')

                )->links() }}



            </div>



        @endif



    </div>

    @endif





</div>



@endsection
