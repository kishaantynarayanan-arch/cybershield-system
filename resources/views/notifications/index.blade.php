@extends('layouts.employee')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h1 class="page-title mb-2">
                <i class="bi bi-bell-fill"></i>
                All Notifications
            </h1>

            <p class="text-light opacity-75">
                View your complete notification history.
            </p>

        </div>

    </div>


    <div
        class="card shadow"
        style="
            background:#111827;
            border-radius:18px;
            border:1px solid rgba(255,255,255,.08);
        "
    >

        <div class="card-body p-4">


            @forelse(
                $notifications
                as $notification
            )

                <div
                    class="p-3 mb-3 rounded"
                    style="
                        background:
                        {{ !$notification->is_read
                            ? 'rgba(59,130,246,.12)'
                            : 'rgba(255,255,255,.03)' }};
                        border:
                        1px solid
                        {{ !$notification->is_read
                            ? 'rgba(59,130,246,.35)'
                            : 'rgba(255,255,255,.08)' }};
                    "
                >

                    <div class="d-flex gap-3">


                        <div style="font-size:24px;">

                            @if(
                                $notification->type
                                === 'danger'
                            )

                                🔴

                            @elseif(
                                $notification->type
                                === 'warning'
                            )

                                ⚠️

                            @elseif(
                                $notification->type
                                === 'success'
                            )

                                🟢

                            @else

                                🔔

                            @endif

                        </div>


                        <div class="flex-grow-1">

                            <div
                                class="fw-bold text-white"
                            >

                                {{ $notification->title }}


                                @if(
                                    !$notification->is_read
                                )

                                    <span
                                        class="badge bg-primary ms-2"
                                    >
                                        New
                                    </span>

                                @endif

                            </div>


                            <div
                                class="text-secondary mt-1"
                            >

                                {{ $notification->message }}

                            </div>


                            <small
                                class="text-secondary"
                            >

                                {{ $notification->created_at->format(
                                    'd M Y, h:i A'
                                ) }}

                            </small>

                        </div>


                        <div>

                            @if(
                                !$notification->is_read
                            )

                                <form
                                    method="POST"
                                    action="{{ route(
                                        'notifications.read',
                                        $notification->id
                                    ) }}"
                                >

                                    @csrf

                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-primary"
                                    >

                                        Open

                                    </button>

                                </form>

                            @endif

                        </div>

                    </div>

                </div>

            @empty

                <div
                    class="text-center text-secondary py-5"
                >

                    <i
                        class="bi bi-bell-slash"
                        style="font-size:45px;"
                    ></i>

                    <h5 class="mt-3">
                        No notifications
                    </h5>

                    <p>
                        You do not have any notifications yet.
                    </p>

                </div>

            @endforelse


            <div class="mt-4">

                {{ $notifications->links() }}

            </div>

        </div>

    </div>

</div>

@endsection