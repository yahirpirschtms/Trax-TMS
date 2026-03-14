@extends('layouts.dashboard')

@section('title', 'Billing Block - TMS TRAX')
@section('page-title', 'Billing Block')

@section('page-styles')
<style>
    /* ── Page header ────────────────────────────────────────────────────────── */
    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.5rem;
    }

    .page-header h1 {
        font-size: 1.35rem;
        font-weight: 700;
        color: var(--text-primary);
    }

    .page-header p {
        font-size: 0.82rem;
        color: var(--text-secondary);
        margin-top: 0.2rem;
    }

    /* ── Upload card ────────────────────────────────────────────────────────── */
    .upload-card {
        background: #fff;
        border-radius: 12px;
        border: 1px solid var(--border-color);
        border-left: 4px solid var(--primary-blue);
        padding: 1.75rem 2rem;
        margin-bottom: 1.5rem;
    }

    .upload-card h2 {
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .upload-card h2 i { color: var(--primary-blue); }

    .upload-zone {
        border: 2px dashed var(--border-color);
        border-radius: 10px;
        padding: 0.85rem 2rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        background: #FAFAFA;
        position: relative;
    }

    .upload-zone:hover, .upload-zone.drag-over {
        border-color: var(--primary-blue);
        background: #EFF6FF;
    }

    .upload-zone input[type="file"] {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
        width: 100%;
        height: 100%;
    }

    .upload-zone i {
        font-size: 1.5rem;
        color: var(--primary-blue);
        margin-bottom: 0.35rem;
        display: block;
    }

    .upload-zone .upload-text {
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 0.3rem;
    }

    .upload-zone .upload-hint {
        font-size: 0.78rem;
        color: var(--text-secondary);
    }

    .upload-zone .file-selected {
        display: none;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        font-size: 0.88rem;
        font-weight: 500;
        color: var(--primary-blue);
    }

    .upload-zone.has-file .file-selected { display: flex; }
    .upload-zone.has-file .upload-idle   { display: none; }

    .upload-body {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .upload-body .upload-zone {
        flex: 1;
    }

    .btn-process {
        margin-top: 0;
        flex-shrink: 0;
        background: var(--primary-blue-dark);
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 0.65rem 1.5rem;
        font-size: 0.88rem;
        font-weight: 600;
        cursor: pointer;
        font-family: 'Inter', sans-serif;
        transition: background 0.2s;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-process:hover    { background: var(--primary-blue); }
    .btn-process:disabled { opacity: 0.65; cursor: not-allowed; }

    .btn-process .spinner {
        display: none;
        width: 14px;
        height: 14px;
        border: 2px solid rgba(255,255,255,0.4);
        border-top-color: #fff;
        border-radius: 50%;
        animation: spin 0.7s linear infinite;
    }

    .btn-process.loading .spinner { display: block; }
    .btn-process.loading .btn-label { opacity: 0.7; }

    @keyframes spin { to { transform: rotate(360deg); } }

    .upload-error {
        display: none;
        margin-top: 0.75rem;
        padding: 0.75rem 1rem;
        background: var(--error-bg);
        border: 1px solid var(--error-border);
        border-radius: 8px;
        color: var(--error-text);
        font-size: 0.82rem;
    }

    .upload-error.visible { display: block; }

    /* ── Results section ────────────────────────────────────────────────────── */
    .results-section { display: none; }
    .results-section.visible { display: block; }

    .results-card {
        background: #fff;
        border-radius: 12px;
        border: 1px solid var(--border-color);
        overflow: hidden;
    }

    .results-header {
        padding: 0.75rem 1rem;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .results-header-left h2 {
        font-size: 0.88rem;
        font-weight: 600;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }

    .results-header-left h2 i { color: var(--success-green); }

    .results-meta {
        font-size: 0.72rem;
        color: var(--text-secondary);
        margin-top: 0.1rem;
    }

    .results-actions { display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap; }

    .btn-select-all {
        background: none;
        border: 1px solid var(--border-color);
        border-radius: 7px;
        padding: 0.45rem 0.9rem;
        font-size: 0.78rem;
        font-weight: 500;
        color: var(--text-secondary);
        cursor: pointer;
        font-family: 'Inter', sans-serif;
        transition: all 0.2s;
    }

    .btn-select-all:hover { border-color: var(--primary-blue); color: var(--primary-blue); }

    .btn-export {
        background: linear-gradient(135deg, var(--primary-red), var(--primary-red-dark));
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 0.55rem 1.25rem;
        font-size: 0.82rem;
        font-weight: 600;
        cursor: pointer;
        font-family: 'Inter', sans-serif;
        transition: opacity 0.2s;
        display: flex;
        align-items: center;
        gap: 0.45rem;
    }

    .btn-export:hover    { opacity: 0.9; }
    .btn-export:disabled { opacity: 0.5; cursor: not-allowed; }

    .btn-export .export-spinner {
        display: none;
        width: 13px;
        height: 13px;
        border: 2px solid rgba(255,255,255,0.4);
        border-top-color: #fff;
        border-radius: 50%;
        animation: spin 0.7s linear infinite;
        flex-shrink: 0;
    }
    .btn-export.exporting .export-spinner { display: block; }
    .btn-export.exporting .export-label   { opacity: 0.75; }

    .selected-count {
        font-size: 0.78rem;
        color: var(--text-secondary);
        white-space: nowrap;
    }

    .selected-count strong { color: var(--primary-blue); }

    /* ── Table ──────────────────────────────────────────────────────────────── */
    .table-wrapper { overflow-x: auto; max-height: 520px; overflow-y: auto; }

    table.results-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.76rem;
    }
    table.results-table.col-resizable {
        table-layout: fixed;
    }

    .results-table thead {
        position: sticky;
        top: 0;
        z-index: 2;
        background: #F3F4F6;
    }

    .results-table thead tr {
        background: #F3F4F6;
    }

    .results-table th {
        padding: 0.45rem 0.7rem;
        text-align: left;
        font-weight: 600;
        font-size: 0.68rem;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: var(--text-secondary);
        white-space: nowrap;
        background: #F3F4F6;
    }

    .results-table th.col-check { width: 36px; text-align: center; padding: 0.45rem 0.4rem; }
    .results-table th.col-num  { width: 36px; text-align: center; padding: 0.45rem 0.4rem; color: var(--text-secondary); }
    .results-table td.col-num  { text-align: center; padding: 0.35rem 0.4rem; color: var(--text-secondary); font-size: 0.68rem; font-variant-numeric: tabular-nums; }

    .results-table td {
        padding: 0.35rem 0.7rem;
        border-bottom: 1px solid #F0F0F0;
        color: var(--text-primary);
        white-space: nowrap;
        line-height: 1.3;
    }

    .results-table td.col-check { text-align: center; padding: 0.35rem 0.4rem; }
    .results-table td.wrap-cell-sm { white-space: normal; word-break: break-word; max-width: 130px; min-width: 90px; }
    .results-table td.wrap-cell-lg { white-space: normal; word-break: break-word; max-width: 260px; min-width: 180px; }

    .results-table tbody tr { transition: background 0.1s; }

    .results-table tbody tr:hover { background: #F8F9FB; }

    .results-table tbody tr.row-selected { background: #EFF6FF; }

    .results-table tbody tr:last-child td { border-bottom: none; }

    .results-table input[type="checkbox"] {
        width: 14px;
        height: 14px;
        cursor: pointer;
        accent-color: var(--primary-blue);
    }

    .badge-bol {
        display: inline-block;
        background: #EFF6FF;
        color: var(--primary-blue);
        border: 1px solid #BFDBFE;
        border-radius: 4px;
        padding: 0.1rem 0.4rem;
        font-size: 0.72rem;
        font-weight: 600;
    }

    /* ── Column filters row ─────────────────────────────────────────────────── */
    .results-table thead tr.filter-row th {
        padding: 0.3rem 0.4rem;
        background: #EAECF0;
        border-bottom: 2px solid var(--border-color);
    }

    .col-filter-input {
        width: 100%;
        border: 1px solid var(--border-color);
        border-radius: 5px;
        padding: 0.25rem 0.4rem;
        font-family: 'Inter', sans-serif;
        font-size: 0.7rem;
        color: var(--text-primary);
        background: #fff;
        outline: none;
        box-sizing: border-box;
    }
    .col-filter-input:focus { border-color: var(--primary-blue); }

    /* ── Search bar ─────────────────────────────────────────────────────────── */
    .table-search-bar {
        padding: 0.6rem 1rem;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        gap: 0.5rem;
        background: #FAFAFA;
    }

    .table-search-bar i {
        color: var(--text-secondary);
        font-size: 0.8rem;
        flex-shrink: 0;
    }

    .table-search-input {
        flex: 1;
        border: none;
        background: transparent;
        font-family: 'Inter', sans-serif;
        font-size: 0.8rem;
        color: var(--text-primary);
        outline: none;
    }

    .table-search-input::placeholder { color: #B0B7C3; }

    .search-clear {
        display: none;
        background: none;
        border: none;
        cursor: pointer;
        color: var(--text-secondary);
        font-size: 0.75rem;
        padding: 2px 4px;
        border-radius: 4px;
    }
    .search-clear:hover { color: var(--primary-red); }
    .search-clear.visible { display: block; }

    .search-count {
        font-size: 0.7rem;
        color: var(--text-secondary);
        white-space: nowrap;
        flex-shrink: 0;
    }

    .no-results {
        text-align: center;
        padding: 3rem;
        color: var(--text-secondary);
        font-size: 0.88rem;
    }

    /* ── BOL filter modal ───────────────────────────────────────────────────── */
    .modal-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.45);
        z-index: 100;
        align-items: center;
        justify-content: center;
    }
    .modal-backdrop.visible { display: flex; }

    .modal-box {
        background: #fff;
        border-radius: 12px;
        padding: 1.5rem;
        width: 100%;
        max-width: 480px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.18);
    }

    .modal-box h3 {
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 0.3rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .modal-box p {
        font-size: 0.78rem;
        color: var(--text-secondary);
        margin-bottom: 0.85rem;
    }

    .modal-textarea {
        width: 100%;
        height: 130px;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 0.6rem 0.75rem;
        font-family: 'Inter', monospace;
        font-size: 0.8rem;
        color: var(--text-primary);
        resize: vertical;
        outline: none;
        box-sizing: border-box;
    }
    .modal-textarea:focus { border-color: var(--primary-blue); }

    .modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 0.6rem;
        margin-top: 1rem;
    }

    .btn-modal-cancel {
        background: none;
        border: 1px solid var(--border-color);
        border-radius: 7px;
        padding: 0.45rem 1rem;
        font-size: 0.82rem;
        font-weight: 500;
        color: var(--text-secondary);
        cursor: pointer;
        font-family: 'Inter', sans-serif;
    }
    .btn-modal-cancel:hover { border-color: var(--text-secondary); }

    .btn-modal-apply {
        background: var(--primary-blue-dark);
        color: #fff;
        border: none;
        border-radius: 7px;
        padding: 0.45rem 1.1rem;
        font-size: 0.82rem;
        font-weight: 600;
        cursor: pointer;
        font-family: 'Inter', sans-serif;
    }
    .btn-modal-apply:hover { background: var(--primary-blue); }

    .btn-filter-bol {
        background: none;
        border: 1px solid var(--primary-blue);
        border-radius: 7px;
        padding: 0.45rem 0.9rem;
        font-size: 0.78rem;
        font-weight: 500;
        color: var(--primary-blue);
        cursor: pointer;
        font-family: 'Inter', sans-serif;
        display: flex;
        align-items: center;
        gap: 0.35rem;
        transition: all 0.2s;
    }
    .btn-filter-bol:hover { background: #EFF6FF; }
    .btn-filter-bol.active {
        background: #EFF6FF;
        border-color: var(--primary-blue);
        font-weight: 600;
    }

    .bol-filter-tag {
        display: none;
        align-items: center;
        gap: 0.35rem;
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        border-radius: 20px;
        padding: 0.28rem 0.65rem 0.28rem 0.55rem;
        font-size: 0.75rem;
        font-weight: 500;
        color: var(--primary-blue);
        white-space: nowrap;
    }
    .bol-filter-tag.visible { display: flex; }
    .bol-filter-tag .tag-clear {
        background: none;
        border: none;
        cursor: pointer;
        color: var(--primary-blue);
        font-size: 0.7rem;
        padding: 0;
        line-height: 1;
        margin-left: 0.15rem;
        transition: color 0.15s;
    }
    .bol-filter-tag .tag-clear:hover { color: var(--primary-red); }

    /* ── Column resize ────────────────────────────────────────────────────── */
    .col-resize-handle {
        position: absolute; right: 0; top: 0; bottom: 0; width: 5px;
        cursor: col-resize; z-index: 3; user-select: none;
    }
    .col-resize-handle:hover, .col-resize-handle.active {
        background: var(--primary-blue); opacity: 0.35;
    }
    .results-table th { position: relative; }
    table.results-table.resizing { cursor: col-resize; user-select: none; }
    .col-resize-guide {
        position: fixed; width: 2px; background: var(--primary-blue);
        pointer-events: none; z-index: 9999; opacity: 0.6;
    }

    /* ── Column sort ─────────────────────────────────────────────────────── */
    th.sortable { cursor: pointer; user-select: none; position: relative; padding-right: 1.1rem !important; }
    th.sortable:hover { background: #E8F0FE; }
    th.sortable .sort-icon {
        position: absolute; right: 4px; top: 50%; transform: translateY(-50%);
        font-size: 0.55rem; color: #9CA3AF; transition: color 0.15s;
    }
    th.sortable.sort-asc .sort-icon,
    th.sortable.sort-desc .sort-icon { color: var(--primary-blue); }

    /* ── Editable state cells ──────────────────────────────────────────────── */
    .editable-state { cursor: pointer; position: relative; }
    .editable-state:hover { background: #EFF6FF !important; }
    /* Edit icon via CSS pseudo-element (avoids 2000+ <i> elements in DOM) */
    .editable-state::after, .editable-zip::after, .editable-city::after {
        content: '\f303'; /* fa-pen */
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        font-size: 0.58rem;
        color: var(--primary-blue);
        margin-left: 0.3rem;
        vertical-align: middle;
        opacity: 0;
        transition: opacity 0.1s;
    }
    .editable-state:hover::after, .editable-zip:hover::after, .editable-city:hover::after { opacity: 0.7; }
    td.cell-modified { background: #FFFBEB !important; }
    .cell-value.is-modified { color: #92400E; font-weight: 600; }

    /* ── Zip/Postal Code flags & tooltip ────────────────────────────────── */
    .editable-zip { cursor: pointer; position: relative; }
    td.zip-mismatch-state { background: #FFF3E0 !important; }
    td.zip-not-found      { background: #FCE4EC !important; }
    .zip-flag-badge {
        display: inline-block; font-size: 0.58rem; font-weight: 700; letter-spacing: .03em;
        border-radius: 3px; padding: 1px 4px; margin-left: 4px; vertical-align: middle;
        text-transform: uppercase; line-height: 1.4;
    }
    .badge-zip-mismatch { background: #FB8C00; color: #fff; }
    .badge-zip-not-found { background: #E53935; color: #fff; }

    /* Zip tooltip (positioned via JS with fixed positioning) */
    .zip-tooltip {
        display: none;
        position: fixed;
        background: #1F2937;
        color: #F9FAFB;
        border-radius: 8px;
        padding: 0.55rem 0.75rem;
        font-size: 0.7rem;
        line-height: 1.45;
        width: max-content;
        max-width: 520px;
        z-index: 9999;
        box-shadow: 0 4px 16px rgba(0,0,0,0.22);
        pointer-events: none;
    }
    .zip-tooltip::after {
        content: '';
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        border: 5px solid transparent;
    }
    .zip-tooltip.tt-above::after { top: 100%; border-top-color: #1F2937; }
    .zip-tooltip.tt-below::after { bottom: 100%; border-bottom-color: #1F2937; }
    /* tooltip show/hide controlled by JS (floatingTip) */
    .zip-tooltip .zip-tt-label { color: #9CA3AF; font-size: 0.62rem; text-transform: uppercase; letter-spacing: .04em; }
    .zip-tooltip .zip-tt-val { color: #fff; font-weight: 600; }
    .zip-tooltip .zip-tt-row { margin-bottom: 2px; }
    .zip-tooltip .zip-tt-warn { color: #FCA5A5; font-weight: 600; margin-top: 4px; }
    .zip-tt-expand {
        color: #60A5FA; cursor: pointer; font-weight: 600; text-decoration: underline;
        text-decoration-style: dotted; text-underline-offset: 2px;
    }
    .zip-tt-expand:hover { color: #93C5FD; }
    .zip-tt-all-colonias {
        display: none; margin-top: 4px; padding-top: 4px;
        border-top: 1px solid rgba(255,255,255,0.12);
        max-height: 180px; overflow-y: auto;
        column-count: 2; column-gap: 12px;
    }
    .zip-tt-all-colonias.visible { display: block; }
    .zip-tt-all-colonias .zip-tt-colonia-item {
        padding: 1px 0; color: #D1D5DB; font-size: 0.65rem;
        break-inside: avoid;
    }
    .zip-tt-all-colonias::-webkit-scrollbar { width: 4px; }
    .zip-tt-all-colonias::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 2px; }

    /* Zip edit modal */
    .zip-search-wrapper {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 0.4rem 0.6rem;
        background: #FAFAFA;
        margin-bottom: 0.5rem;
    }
    .zip-search-wrapper i { color: var(--text-secondary); font-size: 0.78rem; flex-shrink: 0; }
    .zip-search-input {
        flex: 1;
        border: none;
        background: transparent;
        font-family: 'Inter', sans-serif;
        font-size: 0.8rem;
        color: var(--text-primary);
        outline: none;
    }
    .zip-results-list {
        border: 1px solid var(--border-color);
        border-radius: 8px;
        max-height: 220px;
        overflow-y: auto;
        margin-bottom: 0.7rem;
    }
    .zip-result-item {
        padding: 0.5rem 0.75rem;
        cursor: pointer;
        font-size: 0.78rem;
        border-bottom: 1px solid #F0F0F0;
        transition: background 0.1s;
    }
    .zip-result-item:last-child { border-bottom: none; }
    .zip-result-item:hover { background: #EFF6FF; }
    .zip-result-item.is-selected { background: #DBEAFE; }
    .zip-result-cp { font-weight: 700; font-size: 0.82rem; color: var(--primary-blue); }
    .zip-result-detail { color: var(--text-secondary); font-size: 0.7rem; margin-top: 1px; }
    .zip-result-empty { padding: 0.75rem; text-align: center; font-size: 0.78rem; color: #9CA3AF; }
    .zip-search-spinner {
        display: none;
        width: 12px; height: 12px;
        border: 2px solid #D1D5DB;
        border-top-color: var(--primary-blue);
        border-radius: 50%;
        animation: spin 0.7s linear infinite;
        flex-shrink: 0;
    }
    .zip-search-spinner.visible { display: block; }

    /* ── City flags ────────────────────────────────────────────────────────── */
    .editable-city { cursor: pointer; position: relative; }
    /* edit icon handled by ::after pseudo-element */
    td.city-ambiguous  { background: #FFF3E0 !important; }   /* naranja suave */
    td.city-not-found  { background: #FCE4EC !important; }   /* rojo suave */
    td.city-exception  { background: #FFFDE7 !important; }   /* amarillo suave */
    .city-flag-badge {
        display: inline-block; font-size: 0.6rem; font-weight: 700; letter-spacing: .03em;
        border-radius: 3px; padding: 1px 4px; margin-left: 4px; vertical-align: middle;
        text-transform: uppercase; line-height: 1.4;
    }
    .badge-ambiguous { background: #FB8C00; color: #fff; }
    .badge-not-found { background: #E53935; color: #fff; }
    .badge-exception { background: #F9A825; color: #fff; }

    /* ── City edit modal ────────────────────────────────────────────────────── */
    .city-options-chips { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 0.75rem; }
    .city-chip {
        padding: 4px 10px; border-radius: 20px; border: 1.5px solid #D1D5DB;
        background: #F9FAFB; cursor: pointer; font-size: 0.8rem; transition: all .15s;
    }
    .city-chip:hover { border-color: var(--primary-blue); background: #EFF6FF; }
    .city-chip.is-selected { border-color: var(--primary-blue); background: var(--primary-blue); color: #fff; }
    .city-input-wrapper { position: relative; margin-bottom: 0.75rem; }
    .city-input-wrapper i { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: #9CA3AF; }
    .city-text-input { width: 100%; padding: 7px 10px 7px 32px; border: 1.5px solid #D1D5DB; border-radius: 6px; font-size: 0.85rem; box-sizing: border-box; }
    .city-text-input:focus { outline: none; border-color: var(--primary-blue); }

    /* ── State edit modal ──────────────────────────────────────────────────── */
    .modal-box--narrow { max-width: 400px; }
    .state-current-val { font-size: 0.78rem; color: var(--text-secondary); margin-bottom: 0.75rem; }
    .state-search-wrapper {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 0.4rem 0.6rem;
        background: #FAFAFA;
        margin-bottom: 0.35rem;
    }
    .state-search-wrapper i { color: var(--text-secondary); font-size: 0.78rem; flex-shrink: 0; }
    .state-search-input {
        flex: 1;
        border: none;
        background: transparent;
        font-family: 'Inter', sans-serif;
        font-size: 0.8rem;
        color: var(--text-primary);
        outline: none;
    }
    .state-options-list {
        border: 1px solid var(--border-color);
        border-radius: 8px;
        max-height: 175px;
        overflow-y: auto;
        margin-bottom: 0.7rem;
    }
    .state-opt {
        padding: 0.42rem 0.75rem;
        cursor: pointer;
        font-size: 0.8rem;
        border-bottom: 1px solid #F0F0F0;
        transition: background 0.1s;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .state-opt:last-child { border-bottom: none; }
    .state-opt:hover { background: #EFF6FF; }
    .state-opt.is-selected { background: #DBEAFE; color: var(--primary-blue); font-weight: 600; }
    .state-opt .state-code { font-weight: 700; min-width: 36px; font-size: 0.78rem; }
    .state-opt-empty { padding: 0.75rem; text-align: center; font-size: 0.78rem; color: #9CA3AF; }
    .scope-section { margin-bottom: 0.5rem; }
    .scope-section > p { font-size: 0.72rem; font-weight: 600; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.4px; margin-bottom: 0.4rem; }
    .scope-label {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.8rem;
        color: var(--text-primary);
        margin-bottom: 0.3rem;
        cursor: pointer;
    }
    .scope-label input[type="radio"] { accent-color: var(--primary-blue); }

    /* ── Undo / Redo buttons ────────────────────────────────────────────────── */
    .btn-undo-redo {
        display: none;
        align-items: center;
        gap: 0.3rem;
        background: none;
        border: 1px solid var(--border-color);
        border-radius: 7px;
        padding: 0.3rem 0.65rem;
        font-size: 0.75rem;
        font-weight: 500;
        color: var(--text-secondary);
        cursor: pointer;
        font-family: 'Inter', sans-serif;
        white-space: nowrap;
        transition: all 0.15s;
    }
    .btn-undo-redo:hover { border-color: var(--primary-blue); color: var(--primary-blue); }
    .btn-undo-redo.visible { display: flex; }

    @media (max-width: 768px) {
        .results-header { flex-direction: column; align-items: flex-start; }
        .upload-card { padding: 1.25rem; }
        .page-header { flex-direction: column; align-items: flex-start; gap: 0.25rem; }
        .upload-body { flex-direction: column; align-items: stretch; }
        .btn-process { margin-top: 0.75rem; }
    }
</style>
@endsection

@section('page-content')
<div class="page-header">
    <div>
        <h1><i class="fa-solid fa-file-invoice-dollar" style="color:var(--primary-red); margin-right:0.5rem;"></i>Billing Block</h1>
        <p>Carga un archivo Trax Plano (.xlsx/.xls/.csv), revisa los resultados y exporta los Bill of Lading seleccionados.</p>
    </div>
</div>

{{-- ── Upload card ─────────────────────────────────────────────────────────── --}}
<div class="upload-card" id="uploadCard">
    <h2><i class="fa-solid fa-upload"></i> Macro Trax Plano &mdash; Cargar archivo</h2>

    <div class="upload-body">
        <div class="upload-zone" id="uploadZone">
            <input type="file" id="fileInput" accept=".xlsx,.xls,.csv">
            <div class="upload-idle">
                <i class="fa-solid fa-file-spreadsheet"></i>
                <div class="upload-text">Arrastra tu archivo aquí o haz clic para seleccionar</div>
                <div class="upload-hint">Formatos aceptados: .xlsx · .xls · .csv &mdash; máximo 20 MB</div>
            </div>
            <div class="file-selected">
                <i class="fa-solid fa-circle-check" style="color:var(--success-green);"></i>
                <span id="fileSelectedName"></span>
            </div>
        </div>

        <button class="btn-process" id="btnProcess" type="button" disabled>
            <div class="spinner"></div>
            <span class="btn-label"><i class="fa-solid fa-gears"></i> Procesar archivo</span>
        </button>
    </div>

    <div class="upload-error" id="uploadError"></div>
</div>

{{-- ── Results section ──────────────────────────────────────────────────────── --}}
<div class="results-section" id="resultsSection">
    <div class="results-card">
        <div class="results-header">
            <div class="results-header-left">
                <h2><i class="fa-solid fa-circle-check"></i> Resultados procesados</h2>
                <div class="results-meta" id="resultsMeta"></div>
            </div>
            <div class="results-actions">
                <span class="selected-count"><strong id="selectedCount">0</strong> seleccionados</span>
                <button class="btn-select-all" id="btnSelectAll" type="button">Seleccionar todos</button>
                <button class="btn-filter-bol" id="btnFilterBol" type="button">
                    <i class="fa-solid fa-filter"></i> Filtrar por BOL
                </button>
                <div class="bol-filter-tag" id="bolFilterTag">
                    <i class="fa-solid fa-filter"></i>
                    <span id="bolFilterCount"></span>
                    <button type="button" class="tag-clear" id="bolFilterClear" title="Ver todos los BOL">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                <button class="btn-undo-redo" id="btnUndo" type="button">
                    <i class="fa-solid fa-rotate-left"></i> Deshacer
                </button>
                <button class="btn-undo-redo" id="btnRedo" type="button">
                    Rehacer <i class="fa-solid fa-rotate-right"></i>
                </button>
                <button class="btn-export" id="btnExport" type="button" disabled>
                    <div class="export-spinner"></div>
                    <span class="export-label"><i class="fa-solid fa-file-arrow-down"></i> Exportar seleccionados</span>
                </button>
            </div>
        </div>

        <div class="table-search-bar">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" class="table-search-input" id="tableSearch" placeholder="Buscar en todos los campos…">
            <button class="search-clear" id="searchClear" type="button" title="Limpiar"><i class="fa-solid fa-xmark"></i></button>
            <span class="search-count" id="searchCount"></span>
        </div>

        <div class="table-wrapper">
            <table class="results-table">
                <thead id="tableHead"></thead>
                <tbody id="tableBody"></tbody>
            </table>
        </div>
    </div>
</div>

{{-- ── City edit modal ───────────────────────────────────────────────────────── --}}
<div class="modal-backdrop" id="cityEditModal">
    <div class="modal-box modal-box--narrow">
        <h3><i class="fa-solid fa-city" style="color:var(--primary-blue);"></i> Editar Ciudad</h3>
        <p class="state-current-val">Valor actual: <strong id="cityCurrentVal">—</strong></p>
        <div id="cityChipsWrapper" class="city-options-chips" style="display:none;"></div>
        <div class="city-input-wrapper">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="cityTextInput" class="city-text-input" placeholder="Escribe o pega el nombre de la ciudad…" autocomplete="off">
        </div>
        <div class="scope-section">
            <p>Aplicar a:</p>
            <label class="scope-label">
                <input type="radio" name="cityScope" value="single" checked> Solo esta fila
            </label>
            <label class="scope-label">
                <input type="radio" name="cityScope" value="visible"> Todas las filas visibles
            </label>
            <label class="scope-label">
                <input type="radio" name="cityScope" value="selected"> Filas con checkbox marcado
            </label>
        </div>
        <div class="modal-footer">
            <button class="btn-modal-cancel" id="cityEditCancel" type="button">Cancelar</button>
            <button class="btn-modal-apply" id="cityEditApply" type="button" disabled>
                <i class="fa-solid fa-check"></i> Aplicar
            </button>
        </div>
    </div>
</div>

{{-- ── State edit modal ──────────────────────────────────────────────────────── --}}
<div class="modal-backdrop" id="stateEditModal">
    <div class="modal-box modal-box--narrow">
        <h3><i class="fa-solid fa-pen-to-square" style="color:var(--primary-blue);"></i> Editar Estado</h3>
        <p class="state-current-val">Valor actual: <strong id="stateCurrentVal">—</strong></p>
        <div class="state-search-wrapper">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="stateSearch" class="state-search-input" placeholder="Buscar por código o nombre…" autocomplete="off">
        </div>
        <div class="state-options-list" id="stateOptionsList"></div>
        <div class="scope-section">
            <p>Aplicar a:</p>
            <label class="scope-label">
                <input type="radio" name="stateScope" value="single" checked> Solo esta fila
            </label>
            <label class="scope-label">
                <input type="radio" name="stateScope" value="visible"> Todas las filas visibles
            </label>
            <label class="scope-label">
                <input type="radio" name="stateScope" value="selected"> Filas con checkbox marcado
            </label>
        </div>
        <div class="modal-footer">
            <button class="btn-modal-cancel" id="stateEditCancel" type="button">Cancelar</button>
            <button class="btn-modal-apply" id="stateEditApply" type="button" disabled>
                <i class="fa-solid fa-check"></i> Aplicar
            </button>
        </div>
    </div>
</div>

{{-- ── Zip/Postal Code edit modal ──────────────────────────────────────────── --}}
<div class="modal-backdrop" id="zipEditModal">
    <div class="modal-box modal-box--narrow">
        <h3><i class="fa-solid fa-location-dot" style="color:var(--primary-blue);"></i> Editar Código Postal</h3>
        <p class="state-current-val">Valor actual: <strong id="zipCurrentVal">—</strong></p>
        <div id="zipCurrentInfo" style="font-size:0.75rem;color:var(--text-secondary);margin-bottom:0.7rem;"></div>
        <div class="zip-search-wrapper">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="zipSearchInput" class="zip-search-input" placeholder="Buscar por CP, ciudad, colonia o municipio…" autocomplete="off">
            <div class="zip-search-spinner" id="zipSearchSpinner"></div>
        </div>
        <div class="zip-results-list" id="zipResultsList"></div>
        <div class="scope-section">
            <p>Aplicar a:</p>
            <label class="scope-label">
                <input type="radio" name="zipScope" value="single" checked> Solo esta fila
            </label>
            <label class="scope-label">
                <input type="radio" name="zipScope" value="visible"> Todas las filas visibles
            </label>
            <label class="scope-label">
                <input type="radio" name="zipScope" value="selected"> Filas con checkbox marcado
            </label>
        </div>
        <div class="modal-footer">
            <button class="btn-modal-cancel" id="zipEditCancel" type="button">Cancelar</button>
            <button class="btn-modal-apply" id="zipEditApply" type="button" disabled>
                <i class="fa-solid fa-check"></i> Aplicar
            </button>
        </div>
    </div>
</div>

{{-- ── BOL filter modal ─────────────────────────────────────────────────────── --}}
<div class="modal-backdrop" id="bolModal">
    <div class="modal-box">
        <h3><i class="fa-solid fa-filter" style="color:var(--primary-blue);"></i> Filtrar por Bill of Lading</h3>
        <p>Pega o escribe los EMC / BOL separados por comas, espacios o saltos de línea. La tabla mostrará solo los BOL ingresados y los seleccionará automáticamente.</p>
        <textarea class="modal-textarea" id="bolInput" placeholder="EMC-25113198&#10;EMC-25113199, EMC-25113200&#10;..."></textarea>
        <div class="modal-footer">
            <button class="btn-modal-cancel" id="bolModalCancel" type="button">Cancelar</button>
            <button class="btn-modal-apply" id="bolModalApply" type="button"><i class="fa-solid fa-filter"></i> Aplicar filtro</button>
        </div>
    </div>
</div>

@endsection

@push('page-scripts')
<script>
(function () {
    const fileInput     = document.getElementById('fileInput');
    const uploadZone    = document.getElementById('uploadZone');
    const uploadError   = document.getElementById('uploadError');
    const btnProcess    = document.getElementById('btnProcess');
    const resultsSection= document.getElementById('resultsSection');
    const tableHead     = document.getElementById('tableHead');
    const tableBody     = document.getElementById('tableBody');
    const resultsMeta   = document.getElementById('resultsMeta');
    const btnSelectAll  = document.getElementById('btnSelectAll');
    const btnExport     = document.getElementById('btnExport');
    const selectedCount = document.getElementById('selectedCount');
    const tableSearch   = document.getElementById('tableSearch');
    const searchClear   = document.getElementById('searchClear');
    const searchCount   = document.getElementById('searchCount');

    const stateOptions = @json($stateOptions); // [{value, description}, ...]

    let allSelected      = false;
    let currentRows      = [];
    let sessionKey       = null;
    let colFilters       = [];   // filtros por columna (índice = posición de columna de datos)
    let activeBolSet     = null; // Set<string> cuando hay filtro activo, null si no
    let cellOverrides    = {};   // { rowIdx: { colKey: newValue } }
    let originalValues   = {};   // { 'rowIdx_colKey': originalValue }
    let editingCell      = null; // { rowIdx, colKey, ci, td }
    let selectedStateVal = null; // estado seleccionado en el modal
    let undoStack        = [];   // array de batches [{rowIdx, colKey, oldVal, newVal}]
    let redoStack        = [];   // batches deshechados (para rehacer)
    let cityFlags        = [];   // flag por fila: 'resolved'|'inherited'|'ambiguous'|'not-found'|'exception'
    let cityOptions      = {};   // { rowIdx: [city1, city2, ...] } para casos ambiguos
    let selectedCityVal  = null; // ciudad seleccionada en el modal de edición
    let zipFlags         = [];   // flag por fila: 'ok'|'mismatch_state'|'mismatch_city'|'mismatch_both'|'not_found'|'empty'
    let zipInfo          = {};   // { rowIdx: { estados:[], ciudades:[], municipios:[] } }
    let selectedZipVal   = null; // CP seleccionado en el modal de edición
    let sortCol          = -1;   // columna de datos actualmente ordenada (-1 = ninguna)
    let sortDir          = '';   // 'asc' | 'desc' | ''

    // ── Drag & drop ────────────────────────────────────────────────────────
    uploadZone.addEventListener('dragover',  e => { e.preventDefault(); uploadZone.classList.add('drag-over'); });
    uploadZone.addEventListener('dragleave', ()  => uploadZone.classList.remove('drag-over'));
    uploadZone.addEventListener('drop', e => {
        e.preventDefault();
        uploadZone.classList.remove('drag-over');
        if (e.dataTransfer.files.length) {
            fileInput.files = e.dataTransfer.files;
            handleFileSelect();
        }
    });

    fileInput.addEventListener('change', handleFileSelect);

    function handleFileSelect() {
        const file = fileInput.files[0];
        if (!file) return;
        document.getElementById('fileSelectedName').textContent = file.name;
        uploadZone.classList.add('has-file');
        btnProcess.disabled = false;
        hideError();
    }

    // ── Process ────────────────────────────────────────────────────────────
    btnProcess.addEventListener('click', async function () {
        const file = fileInput.files[0];
        if (!file) return;

        btnProcess.classList.add('loading');
        btnProcess.disabled = true;
        hideError();

        const formData = new FormData();
        formData.append('archivo', file);
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

        try {
            const response = await fetch('{{ route('billing-block.process-api') }}', {
                method: 'POST',
                body: formData,
            });

            const data = await response.json();

            if (!data.ok) {
                showError(data.error || 'Error al procesar el archivo.');
                return;
            }

            sessionKey    = data.session_key;
            currentRows   = data.rows;
            activeBolSet   = null;
            cellOverrides  = {};
            originalValues = {};
            undoStack      = [];
            redoStack      = [];
            cityFlags      = data.city_flags   || [];
            cityOptions    = data.city_options  || {};
            zipFlags       = data.zip_flags    || [];
            zipInfo        = data.zip_info     || {};

            renderTable(data.headers, data.col_keys, data.rows);
            tableSearch.value = '';
            searchClear.classList.remove('visible');
            searchCount.textContent = '';
            setBolFilterTag(null);
            updateUndoRedoBtns();
            resultsMeta.textContent = `${data.row_count} Bill${data.row_count !== 1 ? 's' : ''} of Lading procesados`;
            resultsSection.classList.add('visible');
            resultsSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            updateSelectedCount();

        } catch (err) {
            showError('Error de conexión. Por favor intenta de nuevo.');
        } finally {
            btnProcess.classList.remove('loading');
            btnProcess.disabled = false;
        }
    });

    // ── Render table ────────────────────────────────────────────────────────
    function renderTable(headers, colKeys, rows) {
        colFilters = new Array(headers.length).fill('');

        // Fila de encabezados (sortable)
        sortCol = -1; sortDir = '';
        let headHtml = '<tr><th class="col-check"><input type="checkbox" id="checkAll" title="Seleccionar todos"></th><th class="col-num">#</th>';
        headers.forEach((h, ci) => {
            headHtml += `<th class="sortable" data-sort-col="${ci}">${escHtml(h)}<i class="fa-solid fa-sort sort-icon"></i></th>`;
        });
        headHtml += '</tr>';

        // Fila de filtros por columna
        headHtml += '<tr class="filter-row"><th class="col-check"></th><th class="col-num"></th>';
        headers.forEach((_, ci) => {
            headHtml += `<th><input type="text" class="col-filter-input" data-col="${ci}" placeholder="…"></th>`;
        });
        headHtml += '</tr>';

        tableHead.innerHTML = headHtml;

        document.getElementById('checkAll').addEventListener('change', function () {
            const checked = this.checked;
            document.querySelectorAll('.row-check').forEach(cb => {
                cb.checked = checked;
                cb.closest('tr').classList.toggle('row-selected', checked);
            });
            updateSelectedCount();
        });

        // Listeners de filtros por columna
        let _colFilterTimer = null;
        tableHead.querySelectorAll('.col-filter-input').forEach(input => {
            input.addEventListener('input', function () {
                colFilters[+this.dataset.col] = this.value.trim().toLowerCase();
                clearTimeout(_colFilterTimer);
                _colFilterTimer = setTimeout(applyFilters, 150);
            });
        });

        // Listeners de sort en headers
        tableHead.querySelectorAll('th.sortable').forEach(th => {
            th.addEventListener('click', function () {
                const ci = parseInt(this.dataset.sortCol);
                if (sortCol === ci) {
                    sortDir = sortDir === 'asc' ? 'desc' : sortDir === 'desc' ? '' : 'asc';
                } else {
                    sortCol = ci;
                    sortDir = 'asc';
                }
                // Update header icons
                tableHead.querySelectorAll('th.sortable').forEach(h => {
                    h.classList.remove('sort-asc', 'sort-desc');
                    h.querySelector('.sort-icon').className = 'fa-solid fa-sort sort-icon';
                });
                if (sortDir) {
                    this.classList.add('sort-' + sortDir);
                    this.querySelector('.sort-icon').className = `fa-solid fa-sort-${sortDir === 'asc' ? 'up' : 'down'} sort-icon`;
                }
                applySortToTable();
            });
        });

        // Body
        if (!rows || rows.length === 0) {
            tableBody.innerHTML = `<tr><td colspan="${headers.length + 2}" class="no-results">No se encontraron filas.</td></tr>`;
            return;
        }

        let bodyHtml = '';
        rows.forEach((row, idx) => {
            bodyHtml += `<tr data-idx="${idx}">`;
            bodyHtml += `<td class="col-check"><input type="checkbox" class="row-check" data-idx="${idx}"></td>`;
            bodyHtml += `<td class="col-num">${idx + 1}</td>`;
            colKeys.forEach((key, ci) => {
                const val = row[key] ?? '';
                const raw = String(val ?? '');
                if (ci === 0) {
                    bodyHtml += `<td data-col="${ci}" data-val="${escHtml(raw.toUpperCase())}"><span class="badge-bol">${escHtml(raw)}</span></td>`;
                } else if (headers[ci] === 'Freight Charge' && val !== '') {
                    bodyHtml += `<td data-col="${ci}" data-val="${escHtml(raw)}">${formatCurrency(val)}</td>`;
                } else if (key === 47) { // Consignee (wrap small)
                    bodyHtml += `<td data-col="${ci}" data-val="${escHtml(raw)}" class="wrap-cell-sm">${escHtml(raw)}</td>`;
                } else if (key === 49) { // Consignee - Address 1 (wrap large)
                    bodyHtml += `<td data-col="${ci}" data-val="${escHtml(raw)}" class="wrap-cell-lg">${escHtml(raw)}</td>`;
                } else if (key === 51) { // Consignee - City (editable + flagged)
                    const flag = cityFlags[idx] || 'exception';
                    const flagCss = { ambiguous: 'city-ambiguous', 'not-found': 'city-not-found', exception: 'city-exception' }[flag] || '';
                    const badges  = { ambiguous: '<span class="city-flag-badge badge-ambiguous">Ambiguo</span>', 'not-found': '<span class="city-flag-badge badge-not-found">Sin match</span>', exception: '<span class="city-flag-badge badge-exception">Manual</span>' };
                    const badge   = badges[flag] || '';
                    const opts    = cityOptions[idx] ? ` data-opts="${escHtml(JSON.stringify(cityOptions[idx]))}"` : '';
                    bodyHtml += `<td data-col="${ci}" data-colkey="51" data-val="${escHtml(raw)}" data-flag="${flag}" class="editable-city${flagCss ? ' '+flagCss : ''}"${opts}><span class="cell-value">${escHtml(raw)}</span>${badge}</td>`;
                } else if (key === 52) { // Consignee - State/Province (editable)
                    bodyHtml += `<td data-col="${ci}" data-colkey="${key}" data-val="${escHtml(raw)}" class="editable-state"><span class="cell-value">${escHtml(raw)}</span></td>`;
                } else if (key === 53) { // Consignee - Zip/Postal Code (editable + tooltip + flags)
                    const zf = zipFlags[idx] || 'empty';
                    const flagCss = { mismatch_state: 'zip-mismatch-state', not_found: 'zip-not-found' }[zf] || '';
                    const badge = { mismatch_state: '<span class="zip-flag-badge badge-zip-mismatch">Edo?</span>', not_found: '<span class="zip-flag-badge badge-zip-not-found">CP no encontrado</span>' }[zf] || '';
                    // Tooltip is created lazily on first hover (see lazyZipTooltip)
                    bodyHtml += `<td data-col="${ci}" data-colkey="53" data-val="${escHtml(raw)}" data-zipflag="${zf}" class="editable-zip${flagCss ? ' '+flagCss : ''}"><span class="cell-value">${escHtml(raw)}</span>${badge}</td>`;
                } else {
                    bodyHtml += `<td data-col="${ci}" data-val="${escHtml(raw)}">${escHtml(raw)}</td>`;
                }
            });
            bodyHtml += '</tr>';
        });

        tableBody.innerHTML = bodyHtml;

        // Column resize: capture natural widths then enable fixed layout
        initColumnResize();
    }

    // ── Delegated checkbox handler (replaces 783 individual listeners) ────
    tableBody.addEventListener('change', function (e) {
        if (e.target.classList.contains('row-check')) {
            e.target.closest('tr').classList.toggle('row-selected', e.target.checked);
            updateSelectedCount();
        }
    });

    // ── Floating tooltip (single reusable element, position: fixed) ─────
    const floatingTip = document.createElement('div');
    floatingTip.className = 'zip-tooltip';
    document.body.appendChild(floatingTip);
    let _tipActiveTd = null;

    function positionTooltip(td) {
        const rect = td.getBoundingClientRect();
        floatingTip.style.display = 'block';
        // Measure tooltip size
        const tw = floatingTip.offsetWidth;
        const th = floatingTip.offsetHeight;
        const gap = 8;

        // Decide above vs below
        const spaceAbove = rect.top;
        const spaceBelow = window.innerHeight - rect.bottom;
        let top;
        if (spaceAbove >= th + gap || spaceAbove >= spaceBelow) {
            top = rect.top - th - gap;
            floatingTip.classList.add('tt-above');
            floatingTip.classList.remove('tt-below');
        } else {
            top = rect.bottom + gap;
            floatingTip.classList.add('tt-below');
            floatingTip.classList.remove('tt-above');
        }

        // Horizontal: center on cell, clamp to viewport
        let left = rect.left + rect.width / 2 - tw / 2;
        left = Math.max(4, Math.min(left, window.innerWidth - tw - 4));

        // Clamp vertical too
        top = Math.max(4, Math.min(top, window.innerHeight - th - 4));

        floatingTip.style.top  = top + 'px';
        floatingTip.style.left = left + 'px';
    }

    function showTooltipFor(td) {
        const idx = parseInt(td.closest('tr').dataset.idx);
        const zi  = zipInfo[idx];
        const zf  = td.dataset.zipflag || 'empty';

        let html = '';
        if (zi && (zi.estados || []).length > 0) {
            html = buildZipTooltipInner(zi, zf);
        } else if (zf === 'not_found') {
            html = '<div class="zip-tt-warn"><i class="fa-solid fa-triangle-exclamation"></i> CP no encontrado en catálogo</div>';
        }
        if (!html) { hideTooltip(); return; }

        floatingTip.innerHTML = html;
        floatingTip.style.pointerEvents = 'auto';
        _tipActiveTd = td;
        positionTooltip(td);
    }

    function hideTooltip() {
        floatingTip.style.display = 'none';
        floatingTip.innerHTML = '';
        _tipActiveTd = null;
    }

    tableBody.addEventListener('mouseenter', function (e) {
        const td = e.target.closest('.editable-zip');
        if (!td || td === _tipActiveTd) return;
        showTooltipFor(td);
    }, true);

    tableBody.addEventListener('mouseleave', function (e) {
        const td = e.target.closest('.editable-zip');
        if (!td) return;
        // Small delay to allow moving mouse into the tooltip itself
        setTimeout(() => {
            if (!floatingTip.matches(':hover') && !td.matches(':hover')) {
                hideTooltip();
            }
        }, 80);
    }, true);

    floatingTip.addEventListener('mouseleave', function () {
        setTimeout(() => {
            if (_tipActiveTd && !_tipActiveTd.matches(':hover') && !floatingTip.matches(':hover')) {
                hideTooltip();
            }
        }, 80);
    });

    // Hide tooltip on scroll so it doesn't float detached
    document.querySelector('.table-wrapper').addEventListener('scroll', function () {
        if (_tipActiveTd) hideTooltip();
    });

    // ── Column resize ────────────────────────────────────────────────────────
    function initColumnResize() {
        const table = document.querySelector('table.results-table');
        table.classList.remove('col-resizable');

        // Get header row (first tr in thead, the one with sortable th's)
        const headerRow = tableHead.querySelector('tr');
        const ths = headerRow.querySelectorAll('th');

        // Capture natural widths and apply them as explicit widths
        requestAnimationFrame(() => {
            ths.forEach(th => {
                th.style.width = th.offsetWidth + 'px';
                // Remove old handles
                th.querySelectorAll('.col-resize-handle').forEach(h => h.remove());
            });

            // Switch to fixed layout
            table.classList.add('col-resizable');

            // Add resize handles to every header (except first two: checkbox + #)
            ths.forEach((th, i) => {
                if (i < 2) return; // skip checkbox and # columns
                const handle = document.createElement('div');
                handle.className = 'col-resize-handle';
                th.appendChild(handle);

                handle.addEventListener('mousedown', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    const startX = e.clientX;
                    const startW = th.offsetWidth;
                    let pendingW = startW;
                    handle.classList.add('active');
                    table.classList.add('resizing');

                    // Fixed-position guide line appended to body (zero table interaction)
                    const thRect = th.getBoundingClientRect();
                    const wrapper = table.closest('.table-wrapper');
                    const wrapRect = wrapper.getBoundingClientRect();
                    const guide = document.createElement('div');
                    guide.className = 'col-resize-guide';
                    guide.style.top = wrapRect.top + 'px';
                    guide.style.height = wrapRect.height + 'px';
                    guide.style.left = (thRect.right) + 'px';
                    document.body.appendChild(guide);

                    const baseLeft = thRect.left;
                    let rafId = 0;
                    function onMove(ev) {
                        pendingW = Math.max(50, startW + (ev.clientX - startX));
                        if (!rafId) {
                            rafId = requestAnimationFrame(() => {
                                guide.style.left = (baseLeft + pendingW) + 'px';
                                rafId = 0;
                            });
                        }
                    }
                    function onUp() {
                        document.removeEventListener('mousemove', onMove);
                        document.removeEventListener('mouseup', onUp);
                        guide.remove();
                        handle.classList.remove('active');
                        table.classList.remove('resizing');
                        // Detach tbody, apply width, reattach — single fast reflow
                        const tbody = table.querySelector('tbody');
                        const parent = tbody.parentNode;
                        const next = tbody.nextSibling;
                        parent.removeChild(tbody);
                        th.style.width = pendingW + 'px';
                        parent.insertBefore(tbody, next);
                    }
                    document.addEventListener('mousemove', onMove);
                    document.addEventListener('mouseup', onUp);
                });
            });
        });
    }

    // ── Search global + filtros por columna ────────────────────────────────
    let _filterTimer = null;
    tableSearch.addEventListener('input', function () {
        searchClear.classList.toggle('visible', this.value.trim().length > 0);
        clearTimeout(_filterTimer);
        _filterTimer = setTimeout(applyFilters, 150);
    });

    searchClear.addEventListener('click', function () {
        tableSearch.value = '';
        this.classList.remove('visible');
        applyFilters();
        tableSearch.focus();
    });

    function applyFilters() {
        const globalQ = tableSearch.value.trim().toLowerCase();
        const hasColFilter = colFilters.some(f => f !== '');
        const rows = tableBody.querySelectorAll('tr');
        let visible = 0;

        rows.forEach(tr => {
            if (!tr.dataset.idx) return;

            // Filtro de BOL activo
            if (activeBolSet !== null) {
                const bolCell = tr.querySelector('td[data-col="0"]');
                const bolVal  = bolCell ? bolCell.dataset.val.toUpperCase() : '';
                if (!activeBolSet.has(bolVal)) {
                    tr.style.display = 'none';
                    return;
                }
            }

            // Filtro global
            const globalOk = globalQ === '' || tr.textContent.toLowerCase().includes(globalQ);

            // Filtros por columna
            let colOk = true;
            if (hasColFilter) {
                colFilters.forEach((f, ci) => {
                    if (!colOk || f === '') return;
                    const td = tr.querySelector(`td[data-col="${ci}"]`);
                    if (td && !td.dataset.val.toLowerCase().includes(f)) colOk = false;
                });
            }

            const show = globalOk && colOk;
            tr.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        const filtering = globalQ !== '' || hasColFilter || activeBolSet !== null;
        searchCount.textContent = filtering ? `${visible} resultado${visible !== 1 ? 's' : ''}` : '';
    }

    // ── Sort ─────────────────────────────────────────────────────────────────
    function applySortToTable() {
        const rows = Array.from(tableBody.querySelectorAll('tr[data-idx]'));
        if (!rows.length) return;

        if (!sortDir) {
            // Restore original order by data-idx
            rows.sort((a, b) => parseInt(a.dataset.idx) - parseInt(b.dataset.idx));
        } else {
            rows.sort((a, b) => {
                const tdA = a.querySelectorAll('td')[sortCol + 2]; // +2 for checkbox + #
                const tdB = b.querySelectorAll('td')[sortCol + 2];
                let valA = (tdA ? tdA.dataset.val || tdA.textContent : '').trim();
                let valB = (tdB ? tdB.dataset.val || tdB.textContent : '').trim();

                // Try numeric comparison
                const numA = parseFloat(valA.replace(/[,$]/g, ''));
                const numB = parseFloat(valB.replace(/[,$]/g, ''));
                if (!isNaN(numA) && !isNaN(numB)) {
                    return sortDir === 'asc' ? numA - numB : numB - numA;
                }

                // String comparison (locale-aware)
                const cmp = valA.localeCompare(valB, 'es', { sensitivity: 'base' });
                return sortDir === 'asc' ? cmp : -cmp;
            });
        }

        rows.forEach(tr => tableBody.appendChild(tr));
        applyFilters(); // re-apply visibility filters
    }

    // ── Select all toggle (solo filas visibles) ─────────────────────────────
    btnSelectAll.addEventListener('click', function () {
        allSelected = !allSelected;
        document.querySelectorAll('.row-check').forEach(cb => {
            const tr = cb.closest('tr');
            if (tr.style.display === 'none') return; // ignorar filas ocultas
            cb.checked = allSelected;
            tr.classList.toggle('row-selected', allSelected);
        });
        const checkAll = document.getElementById('checkAll');
        if (checkAll) checkAll.checked = allSelected;
        btnSelectAll.textContent = allSelected ? 'Deseleccionar todos' : 'Seleccionar todos';
        updateSelectedCount();
    });

    // ── Export ──────────────────────────────────────────────────────────────
    btnExport.addEventListener('click', async function () {
        const checked = document.querySelectorAll('.row-check:checked');
        if (!checked.length || !sessionKey) return;

        btnExport.disabled = true;
        btnExport.classList.add('exporting');

        const formData = new FormData();
        formData.append('session_key', sessionKey);
        checked.forEach(cb => formData.append('selected[]', cb.dataset.idx));
        if (Object.keys(cellOverrides).length > 0) {
            formData.append('overrides', JSON.stringify(cellOverrides));
        }

        try {
            const response = await fetch('{{ route('billing-block.export') }}', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json, */*',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: formData,
            });

            if (!response.ok) {
                const data = await response.json().catch(() => ({}));
                showError(data.error || 'Error al exportar.');
                return;
            }

            const blob = await response.blob();
            const url  = URL.createObjectURL(blob);
            const disposition = response.headers.get('Content-Disposition') || '';
            const match = disposition.match(/filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/);
            const filename = match ? match[1].replace(/['"]/g, '') : 'export.xlsx';

            const a = document.createElement('a');
            a.href     = url;
            a.download = filename;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);

        } catch (err) {
            showError('Error de conexión al exportar.');
        } finally {
            btnExport.classList.remove('exporting');
            updateSelectedCount();
        }
    });

    // ── BOL filter modal ────────────────────────────────────────────────────
    const bolModal       = document.getElementById('bolModal');
    const bolInput       = document.getElementById('bolInput');
    const btnFilterBol   = document.getElementById('btnFilterBol');
    const bolModalCancel = document.getElementById('bolModalCancel');
    const bolModalApply  = document.getElementById('bolModalApply');
    const bolFilterTag   = document.getElementById('bolFilterTag');
    const bolFilterCount = document.getElementById('bolFilterCount');
    const bolFilterClear = document.getElementById('bolFilterClear');

    btnFilterBol.addEventListener('click', () => {
        bolModal.classList.add('visible');
        setTimeout(() => bolInput.focus(), 50);
    });

    bolModalCancel.addEventListener('click', () => bolModal.classList.remove('visible'));
    bolModal.addEventListener('click', e => { if (e.target === bolModal) bolModal.classList.remove('visible'); });

    bolModalApply.addEventListener('click', () => {
        const tokens = bolInput.value
            .split(/[\s,\n]+/)
            .map(s => s.trim().toUpperCase())
            .filter(s => s.length > 0);

        if (!tokens.length) { bolModal.classList.remove('visible'); return; }

        activeBolSet = new Set(tokens);

        // Restablecer checkAll
        const checkAll = document.getElementById('checkAll');
        if (checkAll) checkAll.checked = false;

        // Aplicar filtro visual
        applyFilters();

        // Auto-seleccionar las filas visibles
        let matched = 0;
        document.querySelectorAll('#tableBody tr[data-idx]').forEach(tr => {
            const visible = tr.style.display !== 'none';
            const cb = tr.querySelector('.row-check');
            if (cb) cb.checked = visible;
            tr.classList.toggle('row-selected', visible);
            if (visible) matched++;
        });

        setBolFilterTag(matched);
        updateSelectedCount();
        allSelected = true;
        btnSelectAll.textContent = 'Deseleccionar todos';
        const checkAll2 = document.getElementById('checkAll');
        if (checkAll2) checkAll2.checked = true;
        bolModal.classList.remove('visible');
    });

    // Limpiar filtro BOL → volver a tabla completa
    bolFilterClear.addEventListener('click', () => {
        activeBolSet = null;
        bolInput.value = '';
        setBolFilterTag(null);
        applyFilters();
        // Deseleccionar todo al volver a vista completa
        document.querySelectorAll('.row-check').forEach(cb => {
            cb.checked = false;
            cb.closest('tr').classList.remove('row-selected');
        });
        const checkAll = document.getElementById('checkAll');
        if (checkAll) checkAll.checked = false;
        allSelected = false;
        updateSelectedCount();
    });

    function setBolFilterTag(count) {
        if (count === null) {
            bolFilterTag.classList.remove('visible');
            btnFilterBol.classList.remove('active');
        } else {
            bolFilterCount.textContent = `${count} BOL${count !== 1 ? 's' : ''}`;
            bolFilterTag.classList.add('visible');
            btnFilterBol.classList.add('active');
        }
    }

    // ── City / State / Zip cell click delegation ───────────────────────────
    // Handle expand colonias inside floating tooltip
    floatingTip.addEventListener('click', function (e) {
        const expandBtn = e.target.closest('[data-action="expand-colonias"]');
        if (expandBtn) {
            e.stopPropagation();
            const allColonias = floatingTip.querySelector('.zip-tt-all-colonias');
            if (allColonias) {
                if (!expandBtn.dataset.originalText) expandBtn.dataset.originalText = expandBtn.textContent;
                const isVisible = allColonias.classList.contains('visible');
                allColonias.classList.toggle('visible');
                expandBtn.textContent = isVisible ? expandBtn.dataset.originalText : '(ocultar)';
                // Reposition after size change
                if (_tipActiveTd) positionTooltip(_tipActiveTd);
            }
        }
    });

    tableBody.addEventListener('click', function (e) {
        const tdCity  = e.target.closest('.editable-city');
        const tdState = e.target.closest('.editable-state');
        const tdZip   = e.target.closest('.editable-zip');
        if (tdCity)  openCityEdit(tdCity);
        else if (tdState) openStateEdit(tdState);
        else if (tdZip)   openZipEdit(tdZip);
    });

    // ── State edit modal ─────────────────────────────────────────────────────
    const stateEditModal  = document.getElementById('stateEditModal');
    const stateSearch     = document.getElementById('stateSearch');
    const stateOptionsList = document.getElementById('stateOptionsList');
    const stateEditApply  = document.getElementById('stateEditApply');
    const stateEditCancel = document.getElementById('stateEditCancel');

    stateEditCancel.addEventListener('click', () => stateEditModal.classList.remove('visible'));
    stateEditModal.addEventListener('click', e => { if (e.target === stateEditModal) stateEditModal.classList.remove('visible'); });

    stateSearch.addEventListener('input', function () {
        renderStateOpts(this.value);
    });

    stateEditApply.addEventListener('click', applyStateEdit);

    function openStateEdit(td) {
        const tr    = td.closest('tr');
        const rowIdx = parseInt(tr.dataset.idx);
        const colKey = parseInt(td.dataset.colkey);
        const ci     = parseInt(td.dataset.col);
        const curVal = td.dataset.val;

        editingCell      = { rowIdx, colKey, ci, td };
        selectedStateVal = null;

        document.getElementById('stateCurrentVal').textContent = curVal || '(vacío)';
        stateSearch.value = '';
        stateEditApply.disabled = true;

        // Pre-seleccionar si el valor actual existe en el catálogo
        const match = stateOptions.find(o => o.value.toUpperCase() === curVal.toUpperCase());
        if (match) { selectedStateVal = match.value; stateEditApply.disabled = false; }

        renderStateOpts('');
        stateEditModal.classList.add('visible');
        setTimeout(() => stateSearch.focus(), 50);
    }

    // Display-friendly state names (proper case + accents)
    const stateDisplayNames = {
        'aguascalientes': 'Aguascalientes',
        'baja california norte': 'Baja California Norte',
        'baja california sur': 'Baja California Sur',
        'campeche': 'Campeche',
        'chiapas': 'Chiapas',
        'chihuahua': 'Chihuahua',
        'ciudad de mexico': 'Ciudad de México',
        'coahuila': 'Coahuila',
        'colima': 'Colima',
        'durango': 'Durango',
        'guanajuato': 'Guanajuato',
        'guerrero': 'Guerrero',
        'hidalgo': 'Hidalgo',
        'jalisco': 'Jalisco',
        'mexico': 'México',
        'michoacan': 'Michoacán',
        'monterrey nuevo leon': 'Monterrey Nuevo León',
        'morelos': 'Morelos',
        'nayarit': 'Nayarit',
        'nuevo leon': 'Nuevo León',
        'oaxaca': 'Oaxaca',
        'puebla': 'Puebla',
        'queretaro': 'Querétaro',
        'quintana roo': 'Quintana Roo',
        'san luis potosi': 'San Luis Potosí',
        'sinaloa': 'Sinaloa',
        'sonora': 'Sonora',
        'tabasco': 'Tabasco',
        'tamaulipas': 'Tamaulipas',
        'tlaxcala': 'Tlaxcala',
        'veracruz': 'Veracruz',
        'yucatan': 'Yucatán',
        'zacatecas': 'Zacatecas',
        'cuautitlan izcalli': 'Cuautitlán Izcalli',
    };

    function displayStateName(raw) {
        return stateDisplayNames[raw.toLowerCase()] || raw;
    }

    function renderStateOpts(q) {
        q = q.trim().toLowerCase();
        const qNorm = normalizeStr(q);
        const filtered = stateOptions.filter(o => {
            const code = o.value.toLowerCase();
            const rawDesc = o.description.toLowerCase();
            const prettyDesc = (stateDisplayNames[rawDesc] || rawDesc).toLowerCase();
            return code.includes(q) || rawDesc.includes(qNorm) || normalizeStr(prettyDesc).includes(qNorm) || prettyDesc.includes(q);
        });

        if (!filtered.length) {
            stateOptionsList.innerHTML = '<div class="state-opt-empty">Sin resultados</div>';
            return;
        }

        stateOptionsList.innerHTML = filtered.map(o =>
            `<div class="state-opt${selectedStateVal === o.value ? ' is-selected' : ''}" data-value="${escHtml(o.value)}">
                <span class="state-code">${escHtml(o.value)}</span>
                <span>${escHtml(displayStateName(o.description))}</span>
            </div>`
        ).join('');

        stateOptionsList.querySelectorAll('.state-opt').forEach(item => {
            item.addEventListener('click', function () {
                selectedStateVal = this.dataset.value;
                stateOptionsList.querySelectorAll('.state-opt').forEach(i => i.classList.remove('is-selected'));
                this.classList.add('is-selected');
                stateEditApply.disabled = false;
            });
        });
    }

    function applyStateEdit() {
        if (!selectedStateVal || !editingCell) return;

        const scope  = document.querySelector('input[name="stateScope"]:checked').value;
        const newVal = selectedStateVal;
        const colKey = editingCell.colKey;

        let targetRows = [];
        if (scope === 'single') {
            targetRows = [editingCell.td.closest('tr')];
        } else if (scope === 'visible') {
            tableBody.querySelectorAll('tr[data-idx]').forEach(tr => {
                if (tr.style.display !== 'none') targetRows.push(tr);
            });
        } else { // selected
            tableBody.querySelectorAll('tr[data-idx]').forEach(tr => {
                const cb = tr.querySelector('.row-check');
                if (cb && cb.checked && tr.style.display !== 'none') targetRows.push(tr);
            });
        }

        const batch = [];
        targetRows.forEach(tr => {
            const idx  = parseInt(tr.dataset.idx);
            const td   = tr.querySelector(`td[data-colkey="${colKey}"]`);
            if (!td) return;
            const span   = td.querySelector('.cell-value');
            const oldVal = span ? span.textContent : (td.dataset.val || '');
            if (oldVal === newVal) return; // sin cambio, omitir

            const origKey = `${idx}_${colKey}`;
            if (!(origKey in originalValues)) originalValues[origKey] = oldVal;

            batch.push({ rowIdx: idx, colKey, oldVal, newVal });
            setCellValue(idx, colKey, newVal);
        });

        if (batch.length > 0) {
            undoStack.push(batch);
            redoStack = [];
            rebuildCellOverrides();
            batch.forEach(({ rowIdx, colKey: ck }) => updateCellVisual(rowIdx, ck));
            updateUndoRedoBtns();
        }

        // Re-validate zip flags for affected rows after state change
        if (batch.length > 0) {
            batch.forEach(({ rowIdx }) => revalidateZipFlag(rowIdx));
        }

        stateEditModal.classList.remove('visible');
    }

    // ── Zip re-validation after state edit ──────────────────────────────────
    // Build a lookup: normalized state description → acronym (mirrors backend)
    const stateDescToAcronym = {};
    const stateAcronymToDescs = {};
    stateOptions.forEach(o => {
        const normDesc = normalizeStr(o.description);
        stateDescToAcronym[normDesc] = o.value.toUpperCase();
        const normAcr = o.value.toUpperCase();
        if (!stateAcronymToDescs[normAcr]) stateAcronymToDescs[normAcr] = [];
        stateAcronymToDescs[normAcr].push(normDesc);
    });

    function normalizeStr(str) {
        return str.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
    }

    function revalidateZipFlag(rowIdx) {
        const tr = tableBody.querySelector(`tr[data-idx="${rowIdx}"]`);
        if (!tr) return;
        const tdZip   = tr.querySelector('td[data-colkey="53"]');
        const tdState = tr.querySelector('td[data-colkey="52"]');
        if (!tdZip || !tdState) return;

        const zi = zipInfo[rowIdx];
        const currentFlag = tdZip.dataset.zipflag;

        // Only re-evaluate if we have zip info (not 'not_found' or 'empty')
        if (!zi || !(zi.estados || []).length) return;

        const stateVal = (tdState.querySelector('.cell-value')?.textContent || tdState.dataset.val || '').trim().toUpperCase();
        const normalizedState = normalizeStr(stateVal);
        // Expand acronym to all possible descriptions
        const expandedNames = stateAcronymToDescs[stateVal] || [normalizedState];

        let match = false;
        (zi.estados || []).forEach(e => {
            const ne = normalizeStr(e);
            if (ne === normalizedState || expandedNames.includes(ne)) match = true;
        });

        const newFlag = match ? 'ok' : 'mismatch_state';
        if (newFlag === currentFlag) return; // no change

        // Update flag
        zipFlags[rowIdx] = newFlag;
        tdZip.dataset.zipflag = newFlag;

        // Update visual: remove old classes/badges, add new ones
        tdZip.classList.remove('zip-mismatch-state', 'zip-not-found');
        const oldBadge = tdZip.querySelector('.zip-flag-badge');
        if (oldBadge) oldBadge.remove();

        if (newFlag === 'mismatch_state') {
            tdZip.classList.add('zip-mismatch-state');
            const badge = document.createElement('span');
            badge.className = 'zip-flag-badge badge-zip-mismatch';
            badge.textContent = 'Edo?';
            const cellVal = tdZip.querySelector('.cell-value');
            if (cellVal) cellVal.after(badge);
        }

        // Tooltip is floating and regenerates on hover — no DOM update needed here
    }

    // ── City edit modal ───────────────────────────────────────────────────────
    const cityEditModal   = document.getElementById('cityEditModal');
    const cityTextInput   = document.getElementById('cityTextInput');
    const cityChipsWrapper= document.getElementById('cityChipsWrapper');
    const cityEditApply   = document.getElementById('cityEditApply');
    const cityEditCancel  = document.getElementById('cityEditCancel');

    cityEditCancel.addEventListener('click', () => cityEditModal.classList.remove('visible'));
    cityEditModal.addEventListener('click', e => { if (e.target === cityEditModal) cityEditModal.classList.remove('visible'); });

    cityTextInput.addEventListener('input', function () {
        selectedCityVal = this.value.trim() || null;
        cityEditApply.disabled = !selectedCityVal;
        cityChipsWrapper.querySelectorAll('.city-chip').forEach(c => c.classList.remove('is-selected'));
    });

    cityEditApply.addEventListener('click', applyCityEdit);

    function openCityEdit(td) {
        const tr     = td.closest('tr');
        const rowIdx = parseInt(tr.dataset.idx);
        const curVal = td.dataset.val || '';
        const opts   = td.dataset.opts ? JSON.parse(td.dataset.opts) : [];

        editingCell      = { rowIdx, colKey: 51, ci: parseInt(td.dataset.col), td };
        selectedCityVal  = null;
        cityTextInput.value = '';
        cityEditApply.disabled = true;

        document.getElementById('cityCurrentVal').textContent = curVal || '(vacío)';

        // Chips de opciones para casos ambiguos
        if (opts.length) {
            cityChipsWrapper.style.display = 'flex';
            cityChipsWrapper.innerHTML = opts.map(c =>
                `<div class="city-chip" data-city="${escHtml(c)}">${escHtml(c)}</div>`
            ).join('');
            cityChipsWrapper.querySelectorAll('.city-chip').forEach(chip => {
                chip.addEventListener('click', function () {
                    selectedCityVal = this.dataset.city;
                    cityTextInput.value = selectedCityVal;
                    cityChipsWrapper.querySelectorAll('.city-chip').forEach(c => c.classList.remove('is-selected'));
                    this.classList.add('is-selected');
                    cityEditApply.disabled = false;
                });
            });
        } else {
            cityChipsWrapper.style.display = 'none';
            cityChipsWrapper.innerHTML = '';
        }

        cityEditModal.classList.add('visible');
        setTimeout(() => cityTextInput.focus(), 50);
    }

    function applyCityEdit() {
        if (!selectedCityVal || !editingCell) return;

        const scope  = document.querySelector('input[name="cityScope"]:checked').value;
        const newVal = selectedCityVal;
        const colKey = 51;

        let targetRows = [];
        if (scope === 'single') {
            targetRows = [editingCell.td.closest('tr')];
        } else if (scope === 'visible') {
            tableBody.querySelectorAll('tr[data-idx]').forEach(tr => {
                if (tr.style.display !== 'none') targetRows.push(tr);
            });
        } else {
            tableBody.querySelectorAll('tr[data-idx]').forEach(tr => {
                const cb = tr.querySelector('.row-check');
                if (cb && cb.checked && tr.style.display !== 'none') targetRows.push(tr);
            });
        }

        const batch = [];
        targetRows.forEach(tr => {
            const idx  = parseInt(tr.dataset.idx);
            const td   = tr.querySelector('td[data-colkey="51"]');
            if (!td) return;
            const span   = td.querySelector('.cell-value');
            const oldVal = span ? span.textContent : (td.dataset.val || '');
            if (oldVal === newVal) return;

            const origKey = `${idx}_${colKey}`;
            if (!(origKey in originalValues)) originalValues[origKey] = oldVal;

            batch.push({ rowIdx: idx, colKey, oldVal, newVal });
            setCellValue(idx, colKey, newVal);
        });

        if (batch.length > 0) {
            undoStack.push(batch);
            redoStack = [];
            rebuildCellOverrides();
            batch.forEach(({ rowIdx, colKey: ck }) => updateCellVisual(rowIdx, ck));
            updateUndoRedoBtns();
        }

        cityEditModal.classList.remove('visible');
    }

    // ── Zip edit modal ──────────────────────────────────────────────────────
    const zipEditModal    = document.getElementById('zipEditModal');
    const zipSearchInput  = document.getElementById('zipSearchInput');
    const zipResultsList  = document.getElementById('zipResultsList');
    const zipEditApply    = document.getElementById('zipEditApply');
    const zipEditCancel   = document.getElementById('zipEditCancel');
    const zipSearchSpinner= document.getElementById('zipSearchSpinner');
    let zipSearchTimer    = null;

    zipEditCancel.addEventListener('click', () => zipEditModal.classList.remove('visible'));
    zipEditModal.addEventListener('click', e => { if (e.target === zipEditModal) zipEditModal.classList.remove('visible'); });

    zipSearchInput.addEventListener('input', function () {
        clearTimeout(zipSearchTimer);
        const q = this.value.trim();
        if (q.length < 2) { zipResultsList.innerHTML = '<div class="zip-result-empty">Escribe al menos 2 caracteres…</div>'; return; }
        zipSearchSpinner.classList.add('visible');
        zipSearchTimer = setTimeout(() => fetchZipSearch(q), 300);
    });

    zipEditApply.addEventListener('click', applyZipEdit);

    function openZipEdit(td) {
        const tr     = td.closest('tr');
        const rowIdx = parseInt(tr.dataset.idx);
        const curVal = td.dataset.val || '';
        const zi     = zipInfo[rowIdx] || null;

        editingCell     = { rowIdx, colKey: 53, ci: parseInt(td.dataset.col), td };
        selectedZipVal  = null;
        zipSearchInput.value = '';
        zipEditApply.disabled = true;

        document.getElementById('zipCurrentVal').textContent = curVal || '(vacío)';

        // Show current zip info if available
        const infoDiv = document.getElementById('zipCurrentInfo');
        if (zi && (zi.estados || []).length > 0) {
            const colonias = zi.asentamientos || [];
            const coloniasStr = colonias.length <= 3
                ? colonias.join(', ')
                : colonias.slice(0, 3).join(', ') + ` (+${colonias.length - 3} más)`;
            let infoHtml = `<strong>Estado:</strong> ${escHtml((zi.estados||[]).join(', '))} · <strong>Ciudad:</strong> ${escHtml((zi.ciudades||[]).join(', '))} · <strong>Municipio:</strong> ${escHtml((zi.municipios||[]).join(', '))}`;
            if (coloniasStr) infoHtml += ` · <strong>Colonia:</strong> ${escHtml(coloniasStr)}`;
            infoDiv.innerHTML = infoHtml;
        } else {
            infoDiv.innerHTML = '';
        }

        zipResultsList.innerHTML = '<div class="zip-result-empty">Busca por CP, ciudad, colonia o municipio…</div>';

        // If current value exists, pre-load its results
        if (curVal.length >= 2) {
            zipSearchInput.value = curVal;
            fetchZipSearch(curVal);
        }

        zipEditModal.classList.add('visible');
        setTimeout(() => zipSearchInput.focus(), 50);
    }

    async function fetchZipSearch(q) {
        try {
            const resp = await fetch(`{{ route('billing-block.zip-search') }}?q=${encodeURIComponent(q)}`, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            });
            if (resp.status === 401 || resp.redirected) {
                zipResultsList.innerHTML = '<div class="zip-result-empty">Sesión expirada — recarga la página</div>';
                return;
            }
            if (!resp.ok) {
                zipResultsList.innerHTML = '<div class="zip-result-empty">Error del servidor (' + resp.status + ')</div>';
                return;
            }
            const data = await resp.json();
            renderZipResults(data);
        } catch (err) {
            zipResultsList.innerHTML = '<div class="zip-result-empty">Error al buscar</div>';
        } finally {
            zipSearchSpinner.classList.remove('visible');
        }
    }

    function renderZipResults(results) {
        if (!results.length) {
            zipResultsList.innerHTML = '<div class="zip-result-empty">Sin resultados</div>';
            return;
        }

        // Agrupar por CP
        const grouped = {};
        results.forEach(r => {
            if (!grouped[r.codigo_postal]) {
                grouped[r.codigo_postal] = { estado: r.estado, ciudad: r.ciudad, municipio: r.municipio, asentamientos: [] };
            }
            grouped[r.codigo_postal].asentamientos.push(`${r.asentamiento} (${r.tipo_de_asentamiento})`);
        });

        let html = '';
        for (const [cp, info] of Object.entries(grouped)) {
            const asentStr = info.asentamientos.slice(0, 5).join(', ') + (info.asentamientos.length > 5 ? ` (+${info.asentamientos.length - 5} más)` : '');
            const asentData = escHtml(JSON.stringify(info.asentamientos.slice(0, 10)));
            html += `<div class="zip-result-item${selectedZipVal === cp ? ' is-selected' : ''}" data-cp="${escHtml(cp)}" data-estado="${escHtml(info.estado)}" data-ciudad="${escHtml(info.ciudad)}" data-municipio="${escHtml(info.municipio)}" data-asentamientos="${asentData}">
                <div><span class="zip-result-cp">${escHtml(cp)}</span> — ${escHtml(info.estado)}, ${escHtml(info.ciudad)}, ${escHtml(info.municipio)}</div>
                <div class="zip-result-detail"><i class="fa-solid fa-map-pin" style="font-size:0.6rem;color:#9CA3AF;margin-right:2px;"></i>${escHtml(asentStr)}</div>
            </div>`;
        }

        zipResultsList.innerHTML = html;

        zipResultsList.querySelectorAll('.zip-result-item').forEach(item => {
            item.addEventListener('click', function () {
                selectedZipVal = this.dataset.cp;
                zipResultsList.querySelectorAll('.zip-result-item').forEach(i => i.classList.remove('is-selected'));
                this.classList.add('is-selected');
                zipEditApply.disabled = false;
            });
        });
    }

    function applyZipEdit() {
        if (!selectedZipVal || !editingCell) return;

        const scope  = document.querySelector('input[name="zipScope"]:checked').value;
        const newVal = selectedZipVal;
        const colKey = 53;

        let targetRows = [];
        if (scope === 'single') {
            targetRows = [editingCell.td.closest('tr')];
        } else if (scope === 'visible') {
            tableBody.querySelectorAll('tr[data-idx]').forEach(tr => {
                if (tr.style.display !== 'none') targetRows.push(tr);
            });
        } else {
            tableBody.querySelectorAll('tr[data-idx]').forEach(tr => {
                const cb = tr.querySelector('.row-check');
                if (cb && cb.checked && tr.style.display !== 'none') targetRows.push(tr);
            });
        }

        const batch = [];
        targetRows.forEach(tr => {
            const idx  = parseInt(tr.dataset.idx);
            const td   = tr.querySelector('td[data-colkey="53"]');
            if (!td) return;
            const span   = td.querySelector('.cell-value');
            const oldVal = span ? span.textContent : (td.dataset.val || '');
            if (oldVal === newVal) return;

            const origKey = `${idx}_${colKey}`;
            if (!(origKey in originalValues)) originalValues[origKey] = oldVal;

            batch.push({ rowIdx: idx, colKey, oldVal, newVal });
            setCellValue(idx, colKey, newVal);

            // Update the zip info from the selected result
            const selectedItem = zipResultsList.querySelector('.zip-result-item.is-selected');
            if (selectedItem) {
                const asentamientos = selectedItem.dataset.asentamientos ? JSON.parse(selectedItem.dataset.asentamientos) : [];
                zipInfo[idx] = {
                    estados:       [selectedItem.dataset.estado],
                    ciudades:      [selectedItem.dataset.ciudad],
                    municipios:    [selectedItem.dataset.municipio],
                    asentamientos: asentamientos,
                };

                // Clear old flags first, then re-validate against current state
                td.classList.remove('zip-mismatch-state', 'zip-not-found');
                const oldBadge = td.querySelector('.zip-flag-badge');
                if (oldBadge) oldBadge.remove();
                td.dataset.zipflag = 'ok';
                zipFlags[idx] = 'ok';
                // Re-validate: compare new ZIP's estados against the row's state
                revalidateZipFlag(idx);
            }
        });

        if (batch.length > 0) {
            undoStack.push(batch);
            redoStack = [];
            rebuildCellOverrides();
            batch.forEach(({ rowIdx, colKey: ck }) => updateCellVisual(rowIdx, ck));
            updateUndoRedoBtns();
        }

        zipEditModal.classList.remove('visible');
    }

    // ── Undo / Redo ──────────────────────────────────────────────────────────
    document.getElementById('btnUndo').addEventListener('click', function () {
        if (!undoStack.length) return;
        const batch = undoStack.pop();
        batch.forEach(({ rowIdx, colKey, oldVal }) => setCellValue(rowIdx, colKey, oldVal));
        redoStack.push(batch);
        rebuildCellOverrides();
        batch.forEach(({ rowIdx, colKey }) => updateCellVisual(rowIdx, colKey));
        // Re-validate zip if state or zip was changed
        batch.forEach(({ rowIdx, colKey }) => { if (colKey === 52 || colKey === 53) revalidateZipFlag(rowIdx); });
        updateUndoRedoBtns();
    });

    document.getElementById('btnRedo').addEventListener('click', function () {
        if (!redoStack.length) return;
        const batch = redoStack.pop();
        batch.forEach(({ rowIdx, colKey, newVal }) => setCellValue(rowIdx, colKey, newVal));
        undoStack.push(batch);
        rebuildCellOverrides();
        batch.forEach(({ rowIdx, colKey }) => updateCellVisual(rowIdx, colKey));
        // Re-validate zip if state or zip was changed
        batch.forEach(({ rowIdx, colKey }) => { if (colKey === 52 || colKey === 53) revalidateZipFlag(rowIdx); });
        updateUndoRedoBtns();
    });

    function setCellValue(rowIdx, colKey, val) {
        const tr = tableBody.querySelector(`tr[data-idx="${rowIdx}"]`);
        if (!tr) return;
        const td = tr.querySelector(`td[data-colkey="${colKey}"]`);
        if (!td) return;
        // State (52) se guarda en mayúsculas para filtros; City (51) conserva capitalización
        td.dataset.val = colKey === 52 ? val.toUpperCase() : val;
        const span = td.querySelector('.cell-value');
        if (span) span.textContent = val;
    }

    function updateCellVisual(rowIdx, colKey) {
        const origVal = originalValues[`${rowIdx}_${colKey}`];
        const tr = tableBody.querySelector(`tr[data-idx="${rowIdx}"]`);
        if (!tr) return;
        const td = tr.querySelector(`td[data-colkey="${colKey}"]`);
        if (!td) return;
        const span    = td.querySelector('.cell-value');
        const curVal  = span ? span.textContent : '';
        const changed = origVal !== undefined && curVal !== origVal;
        td.classList.toggle('cell-modified', changed);
        if (span) span.classList.toggle('is-modified', changed);
    }

    // Builds the inner HTML for a zip tooltip (reusable for render + edit)
    function buildZipTooltipInner(zi, zf) {
        let html = '';
        html += `<div class="zip-tt-row"><span class="zip-tt-label">Estado: </span><span class="zip-tt-val">${escHtml((zi.estados||[]).join(', '))}</span></div>`;
        html += `<div class="zip-tt-row"><span class="zip-tt-label">Ciudad: </span><span class="zip-tt-val">${escHtml((zi.ciudades||[]).join(', '))}</span></div>`;
        html += `<div class="zip-tt-row"><span class="zip-tt-label">Municipio: </span><span class="zip-tt-val">${escHtml((zi.municipios||[]).join(', '))}</span></div>`;
        const colonias = zi.asentamientos || [];
        if (colonias.length > 0) {
            const preview = colonias.slice(0, 3).join(', ');
            const extra = colonias.length - 3;
            html += `<div class="zip-tt-row"><span class="zip-tt-label">Colonia: </span><span class="zip-tt-val">${escHtml(preview)}`;
            if (extra > 0) {
                html += ` <span class="zip-tt-expand" data-action="expand-colonias">(+${extra} más)</span>`;
            }
            html += `</span></div>`;
            if (extra > 0) {
                html += '<div class="zip-tt-all-colonias">';
                colonias.forEach(c => { html += `<div class="zip-tt-colonia-item">• ${escHtml(c)}</div>`; });
                html += '</div>';
            }
        }
        if (zf && zf.startsWith('mismatch')) {
            html += '<div class="zip-tt-warn"><i class="fa-solid fa-triangle-exclamation"></i> Posible incidencia con datos de la fila</div>';
        }
        return html;
    }

    function rebuildCellOverrides() {
        cellOverrides = {};
        Object.entries(originalValues).forEach(([key, origVal]) => {
            const [rowIdx, colKey] = key.split('_').map(Number);
            const tr = tableBody.querySelector(`tr[data-idx="${rowIdx}"]`);
            if (!tr) return;
            const td = tr.querySelector(`td[data-colkey="${colKey}"]`);
            if (!td) return;
            const span   = td.querySelector('.cell-value');
            const curVal = span ? span.textContent : '';
            if (curVal !== origVal) {
                if (!cellOverrides[rowIdx]) cellOverrides[rowIdx] = {};
                cellOverrides[rowIdx][colKey] = curVal;
            }
        });
    }

    function updateUndoRedoBtns() {
        const undoBtn = document.getElementById('btnUndo');
        const redoBtn = document.getElementById('btnRedo');
        undoBtn.classList.toggle('visible', undoStack.length > 0);
        redoBtn.classList.toggle('visible', redoStack.length > 0);
        undoBtn.title = undoStack.length > 0
            ? `Deshacer (${undoStack.length} acción${undoStack.length !== 1 ? 'es' : ''})`
            : '';
        redoBtn.title = redoStack.length > 0
            ? `Rehacer (${redoStack.length} acción${redoStack.length !== 1 ? 'es' : ''})`
            : '';
    }

    // ── Helpers ─────────────────────────────────────────────────────────────
    function updateSelectedCount() {
        const n = document.querySelectorAll('.row-check:checked').length;
        selectedCount.textContent = n;
        btnExport.disabled = n === 0;
    }

    function showError(msg) {
        uploadError.textContent = msg;
        uploadError.classList.add('visible');
    }

    function hideError() {
        uploadError.classList.remove('visible');
    }

    function escHtml(str) {
        return str.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    function formatCurrency(val) {
        const num = parseFloat(val);
        if (isNaN(num)) return escHtml(String(val));
        return new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' }).format(num);
    }
})();
</script>
@endpush
