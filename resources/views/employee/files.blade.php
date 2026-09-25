@extends('layouts.employee')

@section('content')

<style>
/* =========================================================
   CYBERSHIELD - MY FILES PAGE DESIGN
   Design changes only: no PHP / JS / workflow changes.
   ========================================================= */

/* Keep the page compact below the top navigation. */
.content {
    padding-top: 14px !important;
    padding-bottom: 30px !important;
}

/* Remove the extra Bootstrap vertical spacing from the page container. */
.content > .container,
.container.py-4 {
    max-width: 1500px;
    padding-top: 0 !important;
    padding-bottom: 0 !important;
}

/* =========================================================
   PAGE HEADER
   ========================================================= */
.page-header-responsive {
    gap: 24px;
    margin-bottom: 22px !important;
    min-height: 78px;
}

.page-title {
    color: #ffffff;
    font-size: 36px;
    line-height: 1.2;
    font-weight: 700;
    letter-spacing: -0.4px;
    margin: 0 !important;
    display: flex;
    align-items: center;
    gap: 12px;
}

.page-title i {
    font-size: 34px;
    color: #60a5fa;
}

/* =========================================================
   STORAGE CARD
   ========================================================= */
.storage-card {
    width: 380px !important;
    max-width: 100%;
    border-radius: 16px !important;
    background: #ffffff;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.14) !important;
}

.storage-card .card-body {
    padding: 18px 20px !important;
}

.storage-card strong {
    font-size: 16px;
    color: #172b4d;
}

.storage-card small {
    font-size: 13px;
}

.storage-card .progress {
    background: #e8edf5;
}

/* =========================================================
   ALERTS
   ========================================================= */
.alert {
    border-radius: 12px;
    font-size: 14px;
}

/* =========================================================
   MAIN CARDS
   ========================================================= */
.card.shadow-sm {
    border-radius: 16px !important;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(15, 23, 42, 0.10) !important;
}

.card-header {
    background: #ffffff !important;
    color: #172b4d;
    border-bottom: 1px solid #e5eaf1 !important;
    padding: 18px 20px !important;
    font-size: 17px;
    font-weight: 700;
}

.card-header i {
    color: #2563eb;
    margin-right: 6px;
}

.card-body {
    padding: 18px !important;
}

/* =========================================================
   UPLOAD CARD
   ========================================================= */
.card-body .alert-info {
    background: #eef7ff;
    border: 1px solid #b9ddff;
    color: #17466f;
    border-radius: 12px;
    padding: 16px 18px;
    margin-bottom: 20px;
}

.card-body .alert-info strong {
    font-size: 16px;
    color: #075985;
}

.card-body .alert-info p {
    font-size: 14px;
    line-height: 1.55;
    color: #41627f;
}

.form-label {
    font-size: 15px;
    color: #172b4d;
    margin-bottom: 7px;
}

.form-control {
    min-height: 48px;
    border-color: #d7dee8;
    border-radius: 9px;
    font-size: 14px;
}

.form-control:focus {
    border-color: #60a5fa;
    box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.14);
}

.form-text,
.card-body small.text-muted {
    font-size: 13px;
}

/* =========================================================
   AI WORKFLOW CARDS
   ========================================================= */
.row.g-3.mb-3 > [class*="col-"] > .border {
    border: 1px solid #dfe6ef !important;
    background: #fbfcfe;
    border-radius: 12px !important;
    padding: 18px !important;
    min-height: 112px;
    transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
}

.row.g-3.mb-3 > [class*="col-"] > .border:hover {
    transform: translateY(-2px);
    border-color: #b9cbe2 !important;
    box-shadow: 0 6px 18px rgba(15, 23, 42, 0.07);
}

.row.g-3.mb-3 > [class*="col-"] > .border > i {
    font-size: 24px;
}

.row.g-3.mb-3 > [class*="col-"] > .border strong {
    color: #172b4d;
    font-size: 15px;
}

.row.g-3.mb-3 > [class*="col-"] > .border small {
    display: block;
    margin-top: 5px;
    color: #61738a !important;
    font-size: 13px;
    line-height: 1.45;
}

#uploadButton {
    min-height: 44px;
    padding: 9px 18px;
    border-radius: 9px;
    font-size: 14px;
    font-weight: 600;
    box-shadow: 0 5px 14px rgba(13, 110, 253, 0.18);
}

/* =========================================================
   FILE LIST
   ========================================================= */
.file-list-card {
    margin-top: 22px !important;
}

.file-list-card > .card-header {
    min-height: 60px;
}

.file-list-card > .card-header > span {
    font-size: 17px;
}

.delete-menu-button {
    width: 38px;
    height: 38px;
    border: 1px solid #dfe5ee;
    background: #ffffff;
    color: #475569;
    font-size: 18px;
    padding: 0;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: .2s ease;
}

.delete-menu-button:hover {
    background: #f1f5f9;
    color: #2563eb;
    border-color: #cbd5e1;
}

.file-list-card .badge.bg-primary {
    font-size: 12px;
    padding: 8px 12px;
    border-radius: 999px;
}

/* =========================================================
   DELETE MODE
   ========================================================= */
.delete-mode-only {
    display: none;
}

.file-list-card.delete-mode .delete-mode-only {
    display: table-cell;
}

.delete-mode-alert {
    display: none;
    background: #fff8e6;
    border: 1px solid #f4d58b;
    color: #72520b;
    padding: 12px 14px;
    border-radius: 10px;
    margin-bottom: 15px;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    font-size: 14px;
}

.file-list-card.delete-mode .delete-mode-alert {
    display: flex;
}

.delete-mode-alert-text {
    display: flex;
    align-items: center;
    gap: 9px;
}

.delete-mode-buttons {
    display: flex;
    gap: 8px;
}

.delete-mode-buttons button {
    min-height: 36px;
    border-radius: 8px;
    font-size: 13px;
}

.delete-mode-checkbox {
    width: 18px;
    height: 18px;
    cursor: pointer;
}

.selected-file-row,
.selected-file-row td {
    background-color: #fff8e6 !important;
}

/* =========================================================
   FILE TABLE - readable medium-sized text
   ========================================================= */
.table-responsive {
    border: 1px solid #e1e7ef;
    border-radius: 11px;
    overflow-x: auto;
}

#filesTable {
    margin-bottom: 0;
    font-size: 14px;
    min-width: 980px;
}

#filesTable thead th {
    background: #f4f7fb;
    color: #26364d;
    border-color: #e1e7ef;
    font-size: 13px;
    font-weight: 700;
    text-transform: none;
    white-space: nowrap;
    padding: 13px 12px;
}

#filesTable tbody td {
    color: #334155;
    border-color: #e7ebf1;
    padding: 13px 12px;
    vertical-align: middle;
}

#filesTable tbody tr:hover td {
    background: #f8fbff;
}

.file-name-wrapper {
    min-width: 220px;
    gap: 2px;
}

.file-name-wrapper > i {
    color: #2563eb;
    font-size: 23px !important;
    flex-shrink: 0;
}

.file-name-wrapper strong {
    color: #172b4d;
    font-size: 14px;
    font-weight: 650;
    line-height: 1.4;
    word-break: break-word;
}

.file-name-wrapper small {
    font-size: 12px;
    color: #64748b !important;
}

#filesTable .badge {
    font-size: 12px;
    font-weight: 600;
    padding: 7px 10px;
    border-radius: 999px;
    white-space: nowrap;
}

#filesTable td .text-muted {
    font-size: 12px;
}

.file-action-icon {
    width: 34px;
    height: 34px;
    border: 0;
    background: transparent;
    padding: 0;
    font-size: 17px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 7px;
    transition: .2s ease;
}

.file-action-icon.download {
    color: #2563eb;
}

.file-action-icon.share,
.file-action-icon.request {
    color: #0f8b9d;
}

.file-action-icon:hover {
    background: #eef5ff;
    opacity: 1;
}

.file-action-disabled {
    color: #a8b1bd !important;
    cursor: not-allowed;
}

/* =========================================================
   AI INFORMATION ROW
   ========================================================= */
.ai-information-cell {
    background: #f8fafc !important;
    padding: 12px !important;
}

.ai-information-box {
    background: #f8fafc;
    border: 1px solid #dfe6ef;
    border-radius: 10px;
    padding: 14px 16px;
}

.ai-information-title {
    font-weight: 700;
    color: #17345f;
    font-size: 14px;
}

.ai-information-box p {
    color: #52657b;
    font-size: 13px;
    line-height: 1.55;
}

/* =========================================================
   PAGINATION
   ========================================================= */
.pagination-wrapper {
    border-top: 1px solid #e1e7ef;
    margin-top: 18px;
    padding-top: 18px;
}

.pagination-info {
    color: #64748b;
    font-size: 13px;
}

.pagination-info strong {
    color: #334155;
}

.custom-pagination {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 5px;
    flex-wrap: wrap;
    margin: 0;
    padding: 0;
    list-style: none;
}

.custom-pagination .page-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 38px;
    height: 36px;
    padding: 6px 11px;
    border: 1px solid #d8e0ea;
    border-radius: 8px;
    background: #fff;
    color: #2563eb;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
}

.custom-pagination .page-link:hover {
    background: #f0f6ff;
    border-color: #93bdf5;
}

.custom-pagination .page-item.active .page-link {
    background: #2563eb;
    border-color: #2563eb;
    color: #fff;
}

.custom-pagination .page-item.disabled .page-link {
    background: #f8fafc;
    color: #a8b1bd;
    cursor: not-allowed;
    pointer-events: none;
}

.pagination-ellipsis {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 34px;
    height: 36px;
    color: #64748b;
}

/* =========================================================
   AI SCANNING OVERLAY - keep existing functionality, refine look
   ========================================================= */
#aiScanningOverlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(8, 18, 35, 0.82);
    z-index: 99999;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(5px);
}

.ai-scanning-box {
    width: 430px;
    max-width: 90%;
    background: #fff;
    border-radius: 18px;
    padding: 32px;
    text-align: center;
    box-shadow: 0 20px 60px rgba(0,0,0,.35);
}

.document-scanner {
    width: 140px;
    height: 180px;
    margin: 0 auto 22px;
    border: 3px solid #0d6efd;
    border-radius: 12px;
    position: relative;
    background: #f8fbff;
    overflow: hidden;
}

.document-scanner::before {
    content: "";
    position: absolute;
    left: 20px;
    right: 20px;
    top: 35px;
    height: 8px;
    background: #0d6efd;
    border-radius: 5px;
    box-shadow: 0 25px 0 #b8d4ff, 0 50px 0 #b8d4ff, 0 75px 0 #b8d4ff;
}

.scanner-line {
    position: absolute;
    left: 0;
    width: 100%;
    height: 4px;
    background: #00a8ff;
    box-shadow: 0 0 15px #00a8ff;
    animation: scanDocument 1.8s infinite ease-in-out;
}

@keyframes scanDocument {
    0% { top: 5px; }
    50% { top: 170px; }
    100% { top: 5px; }
}

.ai-scanning-icon {
    font-size: 40px;
    color: #0d6efd;
    margin-bottom: 8px;
}

.ai-scanning-title {
    font-size: 24px;
    font-weight: 700;
    color: #172b4d;
    margin-bottom: 8px;
}

.ai-scanning-text {
    color: #6c757d;
    margin-bottom: 20px;
    font-size: 14px;
}

.scanning-dots::after {
    content: "";
    animation: dots 1.5s infinite;
}

@keyframes dots {
    0% { content: ""; }
    25% { content: "."; }
    50% { content: ".."; }
    75% { content: "..."; }
    100% { content: ""; }
}

.ai-progress {
    height: 8px;
    border-radius: 20px;
    background: #e9ecef;
    overflow: hidden;
}

.ai-progress-bar {
    width: 0%;
    height: 100%;
    background: #0d6efd;
    border-radius: 20px;
    animation: fakeProgress 6s infinite;
}

@keyframes fakeProgress {
    0% { width: 0%; }
    40% { width: 45%; }
    70% { width: 75%; }
    90% { width: 90%; }
    100% { width: 95%; }
}

/* =========================================================
   NOTIFICATION FILE HIGHLIGHT
   ========================================================= */
.notification-highlight,
.notification-highlight td {
    background: #fff3cd !important;
}

.notification-highlight {
    box-shadow: inset 0 0 0 3px #ffc107;
    transition: all 0.3s ease;
}

/* =========================================================
   RESPONSIVE
   ========================================================= */
@media (max-width: 1100px) {
    .page-header-responsive {
        align-items: flex-start !important;
    }

    .storage-card {
        width: 330px !important;
    }
}

@media (max-width: 768px) {
    .content {
        padding: 12px 18px 25px !important;
    }

    .page-header-responsive {
        flex-direction: column;
        align-items: stretch !important;
        gap: 14px;
        margin-bottom: 18px !important;
    }

    .page-title {
        font-size: 30px;
    }

    .page-title i {
        font-size: 29px;
    }

    .storage-card {
        width: 100% !important;
    }

    .card-header {
        padding: 16px !important;
    }

    .card-body {
        padding: 15px !important;
    }

    .delete-mode-alert {
        flex-direction: column;
        align-items: flex-start;
    }

    .delete-mode-buttons {
        width: 100%;
    }

    .delete-mode-buttons button {
        flex: 1;
    }

    .pagination-wrapper {
        text-align: center;
    }

    .pagination-wrapper > .d-flex {
        justify-content: center !important;
    }

    .custom-pagination {
        justify-content: center;
    }
}

@media (max-width: 576px) {
    .page-title {
        font-size: 27px;
    }

    .page-title i {
        font-size: 27px;
    }

    .card-header {
        font-size: 15px;
    }

    #filesTable {
        font-size: 13px;
    }

   /* =========================================================
   FILE CHOOSER
   ========================================================= */

input[type="file"] {
    width: 100%;
    height: 45px !important;
    padding: 0 !important;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    background: #ffffff;
    color: #334155;
    font-size: 15px;
    cursor: pointer;
    overflow: hidden;
}

/* Choose File button */
input[type="file"]::file-selector-button {
    height: 45px !important;
    margin: 0 14px 0 0 !important;
    padding: 0 16px !important;
    border: none !important;
    border-right: 1px solid #cbd5e1 !important;
    background: #f8fafc !important;
    color: #1e293b !important;
    font-size: 15px !important;
    cursor: pointer;
}

/* Hover */
input[type="file"]::file-selector-button:hover {
    background: #e2e8f0 !important;
}

}


/* =========================================================
   ENCRYPTION DETAILS BUTTON
   ========================================================= */
.encrypted-details-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    border: 0;
    border-radius: 999px;
    padding: 6px 13px;
    background: #198754;
    color: #ffffff;
    font-size: 13px;
    font-weight: 700;
    line-height: 1;
    cursor: pointer;
    transition: transform .15s ease, box-shadow .15s ease, background .15s ease;
}

.encrypted-details-btn:hover {
    background: #157347;
    color: #ffffff;
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(25, 135, 84, .20);
}

.encryption-detail-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 14px 16px;
}

.encryption-detail-label {
    color: #64748b;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .04em;
    margin-bottom: 4px;
}

.encryption-key-id {
    font-family: Consolas, "Courier New", monospace;
    font-size: 16px;
    font-weight: 700;
    color: #0f172a;
    word-break: break-all;
}

.encryption-security-note {
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    color: #166534;
    border-radius: 10px;
    padding: 12px 14px;
    font-size: 13px;
}



.encryption-details-action {
    border-radius: 8px !important;
    padding: 7px 12px !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    box-shadow: 0 2px 6px rgba(25,135,84,.18);
}

.encryption-details-action:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(25,135,84,.28);
}



/* =========================================================
   CONSISTENT PAGE DESCRIPTION
   ========================================================= */
.page-heading-copy {
    display: flex;
    flex-direction: column;
}

.page-description {
    margin: 6px 0 0 46px;
    color: #8fa6c8;
    font-size: 14px;
    font-weight: 400;
    line-height: 1.45;
}


/* =========================================================
   CYBERSHIELD DARK THEME OVERRIDE
   Theme only - no workflow/functionality changes
   ========================================================= */
:root {
    --cs-bg: #1d3764;
    --cs-panel: #101b2f;
    --cs-panel-2: #14223a;
    --cs-input: #0a1528;
    --cs-border: #2a4165;
    --cs-border-soft: #304b72;
    --cs-text: #f8fafc;
    --cs-muted: #9db2d1;
    --cs-blue: #2563eb;
    --cs-blue-light: #60a5fa;
}

.card.shadow-sm,
.storage-card,
.file-list-card {
    background: var(--cs-panel) !important;
    border: 1px solid var(--cs-border) !important;
    color: var(--cs-text) !important;
    box-shadow: 0 10px 28px rgba(0, 0, 0, .22) !important;
}

.card-header {
    background: #0e192c !important;
    color: var(--cs-text) !important;
    border-bottom: 1px solid var(--cs-border) !important;
}

.card-header i { color: var(--cs-blue-light) !important; }
.card-body { background: var(--cs-panel) !important; color: var(--cs-text) !important; }
.storage-card strong { color: var(--cs-text) !important; }
.storage-card small,
.storage-card .text-muted { color: var(--cs-muted) !important; }
.storage-card .progress { background: #243653 !important; }

.card-body .alert-info {
    background: rgba(37, 99, 235, .12) !important;
    border: 1px solid #31598f !important;
    color: #d8e8ff !important;
}
.card-body .alert-info strong { color: #8fc0ff !important; }
.card-body .alert-info p { color: #aec5e6 !important; }

.form-label { color: var(--cs-text) !important; }
.form-control,
input[type="file"] {
    background: var(--cs-input) !important;
    border-color: var(--cs-border-soft) !important;
    color: var(--cs-text) !important;
}
.form-control:focus,
input[type="file"]:focus {
    background: var(--cs-input) !important;
    color: #ffffff !important;
    border-color: var(--cs-blue-light) !important;
    box-shadow: 0 0 0 3px rgba(96, 165, 250, .14) !important;
}
input[type="file"]::file-selector-button {
    background: #172844 !important;
    color: #f8fafc !important;
    border-right: 1px solid var(--cs-border-soft) !important;
}
input[type="file"]::file-selector-button:hover { background: #203657 !important; }
.form-text,
.card-body small.text-muted,
.text-muted { color: var(--cs-muted) !important; }

.row.g-3.mb-3 > [class*="col-"] > .border {
    background: var(--cs-panel-2) !important;
    border-color: var(--cs-border) !important;
}
.row.g-3.mb-3 > [class*="col-"] > .border:hover {
    background: #182a47 !important;
    border-color: #3e5f8d !important;
    box-shadow: 0 7px 20px rgba(0, 0, 0, .18) !important;
}
.row.g-3.mb-3 > [class*="col-"] > .border strong { color: var(--cs-text) !important; }
.row.g-3.mb-3 > [class*="col-"] > .border small { color: var(--cs-muted) !important; }

.delete-menu-button {
    background: #14233b !important;
    color: #b7cdf0 !important;
    border-color: var(--cs-border) !important;
}
.delete-menu-button:hover {
    background: #1b3150 !important;
    color: #ffffff !important;
    border-color: #426493 !important;
}
.dropdown-menu { background: #101b2f !important; border: 1px solid var(--cs-border) !important; }
.dropdown-item { color: #e7efff !important; }
.dropdown-item:hover,
.dropdown-item:focus { background: #1b3150 !important; color: #ffffff !important; }

.table-responsive { border-color: var(--cs-border) !important; background: var(--cs-panel) !important; }
#filesTable {
    --bs-table-bg: #101b2f;
    --bs-table-color: #e7efff;
    --bs-table-border-color: #2a4165;
    --bs-table-hover-bg: #162947;
    --bs-table-hover-color: #ffffff;
    background: var(--cs-panel) !important;
    color: var(--cs-text) !important;
}
#filesTable thead th {
    background: #16243b !important;
    color: #dce9ff !important;
    border-color: var(--cs-border) !important;
}
#filesTable tbody td {
    background: #101b2f !important;
    color: #dfe9f8 !important;
    border-color: #243b5d !important;
}
#filesTable tbody tr:hover td { background: #162947 !important; }
.file-name-wrapper strong { color: #f8fafc !important; }
.file-name-wrapper small,
#filesTable td .text-muted { color: var(--cs-muted) !important; }
.file-name-wrapper > i { color: #60a5fa !important; }
.file-action-icon:hover { background: #1b3150 !important; }

.ai-information-cell { background: #0d182a !important; }
.ai-information-box { background: #14223a !important; border-color: var(--cs-border) !important; }
.ai-information-title { color: #8fbdff !important; }
.ai-information-box p { color: #afc3df !important; }

.delete-mode-alert { background: #332b17 !important; border-color: #6d5920 !important; color: #ffe6a3 !important; }
.selected-file-row,
.selected-file-row td { background: #253454 !important; }
.notification-highlight,
.notification-highlight td { background: #302a17 !important; }
.notification-highlight { box-shadow: inset 0 0 0 2px #d8a825 !important; }

.pagination-wrapper { border-top-color: var(--cs-border) !important; }
.pagination-info { color: var(--cs-muted) !important; }
.pagination-info strong { color: var(--cs-text) !important; }
.custom-pagination .page-link {
    background: #14233b !important;
    border-color: var(--cs-border) !important;
    color: #8fbaff !important;
}
.custom-pagination .page-link:hover {
    background: #1b3150 !important;
    border-color: #456a9e !important;
    color: #ffffff !important;
}
.custom-pagination .page-item.active .page-link {
    background: var(--cs-blue) !important;
    border-color: var(--cs-blue) !important;
    color: #ffffff !important;
}
.custom-pagination .page-item.disabled .page-link {
    background: #0d1728 !important;
    color: #617491 !important;
    border-color: #253b5d !important;
}
.pagination-ellipsis { color: var(--cs-muted) !important; }

.ai-scanning-box {
    background: #101b2f !important;
    border: 1px solid var(--cs-border) !important;
    color: var(--cs-text) !important;
}
.document-scanner { background: #0a1528 !important; }
.ai-scanning-title { color: #ffffff !important; }
.ai-scanning-text { color: var(--cs-muted) !important; }
.ai-progress { background: #243653 !important; }

#encryptionDetailsModal .modal-content {
    background: #101b2f !important;
    color: var(--cs-text) !important;
    border: 1px solid var(--cs-border) !important;
}
#encryptionDetailsModal .modal-header,
#encryptionDetailsModal .modal-footer {
    background: #0e192c !important;
    border-color: var(--cs-border) !important;
}
#encryptionDetailsModal .modal-body { background: #101b2f !important; }
#encryptionDetailsModal .modal-title { color: #ffffff !important; }
#encryptionDetailsModal .btn-close { filter: invert(1) grayscale(100%); }
.encryption-detail-box {
    background: #14223a !important;
    border-color: var(--cs-border) !important;
    color: var(--cs-text) !important;
}
.encryption-detail-label { color: var(--cs-muted) !important; }
.encryption-key-id { color: #9fc3ff !important; }
.encryption-security-note {
    background: rgba(25, 135, 84, .12) !important;
    border-color: rgba(52, 211, 153, .30) !important;
    color: #a7f3d0 !important;
}
#filesTable h5 { color: #ffffff !important; }

</style>


<!-- =========================================================
     AI SCANNING OVERLAY
========================================================= -->

<div id="aiScanningOverlay">

    <div class="ai-scanning-box">

        <div class="document-scanner">
            <div class="scanner-line"></div>
        </div>

        <div class="ai-scanning-icon">
            <i class="bi bi-robot"></i>
        </div>

        <div class="ai-scanning-title">
            AI Security Assistant
        </div>

        <div class="ai-scanning-text">
            Scanning and analyzing your document
            <span class="scanning-dots"></span>
        </div>

        <div class="ai-progress">
            <div class="ai-progress-bar"></div>
        </div>

        <small class="text-muted d-block mt-3">
            Please do not close or refresh this page.
        </small>

    </div>

</div>


<!-- =========================================================
     MAIN CONTAINER
========================================================= -->

<div class="container py-4">


    <!-- =====================================================
         PAGE HEADER
    ====================================================== -->

    <div class="d-flex justify-content-between align-items-center mb-4 page-header-responsive">

        <div class="page-heading-copy">

            <h1 class="page-title mb-0">
                <i class="bi bi-shield-lock"></i>
                Secure My Files
            </h1>

            <p class="page-description">
                Upload, secure and manage your files with AI-powered classification and risk analysis.
            </p>

        </div>

    </div>


    <!-- =====================================================
         SUCCESS
    ====================================================== -->

    @if(session('success'))

        <div class="alert alert-success shadow-sm">

            <i class="bi bi-check-circle-fill me-2"></i>

            {{ session('success') }}

        </div>

    @endif


    <!-- =====================================================
         ERROR
    ====================================================== -->

    @if(session('error'))

        <div class="alert alert-danger shadow-sm">

            <i class="bi bi-exclamation-triangle-fill me-2"></i>

            {{ session('error') }}

        </div>

    @endif


    <!-- =====================================================
         VALIDATION ERRORS
    ====================================================== -->

    @if($errors->any())

        <div class="alert alert-danger shadow-sm">

            <strong>
                <i class="bi bi-exclamation-triangle-fill"></i>
                Please correct the following:
            </strong>

            <ul class="mb-0 mt-2">

                @foreach($errors->all() as $error)

                    <li>
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif


    <!-- =====================================================
         UPLOAD CARD
    ====================================================== -->

    <div class="card shadow-sm border-0 mb-4">

        <div class="card-header">

            <i class="bi bi-cloud-arrow-up"></i>

            Upload Secure File

        </div>


        <div class="card-body">


            <!-- AI INFORMATION -->

            <div class="alert alert-info">

                <div class="d-flex">

                    <i class="bi bi-robot fs-4 me-3"></i>

                    <div>

                        <strong>
                            AI Security Assistant
                        </strong>

                        <p class="mb-0 mt-1">

                            Your uploaded document will be automatically
                            analyzed by the AI Security Assistant.
                            The AI will determine the document
                            classification and risk level.

                        </p>

                    </div>

                </div>

            </div>


            <!-- =================================================
                 IMPORTANT UPLOAD FORM
            ================================================== -->

            <form
                id="uploadForm"
                action="{{ route('employee.files.upload') }}"
                method="POST"
                enctype="multipart/form-data"
            >

                @csrf


                <!-- FILE -->

                <div class="mb-3">

                    <label class="form-label fw-bold">

                        <i class="bi bi-file-earmark"></i>

                        Select File

                    </label>


                    <input
                        type="file"
                        class="form-control"
                        name="file"
                        id="fileInput"
                        accept=".pdf,.doc,.docx,.txt,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png"
                        required
                    >


                    <small class="text-muted">

                        Maximum file size: 5 MB.

                    </small>

                </div>


                <!-- AI WORKFLOW -->

                <div class="row g-3 mb-3">


                    <div class="col-md-4">

                        <div class="border rounded p-3 h-100">

                            <i class="bi bi-search text-primary"></i>

                            <strong class="d-block mt-2">
                                AI Analysis
                            </strong>

                            <small class="text-muted">
                                Document content is analyzed automatically.
                            </small>

                        </div>

                    </div>


                    <div class="col-md-4">

                        <div class="border rounded p-3 h-100">

                            <i class="bi bi-tags text-warning"></i>

                            <strong class="d-block mt-2">
                                AI Classification
                            </strong>

                            <small class="text-muted">
                                Public, Internal or Confidential.
                            </small>

                        </div>

                    </div>


                    <div class="col-md-4">

                        <div class="border rounded p-3 h-100">

                            <i class="bi bi-shield-check text-success"></i>

                            <strong class="d-block mt-2">
                                Risk Assessment
                            </strong>

                            <small class="text-muted">
                                AI calculates the security risk score.
                            </small>

                        </div>

                    </div>


                </div>


                <!-- SUBMIT -->

                <button
                    type="submit"
                    class="btn btn-primary"
                    id="uploadButton"
                >

                    <i class="bi bi-cloud-arrow-up"></i>

                    Upload & Analyze File

                </button>

            </form>

        </div>

    </div>


    <!-- =====================================================
         FILE LIST
    ====================================================== -->

    <div
        class="card shadow-sm border-0 file-list-card"
        id="fileListCard"
    >


        <!-- HEADER -->

        <div class="card-header d-flex justify-content-between align-items-center">

            <span>

                <i class="bi bi-folder2-open"></i>

                My Uploaded Files

            </span>


            <div class="d-flex align-items-center gap-2">


                <!-- MENU -->

                <div class="dropdown">

                    <button
                        type="button"
                        class="delete-menu-button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                        title="More options"
                    >

                        <i class="bi bi-three-dots-vertical"></i>

                    </button>


                    <ul class="dropdown-menu dropdown-menu-end">

                        <li>

                            <button
                                type="button"
                                class="dropdown-item"
                                id="enableDeleteMode"
                            >

                                <i class="bi bi-trash me-2"></i>

                                Delete File(s)

                            </button>

                        </li>

                    </ul>

                </div>


                <!-- COUNT -->

                <span class="badge bg-primary">

                    {{ $files->total() }}

                    {{ $files->total() == 1 ? 'File' : 'Files' }}

                </span>

            </div>

        </div>


        <!-- BODY -->

        <div class="card-body">


            <!-- DELETE ALERT -->

            <div class="delete-mode-alert">

                <div class="delete-mode-alert-text">

                    <i class="bi bi-info-circle"></i>

                    <span>
                        Select one or more files to move them to
                        File History (Recycle Bin).
                    </span>

                </div>


                <div class="delete-mode-buttons">

                    <button
                        type="button"
                        class="btn btn-secondary btn-sm"
                        id="cancelDeleteMode"
                    >
                        Cancel
                    </button>


                    <button
                        type="button"
                        class="btn btn-danger btn-sm"
                        id="deleteSelectedFiles"
                    >

                        <i class="bi bi-trash"></i>

                        Delete Selected

                    </button>

                </div>

            </div>


            <!-- TABLE -->

            <div class="table-responsive">

                <table
                    class="table table-bordered table-hover align-middle"
                    id="filesTable"
                >

                    <thead>

                        <tr>

                            <th
                                class="delete-mode-only"
                                style="width:50px;"
                            >

                                <input
                                    type="checkbox"
                                    class="delete-mode-checkbox"
                                    id="selectAllFiles"
                                >

                            </th>


                            <th>
                                File Name
                            </th>


                            <th>
                                Classification
                            </th>


                            <th>
                                Approval Status
                            </th>


                            <th>
                                Risk
                            </th>


                            <th>
                                Protection
                            </th>


                            <th>
                                Action
                            </th>

                        </tr>

                    </thead>


                    <tbody>


                    @forelse($files as $file)


                        <!-- FILE ROW -->

                       <tr
                            data-file-id="{{ $file->id }}"
                            id="file-row-{{ $file->id }}"
                            class="{{ request('file_id') == $file->id ? 'notification-highlight' : '' }}"
                        >


                            <!-- CHECKBOX -->

                            <td class="delete-mode-only text-center">

                                <input
                                    type="checkbox"
                                    class="delete-mode-checkbox file-checkbox"
                                    value="{{ $file->id }}"
                                >

                            </td>


                            <!-- FILE NAME -->

                            <td>

                                <div class="d-flex align-items-center file-name-wrapper">

                                    <i class="bi bi-file-earmark-text fs-4 me-2"></i>

                                    <div>

                                        <strong>
                                            {{ $file->file_name }}
                                        </strong>


                                        @if($file->file_type)

                                            <br>

                                            <small class="text-muted">
                                                {{ strtoupper($file->file_type) }}
                                            </small>

                                        @endif

                                    </div>

                                </div>

                            </td>


                            <!-- CLASSIFICATION -->

                            <td>

                                @if(strtolower($file->classification) === 'confidential')

                                    <span class="badge bg-danger">

                                        <i class="bi bi-shield-exclamation"></i>

                                        Confidential

                                    </span>

                                @elseif(strtolower($file->classification) === 'internal')

                                    <span class="badge bg-warning text-dark">

                                        <i class="bi bi-shield-lock"></i>

                                        Internal

                                    </span>

                                @elseif(strtolower($file->classification) === 'public')

                                    <span class="badge bg-success">

                                        <i class="bi bi-globe"></i>

                                        Public

                                    </span>

                                @else

                                    <span class="badge bg-secondary">
                                        Analyzing
                                    </span>

                                @endif

                            </td>


                            <!-- APPROVAL -->

                            <td>

                                @if($file->approval_status === 'Approved')

                                    <span class="badge bg-success">

                                        <i class="bi bi-check-circle"></i>

                                        Approved

                                    </span>

                                @elseif($file->approval_status === 'Rejected')

                                    <span class="badge bg-danger">

                                        <i class="bi bi-x-circle"></i>

                                        Rejected

                                    </span>

                                @elseif($file->approval_status === 'Pending')

                                    <span class="badge bg-warning text-dark">

                                        <i class="bi bi-hourglass-split"></i>

                                        Admin Review

                                    </span>

                                @else

                                    <span class="badge bg-secondary">

                                        Processing

                                    </span>

                                @endif

                            </td>


                            <!-- RISK -->

                            <td>

                                @if($file->sensitivity_level === 'High')

                                    <span class="badge bg-danger">
                                        High
                                    </span>

                                @elseif($file->sensitivity_level === 'Medium')

                                    <span class="badge bg-warning text-dark">
                                        Medium
                                    </span>

                                @elseif($file->sensitivity_level === 'Low')

                                    <span class="badge bg-success">
                                        Low
                                    </span>

                                @else

                                    <span class="badge bg-secondary">
                                        N/A
                                    </span>

                                @endif


                                @if($file->sensitivity_score !== null)

                                    <br>

                                    <small class="text-muted">

                                        Score:
                                        {{ number_format($file->sensitivity_score, 2) }}%

                                    </small>

                                @endif

                            </td>


                            <!-- PROTECTION -->

                            <td>

                                @if($file->is_encrypted)

                                    @php
                                        /*
                                         * Safe public identifier for this file key.
                                         * This is NOT the real AES/file encryption key.
                                         * Each file gets a different identifier because
                                         * it is derived from that file's own protected key.
                                         */
                                        $fileKeyId = 'CS-' . strtoupper(
                                            substr(
                                                hash(
                                                    'sha256',
                                                    (string) $file->id . '|' .
                                                    (string) $file->encryption_key
                                                ),
                                                0,
                                                12
                                            )
                                        );
                                    @endphp

                                    <button
                                        type="button"
                                        class="btn btn-success btn-sm encryption-details-action"
                                        title="View encryption details"
                                        data-bs-toggle="modal"
                                        data-bs-target="#encryptionDetailsModal"
                                        data-file-name="{{ $file->file_name }}"
                                        data-file-key-id="{{ $fileKeyId }}"
                                        data-classification="{{ ucfirst(strtolower($file->classification)) }}"
                                    >

                                        <i class="bi bi-shield-lock-fill me-1"></i>
                                        Encryption Details

                                    </button>

                                @else

                                    <span class="badge bg-secondary">

                                        <i class="bi bi-unlock"></i>

                                        Normal Storage

                                    </span>

                                @endif

                            </td>


                            <!-- ACTION -->

                            <td>

                                <div class="d-flex align-items-center gap-1">


                                    <!-- DOWNLOAD -->

                                    @if(
                                        strtolower($file->classification) !== 'confidential'
                                        ||
                                        $file->approval_status === 'Approved'
                                    )

                                        <a
                                            href="{{ route('employee.files.download', $file->id) }}"
                                            class="file-action-icon download"
                                            title="Download"
                                        >

                                            <i class="bi bi-download"></i>

                                        </a>

                                    @else

                                        <span
                                            class="file-action-icon file-action-disabled"
                                            title="Waiting for Administrator approval"
                                        >

                                            <i class="bi bi-download"></i>

                                        </span>

                                    @endif


                                    <!-- SHARE -->

                                    <a
                                        href="{{ route('employee.files.share', $file->id) }}"
                                        class="file-action-icon share"
                                        title="Share"
                                    >

                                        <i class="bi bi-share"></i>

                                    </a>


                                    <!-- REQUEST -->

                                    @if(strtolower($file->classification) !== 'public')

                                        <a
                                            href="{{ route('employee.file.requests', $file->id) }}"
                                            class="file-action-icon request"
                                            title="Access Requests"
                                        >

                                            <i class="bi bi-people"></i>

                                        </a>

                                    @endif

                                </div>

                            </td>

                        </tr>


                        <!-- AI INFORMATION -->

                        @if(
                            $file->ai_description ||
                            $file->ai_recommendation
                        )

                            <tr>

                                <td
                                    colspan="7"
                                    class="ai-information-cell"
                                >

                                    <div class="ai-information-box">

                                        <div class="row g-3">


                                            @if($file->ai_description)

                                                <div class="col-md-6">

                                                    <div class="ai-information-title">

                                                        <i class="bi bi-robot"></i>

                                                        AI Analysis

                                                    </div>

                                                    <p class="mb-0 mt-1">

                                                        {{ $file->ai_description }}

                                                    </p>

                                                </div>

                                            @endif


                                            @if($file->ai_recommendation)

                                                <div class="col-md-6">

                                                    <div class="ai-information-title">

                                                        <i class="bi bi-lightbulb"></i>

                                                        AI Recommendation

                                                    </div>

                                                    <p class="mb-0 mt-1">

                                                        {{ $file->ai_recommendation }}

                                                    </p>

                                                </div>

                                            @endif

                                        </div>

                                    </div>

                                </td>

                            </tr>

                        @endif


                    @empty

                        <tr>

                            <td
                                colspan="7"
                                class="text-center py-5"
                            >

                                <i class="bi bi-folder-x fs-1 text-muted"></i>

                                <h5 class="mt-3">
                                    No files uploaded yet.
                                </h5>

                                <p class="text-muted mb-0">

                                    Upload a document to let the AI Security
                                    Assistant analyze it.

                                </p>

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>


            <!-- PAGINATION -->

            @if($files->hasPages())

                <div class="pagination-wrapper">

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                        <div class="pagination-info">

                            Showing

                            <strong>
                                {{ $files->firstItem() }}
                            </strong>

                            to

                            <strong>
                                {{ $files->lastItem() }}
                            </strong>

                            of

                            <strong>
                                {{ $files->total() }}
                            </strong>

                            files

                        </div>


                        <nav aria-label="File pagination">

                            <ul class="custom-pagination">


                                <!-- PREVIOUS -->

                                @if($files->onFirstPage())

                                    <li class="page-item disabled">

                                        <span class="page-link">

                                            <i class="bi bi-chevron-left"></i>

                                            <span class="d-none d-sm-inline ms-1">
                                                Previous
                                            </span>

                                        </span>

                                    </li>

                                @else

                                    <li class="page-item">

                                        <a
                                            class="page-link"
                                            href="{{ $files->previousPageUrl() }}"
                                        >

                                            <i class="bi bi-chevron-left"></i>

                                            <span class="d-none d-sm-inline ms-1">
                                                Previous
                                            </span>

                                        </a>

                                    </li>

                                @endif


                                <!-- PAGE NUMBERS -->

                                @php

                                    $currentPage = $files->currentPage();

                                    $lastPage = $files->lastPage();

                                    $startPage = max(
                                        1,
                                        $currentPage - 2
                                    );

                                    $endPage = min(
                                        $lastPage,
                                        $currentPage + 2
                                    );

                                @endphp


                                @if($startPage > 1)

                                    <li class="page-item">

                                        <a
                                            class="page-link"
                                            href="{{ $files->url(1) }}"
                                        >
                                            1
                                        </a>

                                    </li>


                                    @if($startPage > 2)

                                        <li>

                                            <span class="pagination-ellipsis">
                                                ...
                                            </span>

                                        </li>

                                    @endif

                                @endif


                                @for(
                                    $page = $startPage;
                                    $page <= $endPage;
                                    $page++
                                )

                                    @if($page == $currentPage)

                                        <li
                                            class="page-item active"
                                            aria-current="page"
                                        >

                                            <span class="page-link">
                                                {{ $page }}
                                            </span>

                                        </li>

                                    @else

                                        <li class="page-item">

                                            <a
                                                class="page-link"
                                                href="{{ $files->url($page) }}"
                                            >
                                                {{ $page }}
                                            </a>

                                        </li>

                                    @endif

                                @endfor


                                @if($endPage < $lastPage)

                                    @if($endPage < $lastPage - 1)

                                        <li>

                                            <span class="pagination-ellipsis">
                                                ...
                                            </span>

                                        </li>

                                    @endif


                                    <li class="page-item">

                                        <a
                                            class="page-link"
                                            href="{{ $files->url($lastPage) }}"
                                        >

                                            {{ $lastPage }}

                                        </a>

                                    </li>

                                @endif


                                <!-- NEXT -->

                                @if($files->hasMorePages())

                                    <li class="page-item">

                                        <a
                                            class="page-link"
                                            href="{{ $files->nextPageUrl() }}"
                                        >

                                            <span class="d-none d-sm-inline me-1">
                                                Next
                                            </span>

                                            <i class="bi bi-chevron-right"></i>

                                        </a>

                                    </li>

                                @else

                                    <li class="page-item disabled">

                                        <span class="page-link">

                                            <span class="d-none d-sm-inline me-1">
                                                Next
                                            </span>

                                            <i class="bi bi-chevron-right"></i>

                                        </span>

                                    </li>

                                @endif

                            </ul>

                        </nav>

                    </div>

                </div>

            @elseif($files->total() > 0)

                <div class="pagination-wrapper">

                    <div class="pagination-info">

                        Showing

                        <strong>
                            {{ $files->firstItem() }}
                        </strong>

                        to

                        <strong>
                            {{ $files->lastItem() }}
                        </strong>

                        of

                        <strong>
                            {{ $files->total() }}
                        </strong>

                        files

                    </div>

                </div>

            @endif

        </div>

    </div>

</div>

<!-- =========================================================
     JAVASCRIPT
========================================================= -->


<!-- =========================================================
     ENCRYPTION DETAILS MODAL
========================================================= -->
<div
    class="modal fade"
    id="encryptionDetailsModal"
    tabindex="-1"
    aria-labelledby="encryptionDetailsModalLabel"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">

            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="encryptionDetailsModalLabel">
                    <i class="bi bi-shield-lock-fill text-success me-2"></i>
                    Encryption Details
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close"
                ></button>
            </div>

            <div class="modal-body">

                <div class="encryption-detail-box mb-3">
                    <div class="encryption-detail-label">
                        File
                    </div>
                    <div class="fw-semibold" id="encryptionDetailsFileName">
                        -
                    </div>
                </div>

                <div class="row g-3 mb-3">

                    <div class="col-md-6">
                        <div class="encryption-detail-box h-100">
                            <div class="encryption-detail-label">
                                Protection
                            </div>
                            <div class="fw-bold text-success">
                                <i class="bi bi-lock-fill me-1"></i>
                                Encrypted
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="encryption-detail-box h-100">
                            <div class="encryption-detail-label">
                                Classification
                            </div>
                            <div class="fw-semibold" id="encryptionDetailsClassification">
                                -
                            </div>
                        </div>
                    </div>

                </div>

                <div class="encryption-detail-box mb-3">
                    <div class="encryption-detail-label">
                        File Key ID
                    </div>

                    <div class="encryption-key-id" id="encryptionDetailsKeyId">
                        -
                    </div>

                    <small class="text-muted">
                        This is a safe identifier for the file's encryption key,
                        not the real decryption key.
                    </small>
                </div>

                <div class="encryption-security-note">
                    <div class="fw-bold mb-1">
                        <i class="bi bi-shield-check me-1"></i>
                        Secure key handling
                    </div>

                    The real file encryption key remains protected inside CyberShield
                    and is never displayed. When another employee is approved to access
                    this file, CyberShield issues that employee a separate one-time
                    access key. That access key is tied to the approved employee,
                    permission and access period.
                </div>

            </div>

            <div class="modal-footer">
                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal"
                >
                    Close
                </button>
            </div>

        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | UPLOAD
    |--------------------------------------------------------------------------
    */

    const uploadForm =
        document.getElementById('uploadForm');

    const scanningOverlay =
        document.getElementById('aiScanningOverlay');

    const fileInput =
        document.getElementById('fileInput');

    const uploadButton =
        document.getElementById('uploadButton');


    if (uploadForm) {

        uploadForm.addEventListener(
            'submit',
            function (event) {

                if (
                    !fileInput ||
                    !fileInput.files ||
                    fileInput.files.length === 0
                ) {

                    event.preventDefault();

                    alert('Please select a file.');

                    return;
                }


                const selectedFile =
                    fileInput.files[0];


                const maxSize =
                    5 * 1024 * 1024;


                if (selectedFile.size > maxSize) {

                    event.preventDefault();

                    alert(
                        'The selected file is larger than 5 MB.'
                    );

                    return;
                }


                /*
                |--------------------------------------------------------------------------
                | SHOW SCANNING SCREEN
                |--------------------------------------------------------------------------
                */

                if (scanningOverlay) {

                    scanningOverlay.style.display =
                        'flex';

                }


                /*
                |--------------------------------------------------------------------------
                | DISABLE UPLOAD BUTTON
                |--------------------------------------------------------------------------
                */

                if (uploadButton) {

                    uploadButton.disabled =
                        true;

                    uploadButton.innerHTML =
                        '<i class="bi bi-hourglass-split"></i> Processing...';

                }


                /*
                |--------------------------------------------------------------------------
                | IMPORTANT
                |--------------------------------------------------------------------------
                | Do not preventDefault().
                |
                | Laravel upload request must continue normally.
                |--------------------------------------------------------------------------
                */

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | DELETE MODE
    |--------------------------------------------------------------------------
    */

    const fileListCard =
        document.getElementById('fileListCard');

    const enableDeleteMode =
        document.getElementById('enableDeleteMode');

    const cancelDeleteMode =
        document.getElementById('cancelDeleteMode');

    const deleteSelectedFiles =
        document.getElementById('deleteSelectedFiles');

    const selectAllFiles =
        document.getElementById('selectAllFiles');

    const fileCheckboxes =
        document.querySelectorAll('.file-checkbox');


    /*
    |--------------------------------------------------------------------------
    | STORAGE KEYS
    |--------------------------------------------------------------------------
    | Use the logged-in employee ID so different employees do not
    | share the same browser selection.
    |--------------------------------------------------------------------------
    */

    const selectedFilesStorageKey =
        'cybershield_selected_files_{{ auth()->id() }}';

    const deleteModeStorageKey =
        'cybershield_delete_mode_{{ auth()->id() }}';


    /*
    |--------------------------------------------------------------------------
    | GET SAVED SELECTED FILE IDS
    |--------------------------------------------------------------------------
    */

    function getSelectedFileIds() {

        try {

            const saved =
                localStorage.getItem(
                    selectedFilesStorageKey
                );

            if (!saved) {
                return [];
            }

            const parsed =
                JSON.parse(saved);

            if (!Array.isArray(parsed)) {
                return [];
            }

            return parsed.map(
                id => String(id)
            );

        } catch (error) {

            console.error(
                'Unable to read selected files:',
                error
            );

            return [];
        }

    }


    /*
    |--------------------------------------------------------------------------
    | SAVE SELECTED FILE IDS
    |--------------------------------------------------------------------------
    */

    function saveSelectedFileIds(ids) {

        const uniqueIds =
            [...new Set(
                ids.map(id => String(id))
            )];

        localStorage.setItem(
            selectedFilesStorageKey,
            JSON.stringify(uniqueIds)
        );

    }


    /*
    |--------------------------------------------------------------------------
    | CLEAR SELECTED FILE IDS
    |--------------------------------------------------------------------------
    */

    function clearSelectedFileIds() {

        localStorage.removeItem(
            selectedFilesStorageKey
        );

    }


    /*
    |--------------------------------------------------------------------------
    | GET CURRENT PAGE FILE IDS
    |--------------------------------------------------------------------------
    */

    function getCurrentPageFileIds() {

        return Array.from(
            document.querySelectorAll(
                '.file-checkbox'
            )
        ).map(
            checkbox =>
                String(checkbox.value)
        );

    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE ROW HIGHLIGHT
    |--------------------------------------------------------------------------
    */

    function updateRowHighlight(checkbox) {

        if (!checkbox) {
            return;
        }


        const row =
            checkbox.closest('tr');


        if (!row) {
            return;
        }


        if (checkbox.checked) {

            row.classList.add(
                'selected-file-row'
            );

        } else {

            row.classList.remove(
                'selected-file-row'
            );

        }

    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE SELECT ALL STATE
    |--------------------------------------------------------------------------
    */

    function updateSelectAllState() {

        if (!selectAllFiles) {
            return;
        }


        const currentPageCheckboxes =
            Array.from(
                document.querySelectorAll(
                    '.file-checkbox'
                )
            );


        if (currentPageCheckboxes.length === 0) {

            selectAllFiles.checked =
                false;

            selectAllFiles.indeterminate =
                false;

            return;
        }


        const checkedCount =
            currentPageCheckboxes.filter(
                checkbox =>
                    checkbox.checked
            ).length;


        selectAllFiles.checked =
            checkedCount ===
            currentPageCheckboxes.length;


        selectAllFiles.indeterminate =
            checkedCount > 0 &&
            checkedCount <
                currentPageCheckboxes.length;
    }


    /*
    |--------------------------------------------------------------------------
    | RESTORE SAVED CHECKBOXES ON CURRENT PAGE
    |--------------------------------------------------------------------------
    */

    function restoreSelectedCheckboxes() {

        const selectedIds =
            getSelectedFileIds();


        fileCheckboxes.forEach(
            function (checkbox) {

                const fileId =
                    String(checkbox.value);


                checkbox.checked =
                    selectedIds.includes(
                        fileId
                    );

                updateRowHighlight(
                    checkbox
                );
            }
        );


        updateSelectAllState();

    }


    /*
    |--------------------------------------------------------------------------
    | DELETE MODE STATE
    |--------------------------------------------------------------------------
    */

    function isDeleteModeActive() {

        return (
            localStorage.getItem(
                deleteModeStorageKey
            ) === 'true'
        );

    }


    /*
    |--------------------------------------------------------------------------
    | ENTER DELETE MODE
    |--------------------------------------------------------------------------
    */

    function enterDeleteMode() {

        if (fileListCard) {

            fileListCard.classList.add(
                'delete-mode'
            );

        }


        localStorage.setItem(
            deleteModeStorageKey,
            'true'
        );


        restoreSelectedCheckboxes();

    }


    /*
    |--------------------------------------------------------------------------
    | EXIT DELETE MODE
    |--------------------------------------------------------------------------
    */

    function exitDeleteMode() {

        if (fileListCard) {

            fileListCard.classList.remove(
                'delete-mode'
            );

        }


        localStorage.removeItem(
            deleteModeStorageKey
        );


        clearSelectedFileIds();


        fileCheckboxes.forEach(
            function (checkbox) {

                checkbox.checked =
                    false;

                updateRowHighlight(
                    checkbox
                );

            }
        );


        if (selectAllFiles) {

            selectAllFiles.checked =
                false;

            selectAllFiles.indeterminate =
                false;

        }

    }


    /*
    |--------------------------------------------------------------------------
    | ENTER DELETE MODE BUTTON
    |--------------------------------------------------------------------------
    */

    if (enableDeleteMode) {

        enableDeleteMode.addEventListener(
            'click',
            function () {

                enterDeleteMode();

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | CANCEL DELETE MODE BUTTON
    |--------------------------------------------------------------------------
    */

    if (cancelDeleteMode) {

        cancelDeleteMode.addEventListener(
            'click',
            function () {

                exitDeleteMode();

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | SELECT ALL CURRENT PAGE
    |--------------------------------------------------------------------------
    */

    if (selectAllFiles) {

        selectAllFiles.addEventListener(
            'change',
            function () {

                const shouldSelect =
                    selectAllFiles.checked;


                let selectedIds =
                    getSelectedFileIds();


                const currentPageIds =
                    getCurrentPageFileIds();


                if (shouldSelect) {

                    /*
                    |--------------------------------------------------------------------------
                    | ADD ALL FILES FROM CURRENT PAGE
                    |--------------------------------------------------------------------------
                    */

                    selectedIds =
                        [
                            ...selectedIds,
                            ...currentPageIds
                        ];

                } else {

                    /*
                    |--------------------------------------------------------------------------
                    | REMOVE ONLY CURRENT PAGE FILES
                    |--------------------------------------------------------------------------
                    | Files selected on other pages remain selected.
                    |--------------------------------------------------------------------------
                    */

                    selectedIds =
                        selectedIds.filter(
                            id =>
                                !currentPageIds.includes(
                                    String(id)
                                )
                        );

                }


                saveSelectedFileIds(
                    selectedIds
                );


                restoreSelectedCheckboxes();

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | INDIVIDUAL CHECKBOX
    |--------------------------------------------------------------------------
    */

    fileCheckboxes.forEach(
        function (checkbox) {

            checkbox.addEventListener(
                'change',
                function () {

                    let selectedIds =
                        getSelectedFileIds();


                    const fileId =
                        String(
                            checkbox.value
                        );


                    if (checkbox.checked) {

                        /*
                        |--------------------------------------------------------------------------
                        | ADD FILE ID
                        |--------------------------------------------------------------------------
                        */

                        if (
                            !selectedIds.includes(
                                fileId
                            )
                        ) {

                            selectedIds.push(
                                fileId
                            );

                        }

                    } else {

                        /*
                        |--------------------------------------------------------------------------
                        | REMOVE FILE ID
                        |--------------------------------------------------------------------------
                        */

                        selectedIds =
                            selectedIds.filter(
                                id =>
                                    String(id) !==
                                    fileId
                            );

                    }


                    saveSelectedFileIds(
                        selectedIds
                    );


                    updateRowHighlight(
                        checkbox
                    );


                    updateSelectAllState();

                }
            );

        }
    );


    /*
    |--------------------------------------------------------------------------
    | RESTORE DELETE MODE AFTER PAGINATION
    |--------------------------------------------------------------------------
    */

    if (isDeleteModeActive()) {

        enterDeleteMode();

    }


    /*
    |--------------------------------------------------------------------------
    | DELETE SELECTED FILES
    |--------------------------------------------------------------------------
    */

    if (deleteSelectedFiles) {

        deleteSelectedFiles.addEventListener(
            'click',
            async function () {

                /*
                |--------------------------------------------------------------------------
                | GET ALL SELECTED FILE IDS
                |--------------------------------------------------------------------------
                | This comes from localStorage, so it includes files
                | selected from previous pagination pages.
                |--------------------------------------------------------------------------
                */

                const selectedIds =
                    getSelectedFileIds();


                /*
                |--------------------------------------------------------------------------
                | NO FILE SELECTED
                |--------------------------------------------------------------------------
                */

                if (selectedIds.length === 0) {

                    alert(
                        'Please select at least one file to delete.'
                    );

                    return;

                }


                /*
                |--------------------------------------------------------------------------
                | CONFIRMATION
                |--------------------------------------------------------------------------
                */

                const confirmation =
                    confirm(
                        'Are you sure you want to move the selected file(s) to File History (Recycle Bin)?'
                    );


                if (!confirmation) {

                    return;

                }


                /*
                |--------------------------------------------------------------------------
                | DISABLE DELETE BUTTON
                |--------------------------------------------------------------------------
                */

                deleteSelectedFiles.disabled =
                    true;


                deleteSelectedFiles.innerHTML =
                    '<i class="bi bi-hourglass-split"></i> Deleting...';


                /*
                |--------------------------------------------------------------------------
                | GET LARAVEL CSRF TOKEN
                |--------------------------------------------------------------------------
                | This is generated dynamically by Laravel.
                | Nothing is hard-coded.
                |--------------------------------------------------------------------------
                */

                const csrfToken =
                    @json(csrf_token());


                /*
                |--------------------------------------------------------------------------
                | CSRF TOKEN CHECK
                |--------------------------------------------------------------------------
                */

                if (!csrfToken) {

                    alert(
                        'CSRF token could not be generated. Please refresh the page and try again.'
                    );


                    deleteSelectedFiles.disabled =
                        false;


                    deleteSelectedFiles.innerHTML =
                        '<i class="bi bi-trash"></i> Delete Selected';


                    return;

                }


                /*
                |--------------------------------------------------------------------------
                | DELETE ALL SELECTED FILES
                |--------------------------------------------------------------------------
                */

                try {

                    for (
                        const fileId of selectedIds
                    ) {

                        const response =
                            await fetch(
                                "{{ url('/employee/files/delete') }}/" +
                                encodeURIComponent(
                                    fileId
                                ),
                                {
                                    method: 'POST',

                                    headers: {

                                        'X-CSRF-TOKEN':
                                            csrfToken,

                                        'X-Requested-With':
                                            'XMLHttpRequest',

                                        'Accept':
                                            'application/json',

                                        'Content-Type':
                                            'application/x-www-form-urlencoded; charset=UTF-8'

                                    },

                                    body:
                                        new URLSearchParams({

                                            '_token':
                                                csrfToken,

                                            '_method':
                                                'DELETE'

                                        })

                                }
                            );


                        /*
                        |--------------------------------------------------------------------------
                        | CHECK RESPONSE
                        |--------------------------------------------------------------------------
                        */

                        if (!response.ok) {

                            const responseText =
                                await response.text();


                            console.error(
                                'Delete failed for file:',
                                fileId,
                                response.status,
                                responseText
                            );


                            throw new Error(
                                'Failed to delete file ID ' +
                                fileId +
                                '. HTTP Status: ' +
                                response.status
                            );

                        }

                    }


                    /*
                    |--------------------------------------------------------------------------
                    | CLEAR SAVED SELECTION
                    |--------------------------------------------------------------------------
                    */

                    clearSelectedFileIds();


                    localStorage.removeItem(
                        deleteModeStorageKey
                    );


                    /*
                    |--------------------------------------------------------------------------
                    | RELOAD FILE LIST
                    |--------------------------------------------------------------------------
                    */

                    window.location.reload();

                } catch (error) {

                    console.error(
                        'Delete error:',
                        error
                    );


                    alert(
                        error.message ||
                        'Some files could not be deleted. Please try again.'
                    );


                    deleteSelectedFiles.disabled =
                        false;


                    deleteSelectedFiles.innerHTML =
                        '<i class="bi bi-trash"></i> Delete Selected';

                }

            }
        );

    }

});

document.addEventListener('DOMContentLoaded', function () {

    const fileId = @json(request('file_id'));

    if (!fileId) {
        return;
    }

    const targetFile =
        document.getElementById(
            'file-row-' + fileId
        );

    if (!targetFile) {
        return;
    }

    setTimeout(function () {

        const filePosition =
            targetFile.getBoundingClientRect().top;

        const currentScroll =
            window.pageYOffset ||
            document.documentElement.scrollTop;

        const headerOffset = 200;

        window.scrollTo({
            top:
                filePosition +
                currentScroll -
                headerOffset,
            behavior: 'smooth'
        });

    }, 500);

});



document.addEventListener('DOMContentLoaded', function () {

    const encryptionModal =
        document.getElementById('encryptionDetailsModal');

    if (!encryptionModal) {
        return;
    }

    encryptionModal.addEventListener(
        'show.bs.modal',
        function (event) {

            const button = event.relatedTarget;

            if (!button) {
                return;
            }

            document.getElementById(
                'encryptionDetailsFileName'
            ).textContent =
                button.getAttribute('data-file-name') || '-';

            document.getElementById(
                'encryptionDetailsKeyId'
            ).textContent =
                button.getAttribute('data-file-key-id') || '-';

            document.getElementById(
                'encryptionDetailsClassification'
            ).textContent =
                button.getAttribute('data-classification') || '-';
        }
    );
});

</script>

@endsection