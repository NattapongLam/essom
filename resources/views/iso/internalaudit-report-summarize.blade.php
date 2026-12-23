@extends('layouts.main')

@section('content')
<link href="{{ asset('assets/plugins/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />

<style>
    /* Custom Indigo Modern Theme */
    :root {
        --indigo-primary: #4f46e5;
        --indigo-hover: #4338ca;
        --indigo-light: #e0e7ff;
        --text-dark: #1e1b4b;
        --border-radius-custom: 12px;
    }

    .custom-card {
        border: none;
        border-radius: var(--border-radius-custom);
        box-shadow: 0 10px 25px -5px rgba(79, 70, 229, 0.1), 0 8px 10px -6px rgba(79, 70, 229, 0.1);
        background: #ffffff;
        overflow: hidden;
    }

    .custom-card-header {
        background: linear-gradient(135deg, #6366f1, var(--indigo-primary));
        color: #ffffff;
        padding: 1.5rem;
        border-bottom: none;
    }

    .custom-card-header h5 {
        font-weight: 600;
        letter-spacing: 0.5px;
        margin-bottom: 0.25rem;
    }

    /* Filter Form Styling */
    .filter-label {
        display: block;
        margin-bottom: 0.25rem;
        font-size: 0.8rem;
        opacity: 0.9;
    }

    .filter-select {
        border-radius: 8px;
        border: none;
        height: 38px;
        font-size: 0.875rem;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
    }

    .btn-filter-search {
        background-color: #ffffff;
        color: var(--indigo-primary) !important;
        font-weight: 600;
        border-radius: 8px;
        height: 38px;
        padding: 0 1.25rem;
        border: none;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        transition: all 0.2s ease;
    }

    .btn-filter-search:hover {
        background-color: var(--indigo-light);
        transform: translateY(-1px);
    }

    .btn-filter-reset {
        background-color: rgba(255, 255, 255, 0.18);
        color: #ffffff !important;
        font-weight: 500;
        border-radius: 8px;
        height: 38px;
        padding: 0 1rem;
        border: 1px solid rgba(255, 255, 255, 0.35);
        display: inline-flex;
        align-items: center;
        text-decoration: none !important;
        transition: all 0.2s ease;
    }

    .btn-filter-reset:hover {
        background-color: rgba(255, 255, 255, 0.28);
    }

    /* Custom Tabs Styling */
    .nav-tabs-custom {
        border-bottom: 2px solid #e2e8f0;
        flex-wrap: wrap;
    }

    .nav-tabs-custom .nav-link {
        border: none;
        color: #64748b;
        font-weight: 600;
        font-size: 0.9rem;
        padding: 0.75rem 1.1rem;
        position: relative;
        transition: all 0.2s ease;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }

    .nav-tabs-custom .nav-link:hover {
        color: var(--indigo-primary);
        border: none;
    }

    .nav-tabs-custom .nav-link.active {
        color: var(--indigo-primary);
        background: transparent;
        border: none;
    }

    .nav-tabs-custom .nav-link.active::after {
        content: "";
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 100%;
        height: 3px;
        background-color: var(--indigo-primary);
        border-radius: 3px 3px 0 0;
    }

    .tab-count-badge {
        background-color: #e2e8f0;
        color: #475569;
        font-size: 0.72rem;
        font-weight: 600;
        padding: 0.15rem 0.5rem;
        border-radius: 999px;
    }

    .nav-tabs-custom .nav-link.active .tab-count-badge {
        background-color: var(--indigo-light);
        color: var(--indigo-primary);
    }

    /* Table Styling */
    .modern-table {
        border-collapse: separate;
        border-spacing: 0;
        width: 100%;
    }

    .modern-table thead th {
        background-color: #f8fafc !important;
        color: #64748b;
        font-weight: 600;
        font-size: 0.825rem;
        letter-spacing: 0.5px;
        padding: 1rem 0.5rem !important;
        border-bottom: 2px solid #e2e8f0 !important;
        border-top: none !important;
        white-space: nowrap;
    }

    .sortable-header {
        cursor: pointer;
        user-select: none;
    }

    .sortable-header:hover {
        color: var(--indigo-primary) !important;
    }

    .sort-indicator {
        font-size: 0.75rem;
        margin-left: 0.25rem;
        color: var(--indigo-primary);
    }

    .modern-table tbody tr {
        transition: background-color 0.2s ease;
    }

    .modern-table tbody tr:hover {
        background-color: #f1f5f9;
    }

    .modern-table tbody td {
        padding: 0.85rem 0.5rem !important;
        vertical-align: middle !important;
        color: var(--text-dark);
        font-weight: 500;
        font-size: 0.85rem;
        border-bottom: 1px solid #e2e8f0 !important;
    }

    .print-only-header {
        display: none;
    }

    /* Print Styling (จบใน View เดียว) */
    @media print {
        @page {
            size: A4 landscape;
            margin: 10mm;
        }

        .navbar,
        .sidebar,
        .left-side-bar,
        .vertical-menu,
        #sidebar-menu,
        header,
        footer,
        .page-title-box,
        .card-header,
        .nav-tabs-custom,
        .tab-toolbar,
        .no-print,
        .dataTables_length,
        .dataTables_filter,
        .dataTables_info,
        .dataTables_paginate,
        .dt-buttons {
            display: none !important;
        }

        .main-content,
        .page-content,
        .container-fluid,
        .row,
        .col-12,
        .card,
        .card-body,
        .tab-content {
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            box-shadow: none !important;
            width: 100% !important;
            max-width: 100% !important;
            background: #ffffff !important;
        }

        body.printing-single-tab #auditTabContent .tab-pane {
            display: none !important;
        }

        body.printing-single-tab #auditTabContent .tab-pane.print-target {
            display: block !important;
            opacity: 1 !important;
        }

        .print-target .print-only-header {
            display: block !important;
            text-align: center;
            margin-bottom: 12px;
            color: #000000;
        }

        .print-target .print-meta {
            display: flex;
            justify-content: space-between;
            font-size: 11pt;
            font-weight: 600;
            margin-top: 8px;
            margin-bottom: 8px;
            text-align: left;
        }

        .print-target .table-responsive {
            overflow: visible !important;
        }

        .print-target table.modern-table {
            border-collapse: collapse !important;
            width: 100% !important;
        }

        .print-target table.modern-table thead th,
        .print-target table.modern-table tbody td {
            border: 1px solid #000000 !important;
            color: #000000 !important;
            background: #ffffff !important;
            white-space: normal !important;
            word-break: break-word;
            font-size: 10.5pt !important;
            padding: 6px !important;
            vertical-align: top !important;
        }

        .print-target table.modern-table thead th {
            background: #f1f5f9 !important;
            text-align: center !important;
        }

        .print-target table.modern-table thead {
            display: table-header-group;
        }

        .print-target table.modern-table tr {
            page-break-inside: avoid;
        }
    }
</style>

@php
    $agencies = [
        ['id' => 'round-1', 'tab_id' => 'round1-tab', 'label' => 'การศึกษาต่างประเทศ', 'data' => $hd1],
        ['id' => 'round-2', 'tab_id' => 'round2-tab', 'label' => 'การศึกษาในประเทศ', 'data' => $hd2],
        ['id' => 'round-3', 'tab_id' => 'round3-tab', 'label' => 'สโตร์', 'data' => $hd3],
        ['id' => 'round-4', 'tab_id' => 'round4-tab', 'label' => 'บริหารสำนักงาน', 'data' => $hd4],
        ['id' => 'round-5', 'tab_id' => 'round5-tab', 'label' => 'อุตสาหกรรม', 'data' => $hd5],
        ['id' => 'round-6', 'tab_id' => 'round6-tab', 'label' => 'บริหารโรงงาน', 'data' => $hd6],
        ['id' => 'round-7', 'tab_id' => 'round7-tab', 'label' => 'บริหารการผลิต', 'data' => $hd7],
        ['id' => 'round-8', 'tab_id' => 'round8-tab', 'label' => 'กระบวนการผลิต', 'data' => $hd8],
    ];

    $roundText = 'ทั้งหมด';
    if ((string)($selectedRound ?? '') === '1') {
        $roundText = 'ครั้งที่ 1 (ม.ค. - มิ.ย.)';
    } elseif ((string)($selectedRound ?? '') === '2') {
        $roundText = 'ครั้งที่ 2 (ก.ค. - ธ.ค.)';
    }
@endphp

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card custom-card">
                <div class="card-header custom-card-header">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                        <div class="text-center text-md-left mb-3 mb-md-0">
                            <h5 class="m-0">ESSOM CO.,LTD</h5>
                            <h5 class="m-0 font-weight-normal" style="font-size: 1.1rem; opacity: 0.9;">
                                สรุปรายงานการตรวจสอบภายใน
                            </h5>
                        </div>

                        <form id="auditFilterForm" method="GET" action="{{ route('internalaudit-reports.lists') }}"
                              class="d-flex flex-wrap align-items-end justify-content-center justify-content-md-end"
                              style="gap: 0.75rem;">
                            <div>
                                <label for="audit_year" class="filter-label">ปี (Year)</label>
                                <select name="audit_year" id="audit_year" class="form-control form-select filter-select" style="min-width: 115px;">
                                    <option value="" {{ empty($selectedYear) ? 'selected' : '' }}>ทั้งหมด</option>
                                    @foreach ($years as $year)
                                        <option value="{{ $year }}" {{ (string)$selectedYear === (string)$year ? 'selected' : '' }}>
                                            {{ $year }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="audit_round" class="filter-label">ครั้งที่ (Round)</label>
                                <select name="audit_round" id="audit_round" class="form-control form-select filter-select" style="min-width: 170px;">
                                    <option value="" {{ empty($selectedRound) ? 'selected' : '' }}>ทั้งหมด</option>
                                    <option value="1" {{ (string)$selectedRound === '1' ? 'selected' : '' }}>ครั้งที่ 1 (ม.ค. - มิ.ย.)</option>
                                    <option value="2" {{ (string)$selectedRound === '2' ? 'selected' : '' }}>ครั้งที่ 2 (ก.ค. - ธ.ค.)</option>
                                </select>
                            </div>

                            <div class="d-flex" style="gap: 0.5rem;">
                                <button type="submit" class="btn btn-filter-search">ค้นหา</button>
                                <a href="{{ route('internalaudit-reports.lists') }}" class="btn-filter-reset">ล้างค่า</a>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card-body p-4">
                    <!-- Nav tabs -->
                    <ul class="nav nav-tabs nav-tabs-custom justify-content-center" id="auditTab" role="tablist">
                        @foreach ($agencies as $agency)
                            <li class="nav-item" role="presentation">
                                <a class="nav-link {{ $loop->first ? 'active' : '' }}"
                                   id="{{ $agency['tab_id'] }}"
                                   data-bs-toggle="tab"
                                   data-toggle="tab"
                                   href="#{{ $agency['id'] }}"
                                   role="tab"
                                   aria-controls="{{ $agency['id'] }}"
                                   aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                                    <span>{{ $agency['label'] }}</span>
                                    <span class="tab-count-badge">{{ $agency['data']->count() }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>

                    <!-- Tab panes -->
                    <div class="tab-content pt-4" id="auditTabContent">
                        @foreach ($agencies as $agency)
                            @php
                                $conclusionOptions = $agency['data']
                                    ->pluck('conclusion')
                                    ->filter(fn ($v) => !is_null($v) && trim((string)$v) !== '')
                                    ->map(fn ($v) => trim((string)$v))
                                    ->unique()
                                    ->sort()
                                    ->values();
                            @endphp

                            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                                 id="{{ $agency['id'] }}"
                                 role="tabpanel"
                                 aria-labelledby="{{ $agency['tab_id'] }}"
                                 data-agency="{{ $agency['label'] }}">

                                <!-- หัวกระดาษสำหรับตอนสั่งพิมพ์เท่านั้น -->
                                <div class="print-only-header">
                                    <h4 style="margin: 0;">ESSOM CO.,LTD</h4>
                                    <div style="font-size: 13pt;">INTERNAL AUDIT REPORT (สรุปรายงานการตรวจสอบภายใน) — F9200.2</div>
                                    <div class="print-meta">
                                        <span>หน่วยงาน: {{ $agency['label'] }}</span>
                                        <span>ปี: {{ !empty($selectedYear) ? $selectedYear : 'ทั้งหมด' }} | ครั้งที่: {{ $roundText }}</span>
                                        <span>วันที่พิมพ์: <span class="print-timestamp"></span></span>
                                    </div>
                                </div>

                                <!-- แถบเครื่องมือบนหน้าจอ (ซ่อนตอนพิมพ์) -->
                                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 tab-toolbar" style="gap: 0.75rem;">
                                    <h6 class="m-0 font-weight-bold" style="color: var(--text-dark);">
                                        {{ $agency['label'] }} (<span class="visible-row-count">{{ $agency['data']->count() }}</span> รายการ)
                                    </h6>

                                    <div class="d-flex flex-wrap align-items-center" style="gap: 0.5rem;">
                                        <select class="form-control form-control-sm conclusion-filter"
                                                style="width: auto; min-width: 175px; border-radius: 8px;"
                                                onchange="filterConclusion('{{ $agency['id'] }}', this.value)">
                                            <option value="">Conclusion: ทั้งหมด</option>
                                            @foreach ($conclusionOptions as $conc)
                                                <option value="{{ $conc }}">{{ $conc }}</option>
                                            @endforeach
                                        </select>

                                        <button type="button"
                                                class="btn btn-sm btn-outline-secondary"
                                                style="border-radius: 8px; font-weight: 600;"
                                                onclick="sortConclusion('{{ $agency['id'] }}')">
                                            Sort Conclusion <span class="sort-indicator" id="sort-ind-{{ $agency['id'] }}"></span>
                                        </button>

                                        <button type="button"
                                                class="btn btn-sm btn-success"
                                                style="border-radius: 8px; font-weight: 600;"
                                                onclick="exportAuditTabExcel('{{ $agency['id'] }}')">
                                            Export Excel
                                        </button>

                                        <button type="button"
                                                class="btn btn-sm btn-primary"
                                                style="background-color: var(--indigo-primary); border-color: var(--indigo-primary); border-radius: 8px; font-weight: 600;"
                                                onclick="printAuditTab('{{ $agency['id'] }}')">
                                            พิมพ์เอกสาร
                                        </button>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table modern-table" id="table-{{ $agency['id'] }}">
                                        <thead>
                                            <tr>
                                                <th class="sortable-header" onclick="sortConclusion('{{ $agency['id'] }}')">
                                                    Conclusion <span class="sort-indicator" id="th-sort-{{ $agency['id'] }}"></span>
                                                </th>
                                                <th>Document</th>
                                                <th>Description</th>
                                                <th>Comment by MD or DMD</th>
                                                <th>Auditor</th>
                                                <th>Auditee</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($agency['data'] as $item)
                                                @php
                                                    $conclusionText = trim((string)($item->conclusion ?? ''));
                                                    $actionText = trim((string)($item->action ?? ''));
                                                @endphp
                                                <tr data-conclusion="{{ $conclusionText }}"
                                                    data-action="{{ $actionText }}">
                                                    <td>
                                                        {{ $item->conclusion }}@if(!empty($item->action)) ({{ $item->action }})@endif
                                                    </td>
                                                    <td>{{ $item->document_no }} {{ $item->document_name }}</td>
                                                    <td>
                                                        {{ $item->checklist }}@if(!empty($item->finding))<br>{{ $item->finding }}@endif
                                                    </td>
                                                    <td>{{ $item->comment }}</td>
                                                    <td>{{ $item->auditor_name }}</td>
                                                    <td>{{ $item->auditee_name }}</td>
                                                </tr>
                                            @empty
                                                <tr class="empty-row">
                                                    <td colspan="6" class="text-center text-muted py-4">
                                                        ไม่พบข้อมูลตามเงื่อนไขที่เลือก
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scriptjs')
<script src="{{ asset('assets/plugins/sweetalert2/sweetalert2.min.js') }}"></script>

<script>
    const conclusionSortState = {};

    function activateTabByHash(hash) {
        if (!hash) return;
        const targetLink = document.querySelector('#auditTab a[href="' + hash + '"]');
        const targetPane = document.querySelector(hash);
        if (!targetLink || !targetPane) return;

        document.querySelectorAll('#auditTab a[role="tab"]').forEach(function (item) {
            item.classList.remove('active');
            item.setAttribute('aria-selected', 'false');
        });
        document.querySelectorAll('#auditTabContent .tab-pane').forEach(function (pane) {
            pane.classList.remove('active', 'show');
        });

        targetLink.classList.add('active');
        targetLink.setAttribute('aria-selected', 'true');
        targetPane.classList.add('active', 'show');
    }

    function updateVisibleRowCount(paneId) {
        const pane = document.getElementById(paneId);
        if (!pane) return;
        const tbody = pane.querySelector('tbody');
        if (!tbody) return;

        const dataRows = Array.from(tbody.querySelectorAll('tr:not(.empty-row):not(.filtered-empty-row)'));
        const visibleCount = dataRows.filter(function (row) {
            return row.style.display !== 'none';
        }).length;

        const countEl = pane.querySelector('.visible-row-count');
        if (countEl) {
            countEl.textContent = visibleCount;
        }

        let emptyMsgRow = tbody.querySelector('tr.filtered-empty-row');
        if (dataRows.length > 0 && visibleCount === 0) {
            if (!emptyMsgRow) {
                emptyMsgRow = document.createElement('tr');
                emptyMsgRow.className = 'filtered-empty-row';
                emptyMsgRow.innerHTML = '<td colspan="6" class="text-center text-muted py-4">ไม่พบข้อมูลตาม Conclusion ที่เลือก</td>';
                tbody.appendChild(emptyMsgRow);
            }
        } else if (emptyMsgRow) {
            emptyMsgRow.remove();
        }
    }

    function filterConclusion(paneId, selectedValue) {
        const pane = document.getElementById(paneId);
        if (!pane) return;
        const rows = pane.querySelectorAll('tbody tr:not(.empty-row):not(.filtered-empty-row)');
        const target = (selectedValue || '').trim().toLowerCase();

        rows.forEach(function (row) {
            const val = (row.getAttribute('data-conclusion') || '').trim().toLowerCase();
            row.style.display = (!target || val === target) ? '' : 'none';
        });

        updateVisibleRowCount(paneId);
    }

    // Sort (เรียงลำดับ) ตาม Conclusion แบบ 3 สถานะ: asc -> desc -> เดิม
    function sortConclusion(paneId) {
        const pane = document.getElementById(paneId);
        if (!pane) return;
        const tbody = pane.querySelector('tbody');
        if (!tbody) return;

        const rows = Array.from(tbody.querySelectorAll('tr:not(.empty-row):not(.filtered-empty-row)'));
        if (rows.length <= 1) return;

        rows.forEach(function (row, idx) {
            if (row.getAttribute('data-orig-index') === null) {
                row.setAttribute('data-orig-index', idx);
            }
        });

        const currentDir = conclusionSortState[paneId] || 'none';
        const nextDir = currentDir === 'none' ? 'asc' : (currentDir === 'asc' ? 'desc' : 'none');
        conclusionSortState[paneId] = nextDir;

        rows.sort(function (a, b) {
            if (nextDir === 'none') {
                return Number(a.getAttribute('data-orig-index')) - Number(b.getAttribute('data-orig-index'));
            }
            const cA = (a.getAttribute('data-conclusion') || '').trim();
            const cB = (b.getAttribute('data-conclusion') || '').trim();
            const cmp = cA.localeCompare(cB, 'th', { sensitivity: 'base' });
            if (cmp !== 0) {
                return nextDir === 'asc' ? cmp : -cmp;
            }
            const aA = (a.getAttribute('data-action') || '').trim();
            const aB = (b.getAttribute('data-action') || '').trim();
            return nextDir === 'asc'
                ? aA.localeCompare(aB, 'th', { sensitivity: 'base' })
                : aB.localeCompare(aA, 'th', { sensitivity: 'base' });
        });

        rows.forEach(function (row) {
            tbody.appendChild(row);
        });

        const indicatorText = nextDir === 'asc' ? '▲' : (nextDir === 'desc' ? '▼' : '');
        const btnInd = document.getElementById('sort-ind-' + paneId);
        const thInd = document.getElementById('th-sort-' + paneId);
        if (btnInd) btnInd.textContent = indicatorText;
        if (thInd) thInd.textContent = indicatorText;

        updateVisibleRowCount(paneId);
    }

    function escapeXml(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&apos;');
    }

    function exportAuditTabExcel(paneId) {
        const pane = document.getElementById(paneId);
        if (!pane) return;

        const agency = pane.getAttribute('data-agency') || 'Audit';
        const yearVal = document.getElementById('audit_year')?.value || 'ทั้งหมด';
        const roundVal = document.getElementById('audit_round')?.value || 'ทั้งหมด';
        const table = pane.querySelector('table.modern-table');
        if (!table) return;

        const headers = Array.from(table.querySelectorAll('thead th')).map(function (th) {
            return th.innerText.replace(/[▲▼]/g, '').trim();
        });

        const visibleRows = Array.from(table.querySelectorAll('tbody tr:not(.empty-row):not(.filtered-empty-row)'))
            .filter(function (tr) {
                return tr.style.display !== 'none';
            });

        let rowsXml = '';
        rowsXml += '<Row>';
        headers.forEach(function (h) {
            rowsXml += '<Cell><Data ss:Type="String">' + escapeXml(h) + '</Data></Cell>';
        });
        rowsXml += '</Row>';

        visibleRows.forEach(function (tr) {
            const cells = Array.from(tr.querySelectorAll('td')).map(function (td) {
                return td.innerText.replace(/\r?\n+/g, ' ').trim();
            });
            rowsXml += '<Row>';
            cells.forEach(function (val) {
                rowsXml += '<Cell><Data ss:Type="String">' + escapeXml(val) + '</Data></Cell>';
            });
            rowsXml += '</Row>';
        });

        const workbookXml =
            '<' + '?xml version="1.0" encoding="UTF-8"?>' +
            '<' + '?mso-application progid="Excel.Sheet"?>' +
            '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"' +
            ' xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">' +
            '<Worksheet ss:Name="' + escapeXml(agency.substring(0, 31)) + '">' +
            '<Table>' + rowsXml + '</Table>' +
            '</Worksheet></Workbook>';

        const blob = new Blob([workbookXml], { type: 'application/vnd.ms-excel;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        const safeAgency = agency.replace(/[\\/:*?"<>|]/g, '_');
        a.href = url;
        a.download = 'InternalAudit_' + safeAgency + '_Y' + yearVal + '_R' + roundVal + '.xls';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
    }

    function printAuditTab(paneId) {
        const pane = document.getElementById(paneId);
        if (!pane) return;

        const now = new Date();
        const stamp = now.toLocaleString('th-TH', {
            year: 'numeric',
            month: '2-digit',
            day: '2-digit',
            hour: '2-digit',
            minute: '2-digit'
        });
        pane.querySelectorAll('.print-timestamp').forEach(function (el) {
            el.textContent = stamp;
        });

        document.querySelectorAll('#auditTabContent .tab-pane').forEach(function (el) {
            el.classList.remove('print-target');
        });
        pane.classList.add('print-target');
        document.body.classList.add('printing-single-tab');

        const cleanup = function () {
            document.body.classList.remove('printing-single-tab');
            pane.classList.remove('print-target');
            window.removeEventListener('afterprint', cleanup);
        };

        window.addEventListener('afterprint', cleanup);
        window.print();
        setTimeout(cleanup, 1500);
    }

    document.addEventListener('DOMContentLoaded', function () {
        const tabLinks = document.querySelectorAll('#auditTab a[role="tab"]');
        const filterForm = document.getElementById('auditFilterForm');

        tabLinks.forEach(function (link) {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                const href = this.getAttribute('href');
                activateTabByHash(href);
                if (history.replaceState) {
                    history.replaceState(null, '', href);
                }
            });
        });

        if (window.location.hash) {
            activateTabByHash(window.location.hash);
        }

        if (filterForm) {
            filterForm.addEventListener('submit', function () {
                const activeLink = document.querySelector('#auditTab a.active');
                if (activeLink) {
                    const hash = activeLink.getAttribute('href');
                    this.setAttribute('action', this.action.split('#')[0] + hash);
                }
            });
        }
    });
</script>
@endpush