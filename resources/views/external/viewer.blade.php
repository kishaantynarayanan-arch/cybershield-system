<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <title>
        CyberShield Protected Viewer
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <style>
        body {
            margin: 0;
            min-height: 100vh;
            background: #0b1425;
            color: #ffffff;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        .viewer-page {
            padding: 22px;
        }

        .viewer-header,
        .viewer-toolbar {
            max-width: 1180px;
            margin-left: auto;
            margin-right: auto;
            background: #101b2f;
            border: 1px solid #2a4165;
            border-radius: 16px;
        }

        .viewer-header {
            padding: 17px 20px;
            margin-bottom: 12px;
        }

        .viewer-toolbar {
            padding: 11px 13px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
        }

        .viewer-stage {
            position: relative;
            max-width: 1180px;
            min-height: 72vh;
            margin: 0 auto;
            padding: 22px;
            border: 1px solid #2a4165;
            border-radius: 16px;
            background: #162239;
            overflow: auto;
            user-select: none;
        }

        #pdf-canvas {
            display: block;
            margin: 0 auto;
            max-width: 100%;
            height: auto;
            background: white;
            box-shadow: 0 12px 38px rgba(0,0,0,.35);
        }

        .watermark {
            pointer-events: none;
            position: fixed;
            inset: 0;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            font-weight: 800;
            color: rgba(15,23,42,.12);
            transform: rotate(-27deg);
        }

        @media print {
            body * {
                visibility: hidden !important;
            }

            body::before {
                content: "Printing is disabled for CyberShield external protected content.";
                visibility: visible !important;
                position: fixed;
                inset: 0;
                display: flex;
                align-items: center;
                justify-content: center;
                background: #ffffff;
                color: #111827;
                font-size: 22px;
                font-weight: 800;
            }
        }
    </style>
</head>

<body oncontextmenu="return false;">

<div class="viewer-page">

    <div class="viewer-header">

        <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">

            <div>

                <h3 class="mb-1 fw-bold">
                    <i class="bi bi-shield-lock-fill text-primary me-2"></i>
                    CyberShield Protected Viewer
                </h3>

                <div class="text-secondary">
                    {{ $file->file_name }}
                </div>

            </div>

            <span class="badge text-bg-success px-3 py-2">
                External Protected View
            </span>

        </div>

    </div>


    <div class="viewer-toolbar">

        <div class="d-flex gap-2 flex-wrap">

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
                class="badge text-bg-secondary align-self-center"
            >
                Page -
            </span>

        </div>


        <div class="d-flex gap-2 align-items-center flex-wrap">

            <button
                type="button"
                id="zoomOut"
                class="btn btn-outline-light btn-sm"
            >
                <i class="bi bi-dash-lg"></i>
            </button>

            <span id="zoomLabel">
                100%
            </span>

            <button
                type="button"
                id="zoomIn"
                class="btn btn-outline-light btn-sm"
            >
                <i class="bi bi-plus-lg"></i>
            </button>

            <a
                href="{{ route('external.share.form') }}"
                class="btn btn-secondary btn-sm"
            >
                <i class="bi bi-box-arrow-left me-1"></i>
                Exit Viewer
            </a>

        </div>

    </div>


    <div
        class="alert alert-warning mx-auto"
        style="max-width:1180px;"
    >
        <i class="bi bi-shield-exclamation me-2"></i>

        <strong>External protected mode:</strong>
        viewing only. Original-file download, printing and Save-to-Drive controls are not provided.
    </div>


    <div class="viewer-stage">

        <canvas id="pdf-canvas"></canvas>

        <div
            id="viewerLoading"
            class="text-center py-5"
        >
            <div class="spinner-border spinner-border-sm me-2"></div>
            Loading protected document...
        </div>

    </div>

</div>


<div class="watermark">
    EXTERNAL RECIPIENT • CYBERSHIELD
</div>


<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>

<script>
document.addEventListener(
    'DOMContentLoaded',
    function () {

        const pdfUrl =
            @json(
                route(
                    'external.share.stream',
                    $externalShare->id
                )
            );

        pdfjsLib.GlobalWorkerOptions.workerSrc =
            'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

        const canvas =
            document.getElementById(
                'pdf-canvas'
            );

        const context =
            canvas.getContext('2d');

        const pageInfo =
            document.getElementById(
                'pageInfo'
            );

        const zoomLabel =
            document.getElementById(
                'zoomLabel'
            );

        const loading =
            document.getElementById(
                'viewerLoading'
            );

        let pdfDocument = null;
        let pageNumber = 1;
        let scale = 1.25;
        let rendering = false;
        let pendingPage = null;


        async function renderPage(
            number
        ) {
            rendering = true;

            const page =
                await pdfDocument.getPage(
                    number
                );

            const viewport =
                page.getViewport({
                    scale: scale
                });

            canvas.width =
                viewport.width;

            canvas.height =
                viewport.height;

            await page.render({
                canvasContext:
                    context,

                viewport:
                    viewport
            }).promise;

            rendering = false;

            pageInfo.textContent =
                'Page ' +
                pageNumber +
                ' of ' +
                pdfDocument.numPages;

            zoomLabel.textContent =
                Math.round(
                    scale /
                    1.25 *
                    100
                ) +
                '%';

            if (loading) {
                loading.style.display =
                    'none';
            }

            if (
                pendingPage !== null
            ) {
                const next =
                    pendingPage;

                pendingPage = null;

                renderPage(next);
            }
        }


        function queueRender(
            number
        ) {
            if (rendering) {
                pendingPage =
                    number;

                return;
            }

            renderPage(number);
        }


        document
            .getElementById(
                'prevPage'
            )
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
            .getElementById(
                'nextPage'
            )
            .addEventListener(
                'click',
                function () {
                    if (
                        !pdfDocument ||
                        pageNumber >=
                            pdfDocument
                                .numPages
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
            .getElementById(
                'zoomIn'
            )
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
            .getElementById(
                'zoomOut'
            )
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
                        'Unable to load this protected file.' +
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
    }
);
</script>

</body>
</html>
