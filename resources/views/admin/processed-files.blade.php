@extends('layouts.admin')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Processed Files</h2>
            <p class="text-muted mb-0">
                Approved, rejected and revoked Internal or Confidential files.
            </p>
        </div>

        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-success px-3 py-2">
                {{ $approvedCount ?? 0 }} Approved
            </span>

            <span class="badge bg-danger px-3 py-2">
                {{ $rejectedCount ?? 0 }} Rejected / Revoked
            </span>

            <a href="{{ route('admin.confidential.files') }}"
               class="btn btn-primary">
                <i class="bi bi-arrow-left me-1"></i>
                Pending Review
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form method="GET"
                  action="{{ route('admin.processed.files') }}"
                  class="row g-3 align-items-end">

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Status</label>

                    <select name="status" class="form-select">
                        <option value="all">All Processed Files</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected / Revoked</option>
                    </select>
                </div>

                <div class="col-md-5">
                    <label class="form-label fw-semibold">Search</label>

                    <input type="text"
                           name="search"
                           value="{{ $search ?? '' }}"
                           class="form-control"
                           placeholder="File name or employee name">
                </div>

                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-1"></i>
                        Filter
                    </button>
                </div>

            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-folder-check me-1"></i>
                    Reviewed Files
                </h5>

                <span class="badge bg-primary">
                    {{ $files->count() }} File(s)
                </span>
            </div>
        </div>

        <div class="card-body p-0">

            @if($files->isEmpty())

                <div class="text-center py-5">
                    <i class="bi bi-folder2-open text-muted"
                       style="font-size:55px;"></i>

                    <h5 class="fw-bold mt-3">
                        No Processed Files Found
                    </h5>

                    <p class="text-muted mb-0">
                        Approved and rejected files will appear here.
                    </p>
                </div>

            @else

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th class="px-4">File</th>
                                <th>Employee</th>
                                <th>Classification</th>
                                <th>Sensitivity</th>
                                <th>Status</th>
                                <th>Processed</th>
                                <th class="text-end px-4">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                        @foreach($files as $file)

                            <tr>
                                <td class="px-4">
                                    <div class="fw-bold">
                                        {{ $file->file_name }}
                                    </div>

                                    <small class="text-muted">
                                        {{ strtoupper($file->file_type ?? '') }}
                                    </small>
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $file->user->name ?? 'Unknown Employee' }}
                                    </div>

                                    <small class="text-muted">
                                        {{ $file->user->email ?? '' }}
                                    </small>
                                </td>

                                <td>
                                    @if(strtolower($file->classification ?? '') === 'confidential')
                                        <span class="badge bg-danger">
                                            Confidential
                                        </span>
                                    @else
                                        <span class="badge bg-warning text-dark">
                                            Internal
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ $file->sensitivity_level ?? 'Unknown' }}

                                    <br>

                                    <small class="text-muted">
                                        {{ number_format((float) ($file->sensitivity_score ?? 0), 2) }}%
                                    </small>
                                </td>

                                <td>
                                    @if($file->approval_status === 'Approved')
                                        <span class="badge bg-success">
                                            Approved
                                        </span>
                                    @else
                                        @if($file->is_encrypted)
                                            <span class="badge bg-dark">
                                                Revoked
                                            </span>
                                        @else
                                            <span class="badge bg-danger">
                                                Rejected
                                            </span>
                                        @endif
                                    @endif
                                </td>

                                <td>
                                    {{ $file->updated_at ? $file->updated_at->format('d M Y, h:i A') : '-' }}
                                </td>

                                <td class="text-end px-4">

                                    @if($file->approval_status === 'Approved')

                                        <form method="POST"
                                              action="{{ route('admin.file.revoke-approval', $file->id) }}"
                                              class="d-inline"
                                              onsubmit="return confirm('Are you sure you want to revoke approval for this file?');">

                                            @csrf

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger">
                                                <i class="bi bi-arrow-counterclockwise me-1"></i>
                                                Revoke Approval
                                            </button>
                                        </form>

                                    @else

                                        @if(!$file->is_encrypted)

                                            <form method="POST"
                                                  action="{{ route('admin.file.return-pending', $file->id) }}"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Return this file to Pending Review?');">

                                                @csrf

                                                <button type="submit"
                                                        class="btn btn-sm btn-warning">
                                                    <i class="bi bi-arrow-repeat me-1"></i>
                                                    Return to Pending
                                                </button>
                                            </form>

                                        @else

                                            <span class="badge bg-secondary">
                                                Approval Revoked
                                            </span>

                                        @endif

                                    @endif

                                </td>
                            </tr>

                        @endforeach

                        </tbody>
                    </table>
                </div>

            @endif

        </div>
    </div>

</div>

@endsection
