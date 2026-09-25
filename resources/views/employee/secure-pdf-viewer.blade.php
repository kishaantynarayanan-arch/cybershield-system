@extends('layouts.employee')

@section('content')

<style>
    .secure-viewer-page {
        font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
    }

    .secure-viewer-header {
        background: #0f1a2d;
        border: 1px solid #263852;
        border-radius: 16px;
        padding: 18px 20px;
        margin-bottom: 16px;
    }

    .secure-viewer-title {
        color: #ffffff;
        font-size: 20px;
        font-weight: 700;
        margin: 0;
    }

    .secure-viewer-subtitle {
        color: #9fb4cf;
        font-size: 13px;
        margin-top: 5px;
    }

    .secure-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #79e8b6;
        background: rgba(16, 185, 129, .10);
        border: 1px solid rgba(16, 185, 129, .35);
        border-radius: 999px;
        padding: 7px 12px;
        font-size: 12px;
        font-weight: 700;
    }

    .secure-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        background: #111d30;
        border: 1px solid #263852;
        border-radius: 14px;
        padding: 12px 14px;
        margin-bottom: 14px;
    }

    .secure-toolbar-left,
    .secure-toolbar-right {
        display: flex;
        align-items: center;
        gap: 9px;
        flex-wrap: wrap;
    }

    .secure-viewer-stage {
        position: relative;
        background: #172235;
        border: 1px solid #263852;
        border-radius: 16px;
        min-height: 72vh;
        padding: 24px;
        overflow: auto;
        user-select: none;
        -webkit-user-select: none;
    }

    #pdf-canvas {
        display: block;
        margin: 0 auto;
        max-width: 100%;
        height: auto;
        background: #ffffff;
        box-shadow: 0 10px 35px rgba(0, 0, 0, .30);
    }

    .viewer-watermark {
        pointer-events: none;
        position: fixed;
        inset: 0;
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: center;
        color: rgba(15, 23, 42, .10);
        font-size: 34px;
        font-weight: 700;
        transform: rotate(-28deg);
        letter-spacing: 2px;
    }

    .viewer-note {
        color: #c7d7eb;
        font-size: 12px;
    }

    .viewer-note strong {
        color: #ffffff;
    }

    @media (max-width: 768px) {
        .secure-viewer-stage {
            padding: 10px;
        }

        .viewer-watermark {
            font-size: 20px;
        }
    }
</style>


<div
    class="container-fluid py-4 secure-viewer-page"
    oncontextmenu="return false;"
>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            {{ session('error') }}
        </div>
    @endif

    <div class="secure-viewer-header">

        <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap">

            <div>

                <h1 class="secure-viewer-title">
                    <i class="bi bi-shield-lock-fill me-2 text-primary"></i>
                    CyberShield Protected Viewer
                </h1>

                <div class="secure-viewer-subtitle">
                    {{ $file->file_name }}
                </div>

            </div>

            <span class="secure-badge">
                <i class="bi bi-lock-fill"></i>
                Protected View
            </span>

        </div>

    </div>


    <div class="secure-toolbar">

        <div class="secure-toolbar-left">

            <button
                type="button"
                id="prevPage"
                class="btn btn-outline-light btn-sm"
            >
                <i class="bi bi-chevron-left"></i>
                Previous
            </button>

            <button
                type="button"
                id="nextPage"
                class="btn btn-outline-light btn-sm"
            >
                Next
                <i class="bi bi-chevron-right"></i>
            </button>

            <span
                id="pageInfo"
                class="badge bg-secondary"
            >
                Page -
            </span>

        </div>

        <div class="secure-toolbar-right">

            <button
                type="button"
                id="zoomOut"
                class="btn btn-outline-light btn-sm"
                title="Zoom out"
            >
                <i class="bi bi-dash-lg"></i>
            </button>

            <span
                id="zoomLabel"
                class="viewer-note"
            >
                100%
            </span>

            <button
                type="button"
                id="zoomIn"
                class="btn btn-outline-light btn-sm"
                title="Zoom in"
            >
                <i class="bi bi-plus-lg"></i>
            </button>

            @if($canDownloadOriginal)

                <a
                    href="{{ route('employee.shared.secure-viewer.download', $share->id) }}"
                    class="btn btn-success btn-sm"
                >
                    <i class="bi bi-download me-1"></i>
                    Download Original
                </a>

            @endif


            @if($canDownloadOriginal)

                <form
                    method="POST"
                    action="{{ route('external.share.generate', $share->id) }}"
                    class="d-inline"
                    onsubmit="return confirm('Generate a temporary External Share Key for this Internal file?');"
                >
                    @csrf

                    <button
                        type="submit"
                        class="btn btn-outline-info btn-sm"
                    >
                        <i class="bi bi-whatsapp me-1"></i>
                        Generate External Share Key
                    </button>
                </form>

            @endif


            <a
                href="{{ route('employee.shared') }}"
                class="btn btn-secondary btn-sm"
            >
                <i class="bi bi-arrow-left me-1"></i>
                Exit Viewer
            </a>

        </div>

    </div>


    <div class="alert alert-warning py-2">
        <i class="bi bi-shield-exclamation me-2"></i>
        <strong>Protected mode:</strong>

        @if($canDownloadOriginal)
            Download is available only because the file owner granted
            Download Only permission for this Internal file.
            Print and Save-to-Drive controls remain disabled.
        @else
            This file is View Only. Download, Print and Save-to-Drive controls are disabled.
        @endif
    </div>


    <div class="secure-viewer-stage">

        <canvas id="pdf-canvas"></canvas>

        <div
            id="viewerLoading"
            class="text-center text-light py-5"
        >
            <div class="spinner-border spinner-border-sm me-2"></div>
            Loading protected document...
        </div>

    </div>


    <div class="mt-3 viewer-note">
        <i class="bi bi-info-circle me-1"></i>
        Access remains subject to the owner's approved access period.
        <strong>Do not distribute confidential information.</strong>
    </div>

</div>


<div class="viewer-watermark">
    {{ auth()->user()->name }} • CYBERSHIELD
</div>


<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const pdfUrl =
        @json(
            route(
                'employee.shared.secure-pdf.stream',
                $share->id
            )
        );

    pdfjsLib.GlobalWorkerOptions.workerSrc =
        'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

    const canvas =
        document.getElementById('pdf-canvas');

    const context =
        canvas.getContext('2d');

    const pageInfo =
        document.getElementById('pageInfo');

    const zoomLabel =
        document.getElementById('zoomLabel');

    const loading =
        document.getElementById('viewerLoading');

    let pdfDocument = null;
    let pageNumber = 1;
    let scale = 1.25;
    let rendering = false;
    let pendingPage = null;


    async function renderPage(number) {

        rendering = true;

        const page =
            await pdfDocument.getPage(number);

        const viewport =
            page.getViewport({
                scale: scale
            });

        canvas.width =
            viewport.width;

        canvas.height =
            viewport.height;

        await page.render({
            canvasContext: context,
            viewport: viewport
        }).promise;

        rendering = false;

        pageInfo.textContent =
            'Page ' +
            pageNumber +
            ' of ' +
            pdfDocument.numPages;

        zoomLabel.textContent =
            Math.round(
                scale / 1.25 * 100
            ) +
            '%';

        if (loading) {
            loading.style.display = 'none';
        }

        if (pendingPage !== null) {

            const next =
                pendingPage;

            pendingPage = null;

            renderPage(next);
        }
    }


    function queueRender(number) {

        if (rendering) {
            pendingPage = number;
            return;
        }

        renderPage(number);
    }


    document
        .getElementById('prevPage')
        .addEventListener(
            'click',
            function () {

                if (
                    !pdfDocument ||
                    pageNumber <= 1
                ) {
                    return;
                }

                pageNumber--;

                queueRender(
                    pageNumber
                );
            }
        );


    document
        .getElementById('nextPage')
        .addEventListener(
            'click',
            function () {

                if (
                    !pdfDocument ||
                    pageNumber >=
                        pdfDocument.numPages
                ) {
                    return;
                }

                pageNumber++;

                queueRender(
                    pageNumber
                );
            }
        );


    document
        .getElementById('zoomIn')
        .addEventListener(
            'click',
            function () {

                if (!pdfDocument) {
                    return;
                }

                scale =
                    Math.min(
                        2.25,
                        scale + 0.15
                    );

                queueRender(
                    pageNumber
                );
            }
        );


    document
        .getElementById('zoomOut')
        .addEventListener(
            'click',
            function () {

                if (!pdfDocument) {
                    return;
                }

                scale =
                    Math.max(
                        0.70,
                        scale - 0.15
                    );

                queueRender(
                    pageNumber
                );
            }
        );


    pdfjsLib
        .getDocument({
            url: pdfUrl,
            withCredentials: true
        })
        .promise
        .then(function (pdf) {

            pdfDocument = pdf;

            renderPage(
                pageNumber
            );
        })
        .catch(function () {

            if (loading) {
                loading.innerHTML =
                    '<div class="alert alert-danger">' +
                    '<i class="bi bi-exclamation-triangle me-2"></i>' +
                    'Unable to load this protected PDF.' +
                    '</div>';
            }
        });


    document.addEventListener(
        'keydown',
        function (event) {

            const key =
                event.key.toLowerCase();

            if (
                event.ctrlKey &&
                (
                    key === 's' ||
                    key === 'p'
                )
            ) {
                event.preventDefault();
            }
        }
    );

});
</script>

@endsection
