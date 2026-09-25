@extends('layouts.employee')

@section('content')

@php
    $isViewOnly = $share->permission !== 'download';
@endphp

<style>

    .protected-viewer-page {
        width: 100%;
        padding: 22px 0 40px;
    }

    .protected-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 22px;
    }

    .protected-page-heading {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .protected-page-icon {
        width: 58px;
        height: 58px;
        min-width: 58px;
        border-radius: 16px;

        display: flex;
        align-items: center;
        justify-content: center;

        background:
            linear-gradient(
                135deg,
                #3159d9,
                #5d7df5
            );

        color: #ffffff;
        font-size: 25px;

        box-shadow:
            0 8px 22px
            rgba(49, 89, 217, .28);
    }

    .protected-page-header h2 {
        margin: 0;
        color: #ffffff;
        font-size: 29px;
        font-weight: 700;
    }

    .protected-page-header p {
        margin: 4px 0 0;
        color: #94a3b8;
        font-size: 13px;
    }

    .back-request-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;

        padding: 10px 15px;

        border-radius: 9px;
        border:
            1px solid
            rgba(148, 163, 184, .30);

        background:
            rgba(15, 23, 42, .70);

        color: #e2e8f0;

        font-size: 13px;
        font-weight: 600;

        text-decoration: none;

        transition: .2s ease;
    }

    .back-request-btn:hover {
        background: #1e293b;
        border-color:
            rgba(96, 165, 250, .45);
        color: #ffffff;
    }


    /* ==========================================================
       MAIN VIEWER
    ========================================================== */

    .protected-viewer-shell {
        width: 100%;

        background: #0f172a;

        border:
            1px solid
            rgba(148, 163, 184, .13);

        border-radius: 18px;

        overflow: hidden;

        box-shadow:
            0 18px 45px
            rgba(0, 0, 0, .27);
    }


    /* ==========================================================
       FILE HEADER
    ========================================================== */

    .protected-viewer-header {
        background: #111827;
        color: #ffffff;

        padding: 17px 20px;

        display: flex;
        align-items: center;
        justify-content: space-between;

        gap: 16px;

        border-bottom:
            1px solid
            rgba(148, 163, 184, .11);
    }

    .protected-file-info {
        display: flex;
        align-items: center;
        gap: 12px;

        min-width: 0;
    }

    .protected-file-icon {
        width: 42px;
        height: 42px;
        min-width: 42px;

        border-radius: 11px;

        display: flex;
        align-items: center;
        justify-content: center;

        background:
            rgba(59, 130, 246, .12);

        color: #60a5fa;

        font-size: 19px;
    }

    .protected-viewer-title {
        min-width: 0;
    }

    .protected-viewer-title strong {
        display: block;

        color: #f8fafc;

        font-size: 15px;
        font-weight: 600;

        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .protected-viewer-title small {
        display: block;

        margin-top: 3px;

        color: #64748b;

        font-size: 12px;
    }


    /* ==========================================================
       BADGES
    ========================================================== */

    .protected-header-badges {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 8px;

        flex-shrink: 0;
    }

    .protected-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;

        border-radius: 999px;

        padding: 7px 11px;

        font-size: 11px;
        font-weight: 700;

        white-space: nowrap;
    }

    .protected-badge-security {
        background:
            rgba(37, 99, 235, .17);

        color: #60a5fa;

        border:
            1px solid
            rgba(59, 130, 246, .20);
    }

    .protected-badge-view {
        background:
            rgba(245, 158, 11, .13);

        color: #fbbf24;

        border:
            1px solid
            rgba(245, 158, 11, .18);
    }

    .protected-badge-download {
        background:
            rgba(34, 197, 94, .13);

        color: #4ade80;

        border:
            1px solid
            rgba(34, 197, 94, .20);
    }


    /* ==========================================================
       SECURITY BAR
    ========================================================== */

    .security-information-bar {
        padding: 11px 20px;

        display: flex;
        align-items: center;
        gap: 9px;

        background:
            rgba(30, 41, 59, .72);

        border-bottom:
            1px solid
            rgba(148, 163, 184, .08);

        color: #94a3b8;

        font-size: 12px;
    }

    .security-information-bar i {
        color: #60a5fa;
        font-size: 14px;
    }


    /* ==========================================================
       VIEWER AREA
    ========================================================== */

    .document-area {
        width: 100%;

        height:
            calc(100vh - 315px);

        min-height: 620px;

        overflow: auto;

        padding: 24px;

        background: #1e293b;

        scrollbar-width: thin;

        scrollbar-color:
            #475569
            #1e293b;
    }

    .document-area::-webkit-scrollbar {
        width: 9px;
        height: 9px;
    }

    .document-area::-webkit-scrollbar-track {
        background: #1e293b;
    }

    .document-area::-webkit-scrollbar-thumb {
        background: #475569;
        border-radius: 20px;
    }


    /* ==========================================================
       PDF.JS PAGES
    ========================================================== */

    .pdf-pages {
        width: 100%;

        display: flex;
        flex-direction: column;
        align-items: center;

        gap: 20px;

        user-select: none;
        -webkit-user-select: none;
        -moz-user-select: none;

        -webkit-touch-callout: none;
    }

    .pdf-page-container {
        position: relative;

        max-width: 100%;

        background: #ffffff;

        border-radius: 4px;

        overflow: hidden;

        box-shadow:
            0 10px 30px
            rgba(0, 0, 0, .42);

        user-select: none;
        -webkit-user-select: none;
    }

    .pdf-page-canvas {
        display: block;

        max-width: 100%;
        height: auto;

        background: #ffffff;

        user-select: none;
        -webkit-user-select: none;

        -webkit-user-drag: none;
    }


    /* ==========================================================
       LOADING
    ========================================================== */

    .viewer-loading {
        min-height: 450px;

        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;

        color: #cbd5e1;

        gap: 12px;
    }

    .viewer-spinner {
        width: 38px;
        height: 38px;

        border-radius: 50%;

        border:
            4px solid
            rgba(96, 165, 250, .20);

        border-top-color: #60a5fa;

        animation:
            viewerSpin .75s linear infinite;
    }

    @keyframes viewerSpin {

        to {
            transform: rotate(360deg);
        }

    }


    /* ==========================================================
       IMAGE PREVIEW
    ========================================================== */

    .protected-image-wrapper {
        min-height: 560px;

        display: flex;
        align-items: center;
        justify-content: center;
    }

    .protected-image {
        display: block;

        max-width: 100%;
        max-height: 75vh;

        object-fit: contain;

        background: #ffffff;

        border-radius: 4px;

        box-shadow:
            0 10px 30px
            rgba(0, 0, 0, .42);

        user-select: none;
        -webkit-user-select: none;

        -webkit-user-drag: none;
    }


    /* ==========================================================
       TEXT PREVIEW
    ========================================================== */

    .protected-text {
        width: min(900px, 100%);

        min-height: 560px;

        margin: 0 auto;

        padding: 35px;

        background: #ffffff;

        color: #111827;

        border-radius: 4px;

        white-space: pre-wrap;

        font-family:
            Arial,
            sans-serif;

        line-height: 1.65;

        box-shadow:
            0 10px 30px
            rgba(0, 0, 0, .42);

        user-select: none;
        -webkit-user-select: none;
    }


    /* ==========================================================
       ERROR / UNSUPPORTED
    ========================================================== */

    .viewer-message {
        min-height: 520px;

        display: flex;
        align-items: center;
        justify-content: center;

        text-align: center;
    }

    .viewer-message-inner {
        max-width: 440px;

        padding: 40px;

        color: #cbd5e1;
    }

    .viewer-message-inner i {
        display: block;

        margin-bottom: 14px;

        font-size: 48px;

        color: #60a5fa;
    }

    .viewer-message-inner h4 {
        color: #ffffff;
    }

    .viewer-message-inner p {
        color: #94a3b8;
    }


    /* ==========================================================
       FOOTER
    ========================================================== */

    .protected-note {
        min-height: 48px;

        padding: 12px 20px;

        display: flex;
        align-items: center;
        justify-content: space-between;

        gap: 15px;

        background: #111827;

        border-top:
            1px solid
            rgba(148, 163, 184, .10);
    }

    .protected-note-left {
        display: flex;
        align-items: center;
        gap: 8px;

        color: #94a3b8;

        font-size: 12px;
    }

    .protected-note-left i {
        color: #60a5fa;
    }

    .protected-note-right {
        color: #64748b;

        font-size: 11px;

        white-space: nowrap;
    }


    /* ==========================================================
       VIEW-ONLY PAGE PROTECTION
    ========================================================== */

    .cybershield-view-only,
    .cybershield-view-only * {

        user-select:
            none !important;

        -webkit-user-select:
            none !important;

        -moz-user-select:
            none !important;

        -ms-user-select:
            none !important;

        -webkit-touch-callout:
            none !important;
    }


    /* ==========================================================
       RESPONSIVE
    ========================================================== */

    @media (max-width: 768px) {

        .protected-page-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .protected-page-icon {
            width: 48px;
            height: 48px;
            min-width: 48px;
        }

        .protected-page-header h2 {
            font-size: 23px;
        }

        .protected-viewer-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .protected-header-badges {
            justify-content: flex-start;
        }

        .document-area {
            min-height: 500px;

            height:
                calc(100vh - 390px);

            padding: 10px;
        }

        .protected-note {
            flex-direction: column;
            align-items: flex-start;
        }

    }


    /* ==========================================================
       PRINT PROTECTION
    ========================================================== */

    @media print {

        body * {
            visibility:
                hidden !important;
        }

        body::before {
            content:
                "Printing is disabled for protected CyberShield content.";

            visibility:
                visible !important;

            position: fixed;

            inset: 0;

            display: flex;
            align-items: center;
            justify-content: center;

            background: #ffffff;
            color: #111827;

            padding: 30px;

            font-size: 22px;
            font-weight: 700;

            text-align: center;
        }

    }

</style>


<div
    class="
        container-fluid
        protected-viewer-page
        {{ $isViewOnly ? 'cybershield-view-only' : '' }}
    "
    id="cyberShieldProtectedPage"
>


    {{-- PAGE HEADER --}}

    <div class="protected-page-header">


        <div class="protected-page-heading">


            <div class="protected-page-icon">

                <i class="bi bi-file-earmark-lock-fill"></i>

            </div>


            <div>

                <h2>
                    Protected File Viewer
                </h2>

                <p>
                    Secure in-browser document access
                </p>

            </div>


        </div>


        <a
            href="{{ route('employee.shared') }}"
            class="back-request-btn"
        >

            <i class="bi bi-arrow-left"></i>

            Back to My Requests

        </a>


    </div>



    {{-- VIEWER --}}

    <div class="protected-viewer-shell">


        {{-- FILE INFORMATION --}}

        <div class="protected-viewer-header">


            <div class="protected-file-info">


                <div class="protected-file-icon">

                    <i class="bi bi-file-earmark-text"></i>

                </div>


                <div class="protected-viewer-title">

                    <strong>

                        {{ $file->file_name }}

                    </strong>

                    <small>

                        Access through CyberShield secure viewer

                    </small>

                </div>


            </div>


            <div class="protected-header-badges">


                @if($isViewOnly)

                    <span
                        class="
                            protected-badge
                            protected-badge-view
                        "
                    >

                        <i class="bi bi-eye-fill"></i>

                        View Only

                    </span>

                @else

                    <span
                        class="
                            protected-badge
                            protected-badge-download
                        "
                    >

                        <i class="bi bi-download"></i>

                        View & Download

                    </span>

                @endif


                <span
                    class="
                        protected-badge
                        protected-badge-security
                    "
                >

                    <i class="bi bi-shield-lock-fill"></i>

                    Protected

                </span>


            </div>


        </div>



        {{-- SECURITY INFORMATION --}}

        <div class="security-information-bar">

            <i class="bi bi-shield-check"></i>


            @if($isViewOnly)

                <span>

                    View-only protection is active.
                    Copying, saving and printing are restricted.

                </span>

            @else

                <span>

                    This document is displayed through
                    CyberShield secure access.

                </span>

            @endif


        </div>



        {{-- DOCUMENT AREA --}}

        <div
            class="document-area"
            id="documentArea"
        >


            @if($previewType === 'pdf')


                <div
                    class="pdf-pages"
                    id="pdfPages"
                >


                    <div
                        class="viewer-loading"
                        id="pdfLoading"
                    >

                        <div class="viewer-spinner"></div>

                        <span>
                            Loading protected document...
                        </span>

                    </div>


                </div>


            @elseif($previewType === 'image')


                <div class="protected-image-wrapper">


                    <img
                        class="protected-image"
                        src="{{ $streamUrl }}"
                        alt="Protected document"
                        draggable="false"
                        id="protectedImage"
                    >


                </div>


            @elseif($previewType === 'text')


                <div
                    class="protected-text"
                    id="protectedText"
                >

                    Loading protected document...

                </div>


            @else


                <div class="viewer-message">


                    <div class="viewer-message-inner">


                        <i class="bi bi-file-earmark-lock-fill"></i>


                        <h4>

                            Preview unavailable

                        </h4>


                        <p>

                            Secure browser preview is not
                            available for this file type.

                        </p>


                    </div>


                </div>


            @endif


        </div>



        {{-- FOOTER --}}

        <div class="protected-note">


            <div class="protected-note-left">

                <i class="bi bi-shield-lock-fill"></i>


                @if($isViewOnly)

                    <span>

                        Protected view —
                        download, copy and print restrictions active.

                    </span>

                @else

                    <span>

                        CyberShield protected document session.

                    </span>

                @endif


            </div>


            <div class="protected-note-right">

                <i class="bi bi-lock-fill me-1"></i>

                Secure Access

            </div>


        </div>


    </div>


</div>


{{-- ============================================================
     PDF.JS

     IMPORTANT:
     PDF is rendered into canvas instead of Chrome's native
     PDF viewer.
============================================================ --}}

<script
    src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"
></script>


<script>

document.addEventListener(
    'DOMContentLoaded',
    async function () {


        const isViewOnly =
            @json($isViewOnly);


        const previewType =
            @json($previewType);


        const streamUrl =
            @json($streamUrl);



        /* ========================================================
           BLOCK FUNCTION
        ======================================================== */

        const blockAction =
            function (event) {

                if (!isViewOnly) {
                    return true;
                }

                event.preventDefault();

                event.stopPropagation();

                return false;
            };



        /* ========================================================
           VIEW-ONLY PROTECTION
        ======================================================== */

        if (isViewOnly) {


            /*
            |------------------------------------------------------
            | RIGHT CLICK
            |------------------------------------------------------
            */

            document.addEventListener(
                'contextmenu',
                blockAction,
                true
            );


            /*
            |------------------------------------------------------
            | COPY / CUT
            |------------------------------------------------------
            */

            document.addEventListener(
                'copy',
                blockAction,
                true
            );

            document.addEventListener(
                'cut',
                blockAction,
                true
            );


            /*
            |------------------------------------------------------
            | TEXT SELECTION
            |------------------------------------------------------
            */

            document.addEventListener(
                'selectstart',
                blockAction,
                true
            );


            /*
            |------------------------------------------------------
            | DRAG
            |------------------------------------------------------
            */

            document.addEventListener(
                'dragstart',
                blockAction,
                true
            );


            /*
            |------------------------------------------------------
            | PRINT
            |------------------------------------------------------
            */

            window.print =
                function () {

                    return false;

                };


            /*
            |------------------------------------------------------
            | KEYBOARD
            |------------------------------------------------------
            */

            document.addEventListener(
                'keydown',
                function (event) {


                    const key =
                        String(
                            event.key || ''
                        ).toLowerCase();


                    const controlPressed =
                        event.ctrlKey ||
                        event.metaKey;


                    if (
                        controlPressed &&
                        [
                            'c',
                            'x',
                            'a',
                            's',
                            'p',
                            'u'
                        ].includes(key)
                    ) {

                        blockAction(event);

                    }


                },
                true
            );


            /*
            |------------------------------------------------------
            | CLEAR SELECTION
            |------------------------------------------------------
            */

            document.addEventListener(
                'mouseup',
                function () {

                    try {

                        const selection =
                            window.getSelection();

                        if (selection) {

                            selection.removeAllRanges();

                        }

                    }
                    catch (error) {

                        // Ignore.

                    }

                }
            );

        }



        /* ========================================================
           PDF PREVIEW
        ======================================================== */

        if (previewType === 'pdf') {


            const pagesContainer =
                document.getElementById(
                    'pdfPages'
                );


            const loadingElement =
                document.getElementById(
                    'pdfLoading'
                );


            try {


                if (
                    typeof pdfjsLib ===
                    'undefined'
                ) {

                    throw new Error(
                        'PDF viewer library could not be loaded.'
                    );

                }


                pdfjsLib.GlobalWorkerOptions.workerSrc =
                    'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';



                /*
                |--------------------------------------------------
                | LOAD PROTECTED PDF
                |--------------------------------------------------
                */

                const loadingTask =
                    pdfjsLib.getDocument({

                        url: streamUrl,

                        withCredentials: true,

                        disableAutoFetch: false,

                        disableStream: false

                    });


                const pdf =
                    await loadingTask.promise;


                if (loadingElement) {

                    loadingElement.remove();

                }



                /*
                |--------------------------------------------------
                | RENDER EVERY PAGE
                |--------------------------------------------------
                */

                for (
                    let pageNumber = 1;
                    pageNumber <= pdf.numPages;
                    pageNumber++
                ) {


                    const page =
                        await pdf.getPage(
                            pageNumber
                        );


                    /*
                    |----------------------------------------------
                    | Base rendering scale
                    |----------------------------------------------
                    */

                    const baseViewport =
                        page.getViewport({
                            scale: 1
                        });


                    /*
                    |----------------------------------------------
                    | Fit approximately A4 width
                    |----------------------------------------------
                    */

                    const desiredWidth =
                        Math.min(
                            900,
                            document
                                .getElementById(
                                    'documentArea'
                                )
                                .clientWidth -
                                60
                        );


                    const scale =
                        desiredWidth /
                        baseViewport.width;


                    const viewport =
                        page.getViewport({
                            scale:
                                Math.max(
                                    0.8,
                                    scale
                                )
                        });



                    /*
                    |----------------------------------------------
                    | PAGE CONTAINER
                    |----------------------------------------------
                    */

                    const pageContainer =
                        document.createElement(
                            'div'
                        );


                    pageContainer.className =
                        'pdf-page-container';



                    /*
                    |----------------------------------------------
                    | CANVAS
                    |----------------------------------------------
                    */

                    const canvas =
                        document.createElement(
                            'canvas'
                        );


                    canvas.className =
                        'pdf-page-canvas';


                    canvas.width =
                        Math.floor(
                            viewport.width
                        );


                    canvas.height =
                        Math.floor(
                            viewport.height
                        );


                    canvas.setAttribute(
                        'draggable',
                        'false'
                    );


                    canvas.addEventListener(
                        'contextmenu',
                        blockAction,
                        true
                    );


                    canvas.addEventListener(
                        'dragstart',
                        blockAction,
                        true
                    );


                    pageContainer.appendChild(
                        canvas
                    );


                    pagesContainer.appendChild(
                        pageContainer
                    );



                    /*
                    |----------------------------------------------
                    | RENDER
                    |----------------------------------------------
                    */

                    const context =
                        canvas.getContext(
                            '2d',
                            {
                                alpha: false
                            }
                        );


                    await page.render({

                        canvasContext:
                            context,

                        viewport:
                            viewport

                    }).promise;


                }


            }
            catch (error) {


                console.error(
                    'CyberShield PDF preview error:',
                    error
                );


                pagesContainer.innerHTML = `

                    <div class="viewer-message">

                        <div class="viewer-message-inner">

                            <i class="bi bi-exclamation-triangle-fill"></i>

                            <h4>
                                Protected document could not be displayed.
                            </h4>

                            <p>
                                Please return to My Requests
                                and try again.
                            </p>

                        </div>

                    </div>

                `;


            }


        }



        /* ========================================================
           TEXT PREVIEW
        ======================================================== */

        if (previewType === 'text') {


            const textElement =
                document.getElementById(
                    'protectedText'
                );


            try {


                const response =
                    await fetch(
                        streamUrl,
                        {
                            credentials:
                                'same-origin',

                            cache:
                                'no-store'
                        }
                    );


                if (!response.ok) {

                    throw new Error(
                        'Unable to load protected text file.'
                    );

                }


                const text =
                    await response.text();


                textElement.textContent =
                    text;


            }
            catch (error) {


                textElement.textContent =
                    'Protected document could not be displayed.';


            }


        }



        /* ========================================================
           IMAGE PROTECTION
        ======================================================== */

        const protectedImage =
            document.getElementById(
                'protectedImage'
            );


        if (
            protectedImage &&
            isViewOnly
        ) {


            protectedImage.addEventListener(
                'contextmenu',
                blockAction,
                true
            );


            protectedImage.addEventListener(
                'dragstart',
                blockAction,
                true
            );


        }


    }
);

</script>

@endsection