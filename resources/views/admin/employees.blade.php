@extends('layouts.admin')

@section('content')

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

@if($errors->any())

<div class="alert alert-danger">

    <strong>Please fix the following errors:</strong>

    <ul class="mb-0">

        @foreach($errors->all() as $error)

            <li>{{ $error }}</li>

        @endforeach

    </ul>

</div>

@endif


<div class="employee-header d-flex justify-content-between align-items-start">

    <div>

        <h1 class="page-title">

            <i class="bi bi-people-fill"></i>

            Employee Management

        </h1>

        <p class="employee-subtitle">

            Manage employee accounts and monitor access status

        </p>

    </div>


    <div class="d-flex gap-2">

        <!-- ADD EMPLOYEE -->

        <button
            type="button"
            class="btn btn-primary"
            data-bs-toggle="modal"
            data-bs-target="#addEmployeeModal">

            <i class="bi bi-person-plus-fill"></i>

            Add Employee

        </button>


        <!-- MORE OPTIONS -->

        <div class="dropdown">

            <button
                class="btn btn-dark"
                data-bs-toggle="dropdown">

                <i class="bi bi-three-dots-vertical"></i>

            </button>

            <ul class="dropdown-menu dropdown-menu-end">

                <li>

                    <button
                        type="button"
                        class="dropdown-item"
                        id="deleteModeBtn">

                        <i class="bi bi-trash"></i>

                        Delete Employee(s)

                    </button>

                </li>

            </ul>

        </div>

    </div>

</div>


<!-- ========================================================= -->
<!-- DELETE TOOLBAR -->
<!-- ========================================================= -->

<div
    id="deleteToolbar"
    class="alert alert-warning d-none">

    <div class="d-flex justify-content-between align-items-center">

        <div>

            <strong>
                Delete Mode Enabled
            </strong>

            <br>

            Select one or more employee account(s) to move to the Recycle Bin.

        </div>

        <div>

            <button
                type="button"
                class="btn btn-secondary"
                id="cancelDelete">

                Cancel

            </button>

            <button
                type="button"
                class="btn btn-danger"
                id="deleteSelected">

                Delete Selected

            </button>

        </div>

    </div>

</div>


<!-- ========================================================= -->
<!-- EMPLOYEE TABLE -->
<!-- ========================================================= -->

<div class="employee-card">

    <div class="table-responsive">

        <form
            id="deleteForm"
            method="POST"
            action="{{ route('admin.employee.delete.selected') }}">

            @csrf

            <table class="employee-table">

                <thead>

                    <tr>

                        <th class="delete-column d-none">
                            Select
                        </th>

                        <th>
                            Employee
                        </th>

                        <th>
                            Email
                        </th>

                        <th>
                            Status
                        </th>

                        <th>
                            Action
                        </th>

                    </tr>

                </thead>

                <tbody>

                @forelse($employees as $employee)

                <tr>

                    <!-- Checkbox -->

                    <td class="delete-column d-none">

                        <input
                            type="checkbox"
                            name="employees[]"
                            value="{{ $employee->id }}">

                    </td>


                    <!-- Employee -->

                    <td>

                        <div class="employee-info">

                            <div class="employee-icon">

                                <i class="bi bi-person-fill"></i>

                            </div>

                            <div>

                                <h5>
                                    {{ $employee->name }}
                                </h5>

                                <small>

                                    Employee ID:
                                    #{{ $employee->id }}

                                </small>

                            </div>

                        </div>

                    </td>


                    <!-- Email -->

                    <td>

                        {{ $employee->email }}

                    </td>


                    <!-- Status -->

                    <td>

                        @if($employee->status == "Blocked")

                            <span class="badge blocked">

                                <i class="bi bi-x-circle"></i>

                                Blocked

                            </span>

                        @elseif($employee->status == "Rejected")

                            <span class="badge blocked">

                                <i class="bi bi-x-circle"></i>

                                Rejected

                            </span>

                        @elseif($employee->status == "Pending")

                            <span class="badge pending">

                                <i class="bi bi-clock"></i>

                                Pending

                            </span>

                        @else

                            <span class="badge approved">

                                <i class="bi bi-check-circle"></i>

                                Approved

                            </span>

                        @endif

                    </td>


                    <!-- Action -->

                    <td>

                        <a
                            href="{{ route('admin.employee.show', $employee->id) }}"
                            class="view-btn">

                            <i class="bi bi-eye"></i>

                            View

                        </a>

                    </td>

                </tr>

                @empty

                <tr>

                    <td
                        colspan="5"
                        class="text-center py-4">

                        No employees found.

                    </td>

                </tr>

                @endforelse

                </tbody>

            </table>

        </form>

    </div>

    @if($employees->hasPages())
        <div class="pagination-wrapper">

            <div class="pagination-summary">
                Showing {{ $employees->firstItem() }} to {{ $employees->lastItem() }} of {{ $employees->total() }} employees
            </div>

            <div class="pagination-right">
                <span class="pagination-result-text">
                    Showing {{ $employees->firstItem() }} to {{ $employees->lastItem() }} of {{ $employees->total() }} results
                </span>

                <nav aria-label="Employee pagination" class="employee-pagination">
                    <ul class="pagination mb-0">
                        <li class="page-item {{ $employees->onFirstPage() ? 'disabled' : '' }}">
                            @if($employees->onFirstPage())
                                <span class="page-link">&lsaquo;</span>
                            @else
                                <a class="page-link" href="{{ $employees->previousPageUrl() }}">&lsaquo;</a>
                            @endif
                        </li>

                        {{-- First page --}}
                        <li class="page-item {{ $employees->currentPage() == 1 ? 'active' : '' }}">
                            <a class="page-link" href="{{ $employees->url(1) }}">1</a>
                        </li>

                        @if($employees->lastPage() > 1)
                            @if($employees->currentPage() > 3)
                                <li class="page-item disabled">
                                    <span class="page-link ellipsis">...</span>
                                </li>
                            @endif

                            @php
                                $startPage = max(2, $employees->currentPage() - 1);
                                $endPage = min($employees->lastPage() - 1, $employees->currentPage() + 1);
                            @endphp

                            @for($page = $startPage; $page <= $endPage; $page++)
                                <li class="page-item {{ $employees->currentPage() == $page ? 'active' : '' }}">
                                    <a class="page-link" href="{{ $employees->url($page) }}">{{ $page }}</a>
                                </li>
                            @endfor

                            @if($employees->currentPage() < $employees->lastPage() - 2)
                                <li class="page-item disabled">
                                    <span class="page-link ellipsis">...</span>
                                </li>
                            @endif

                            <li class="page-item {{ $employees->currentPage() == $employees->lastPage() ? 'active' : '' }}">
                                <a class="page-link" href="{{ $employees->url($employees->lastPage()) }}">{{ $employees->lastPage() }}</a>
                            </li>
                        @endif
                        <li class="page-item {{ $employees->currentPage() == $employees->lastPage() ? 'disabled' : '' }}">
                            @if($employees->currentPage() == $employees->lastPage())
                                <span class="page-link">&rsaquo;</span>
                            @else
                                <a class="page-link" href="{{ $employees->nextPageUrl() }}">&rsaquo;</a>
                            @endif
                        </li>
                    </ul>
                </nav>
            </div>

        </div>
    @endif

</div>



<!-- ========================================================= -->
<!-- ADD EMPLOYEE MODAL -->
<!-- ========================================================= -->

<div
    class="modal fade"
    id="addEmployeeModal"
    tabindex="-1"
    aria-labelledby="addEmployeeModalLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <div>

                    <h5
                        class="modal-title"
                        id="addEmployeeModalLabel">

                        <i class="bi bi-person-plus-fill"></i>

                        Add Employees

                    </h5>

                    <small class="text-muted">

                        Upload an Excel file to create employee accounts.

                    </small>

                </div>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>


            <form
                method="POST"
                action="{{ route('admin.employees.import') }}"
                enctype="multipart/form-data">

                @csrf

                <div class="modal-body">


                    <!-- INFORMATION -->

                    <div class="alert alert-info">

                        <strong>
                            Excel file format
                        </strong>

                        <br>

                        Your Excel file should contain the employee
                        registration information.

                        <br><br>

                        Required columns:

                        <ul class="mb-0">

                            <li>
                                Name
                            </li>

                            <li>
                                Email
                            </li>

                            <li>
                                Password
                            </li>

                        </ul>

                    </div>


                    <!-- FILE -->

                    <div class="mb-3">

                        <label
                            for="employee_excel"
                            class="form-label">

                            Employee Excel File

                        </label>

                        <input
                            type="file"
                            class="form-control"
                            id="employee_excel"
                            name="employee_excel"
                            accept=".xlsx,.xls,.csv"
                            required>

                        <small class="text-muted">

                            Supported formats:
                            .xlsx, .xls, .csv

                        </small>

                    </div>


                    <!-- EMAIL NOTICE -->

                    <div class="alert alert-warning">

                        <i class="bi bi-envelope"></i>

                        After the employees are created,
                        the system will send an email to each employee's
                        Gmail address containing their account details.

                    </div>

                </div>


                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                        Cancel

                    </button>

                    <button
                        type="submit"
                        class="btn btn-primary">

                        <i class="bi bi-upload"></i>

                        Upload & Create Employees

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>



<!-- ========================================================= -->
<!-- JAVASCRIPT -->
<!-- ========================================================= -->

<script>

document.addEventListener("DOMContentLoaded", function () {


    /*
    |--------------------------------------------------------------------------
    | DELETE MODE
    |--------------------------------------------------------------------------
    */

    const deleteBtn =
        document.getElementById("deleteModeBtn");

    const toolbar =
        document.getElementById("deleteToolbar");

    const cancel =
        document.getElementById("cancelDelete");

    const columns =
        document.querySelectorAll(".delete-column");

    const deleteForm =
        document.getElementById("deleteForm");


    /*
    |--------------------------------------------------------------------------
    | ENABLE DELETE MODE
    |--------------------------------------------------------------------------
    */

    deleteBtn.addEventListener("click", function (e) {

        e.preventDefault();

        toolbar.classList.remove("d-none");

        columns.forEach(function (col) {

            col.classList.remove("d-none");

        });

    });


    /*
    |--------------------------------------------------------------------------
    | CANCEL DELETE MODE
    |--------------------------------------------------------------------------
    */

    cancel.addEventListener("click", function () {

        toolbar.classList.add("d-none");

        columns.forEach(function (col) {

            col.classList.add("d-none");

        });


        document
            .querySelectorAll(
                'input[name="employees[]"]'
            )
            .forEach(function (checkbox) {

                checkbox.checked = false;

            });

    });


    /*
    |--------------------------------------------------------------------------
    | DELETE SELECTED EMPLOYEES
    |--------------------------------------------------------------------------
    */

    document
        .getElementById("deleteSelected")
        .addEventListener("click", function () {


            const checked =
                document.querySelectorAll(
                    'input[name="employees[]"]:checked'
                );


            if (checked.length === 0) {

                alert(
                    "Please select at least one employee."
                );

                return;

            }


            const confirmDelete =
                confirm(
                    "Are you sure you want to move the selected employee(s) to the Recycle Bin?"
                );


            if (confirmDelete) {

                deleteForm.submit();

            }

        });

});

</script>


<style>
.pagination-wrapper {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
    padding: 18px 20px;
    background: #ffffff;
    border-top: 1px solid #e5e7eb;
    color: #64748b;
    border-radius: 0 0 16px 16px;
}

.pagination-summary {
    color: #64748b;
    font-size: 14px;
}

.pagination-right {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 12px;
    flex-wrap: wrap;
}

.pagination-result-text {
    color: #64748b;
    font-size: 14px;
    white-space: nowrap;
}

.employee-pagination .pagination {
    display: flex;
    align-items: center;
    gap: 2px;
}

.employee-pagination .page-link {
    min-width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0 10px;
    border: 1px solid #dfe4ea;
    background: #ffffff;
    color: #2563eb;
    font-size: 14px;
    font-weight: 500;
    border-radius: 0 !important;
    text-decoration: none;
}

.employee-pagination .page-item:first-child .page-link {
    border-radius: 8px 0 0 8px !important;
}

.employee-pagination .page-item:last-child .page-link {
    border-radius: 0 8px 8px 0 !important;
}

.employee-pagination .page-link:hover {
    background: #eff6ff;
    border-color: #bfdbfe;
    color: #1d4ed8;
}

.employee-pagination .page-item.active .page-link {
    background: #2563eb;
    border-color: #2563eb;
    color: #ffffff;
}

.employee-pagination .page-item.disabled .page-link {
    background: #f8fafc;
    border-color: #e2e8f0;
    color: #94a3b8;
}

.employee-pagination .page-item.disabled .page-link.ellipsis {
    background: #ffffff;
    border-color: #dfe4ea;
    color: #64748b;
    cursor: default;
}

@media (max-width: 768px) {
    .pagination-wrapper {
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .pagination-summary,
    .pagination-right {
        width: 100%;
        justify-content: center;
        text-align: center;
    }
}
</style>

@endsection