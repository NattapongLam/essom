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

    .doc-code {
        font-size: 0.85rem;
        opacity: 0.85;
        font-weight: 300;
    }

    .btn-indigo-add {
        background-color: #ffffff;
        color: var(--indigo-primary) !important;
        font-weight: 600;
        border-radius: 8px;
        padding: 0.5rem 1.25rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        text-decoration: none !important;
        border: 1px solid var(--indigo-light);
    }

    .btn-indigo-add:hover {
        background-color: var(--indigo-light);
        transform: translateY(-1px);
        box-shadow: 0 6px 12px -2px rgba(79, 70, 229, 0.2);
    }

    /* Table Styling */
    .modern-table {
        border-collapse: separate;
        border-spacing: 0;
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
        text-align: center;
    }

    .modern-table tbody tr {
        transition: background-color 0.2s ease;
    }

    .modern-table tbody tr:hover {
        background-color: #f8fafc;
    }

    .modern-table tbody td {
        padding: 0.75rem 0.5rem !important;
        vertical-align: middle !important;
        color: var(--text-dark);
        font-weight: 500;
        font-size: 0.85rem;
        border-bottom: 1px solid #e2e8f0 !important;
    }

    /* Action Buttons */
    .action-btn {
        width: 34px;
        height: 34px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        transition: all 0.2s ease;
    }

    /* Custom Form Control Inside Table */
    .table-input {
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        font-size: 0.85rem;
    }

    .table-input:focus {
        border-color: var(--indigo-primary);
        box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.15);
    }

    /* Mobile Card View Styling */
    .mobile-audit-card {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background-color: #ffffff;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
        margin-bottom: 1rem;
        overflow: hidden;
    }

    .mobile-audit-card-header {
        background: linear-gradient(to right, #eef2ff, #f8fafc);
        border-bottom: 1px solid #e2e8f0;
        padding: 0.75rem 1rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .mobile-audit-badge {
        background-color: var(--indigo-primary);
        color: #ffffff;
        font-weight: 600;
        font-size: 0.8rem;
        padding: 0.3rem 0.75rem;
        border-radius: 999px;
        letter-spacing: 0.3px;
    }

    .mobile-audit-card-body {
        padding: 1rem;
    }

    .mobile-field-group {
        margin-bottom: 0.85rem;
    }

    .mobile-field-group:last-child {
        margin-bottom: 0;
    }

    .mobile-field-label {
        font-size: 0.78rem;
        font-weight: 700;
        color: #475569;
        margin-bottom: 0.3rem;
        display: flex;
        align-items: center;
        gap: 0.35rem;
    }

    .mobile-field-label i {
        color: var(--indigo-primary);
        font-size: 0.75rem;
    }

    /* Action Badge preview on Mobile */
    .action-select-mobile {
        font-weight: 600;
    }

    /* Responsive Mobile Adjustments */
    @media (max-width: 767.98px) {
        .container-fluid.py-4 {
            padding: 0.75rem !important;
            padding-bottom: 5.5rem !important; /* เว้นที่ให้ Sticky Save Bar */
        }

        .custom-card-header {
            padding: 1.15rem 1rem;
        }

        .card-body {
            padding: 1rem !important;
        }

        /* ป้องกัน iOS Safari ซูมหน้าจออัตโนมัติเวลาแตะช่อง Input */
        .form-control,
        .table-input {
            font-size: 16px !important;
        }

        .mobile-toolbar {
            width: 100%;
            display: flex;
            gap: 0.5rem;
        }

        .mobile-toolbar .btn-indigo-add {
            flex: 1;
            padding: 0.6rem 0.75rem;
            font-size: 0.875rem;
        }

        /* Sticky Bottom Bar สำหรับปุ่มบันทึกบนมือถือ */
        .form-actions-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(8px);
            padding: 0.75rem 1rem;
            border-top: 1px solid #e2e8f0;
            box-shadow: 0 -4px 12px rgba(15, 23, 42, 0.08);
            z-index: 1030;
            margin: 0 !important;
            display: flex !important;
            gap: 0.5rem;
        }

        .form-actions-bar .btn {
            flex: 1;
            padding: 0.65rem 1rem;
            font-size: 0.95rem;
            font-weight: 600;
            margin: 0 !important;
            border-radius: 10px;
        }
    }
</style>

<div class="container-fluid py-4">
    <form action="{{ route('internalaudit-reports.update', $hd->internalaudit_report_hds_id) }}" method="POST">
        @csrf
        @method('PUT')   
        <input type="hidden" name="doc_ref" value="Update">
        
        <div class="row">  
            <div class="col-12">
                <div class="card custom-card">
                    <div class="card-header custom-card-header">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                            <div class="text-center text-md-left">
                                <h5 class="m-0">ESSOM CO.,LTD</h5>
                                <h5 class="m-0 font-weight-normal" style="font-size: 1rem; opacity: 0.92;">INTERNAL AUDIT REPORT (รายงานการตรวจสอบภายใน)</h5>
                                <span class="doc-code">ฟอร์มเอกสาร: F9200.2 (01 April 17)</span>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-4">      
                        <!-- Header Information Form -->
                        <div class="row g-2 g-md-3 mb-4">
                            <div class="col-12 col-md-2">
                                <div class="form-group mb-2">
                                    <label class="font-weight-bold text-dark mb-1 small">Refer to Standard Document No.</label>
                                    <input class="form-control" type="text" name="document_no" placeholder="ระบุเลขที่เอกสารอ้างอิง" value="{{ $hd->document_no }}">
                                </div>
                            </div>
                            <div class="col-12 col-md-2">
                                <div class="form-group mb-2">
                                    <label class="font-weight-bold text-dark mb-1 small">Name</label>
                                    <input class="form-control" type="text" name="document_name" placeholder="ระบุชื่อเอกสาร/กระบวนการ" value="{{ $hd->document_name }}">
                                </div>
                            </div>
                            <div class="col-6 col-md-2">
                                <div class="form-group mb-2">
                                    <label class="font-weight-bold text-dark mb-1 small">Rev.</label>
                                    <input class="form-control" type="text" name="revision" placeholder="เช่น 00, 01" value="{{ $hd->revision }}">
                                </div>
                            </div>
                            <div class="col-6 col-md-2">
                                <div class="form-group mb-2">
                                    <label class="font-weight-bold text-dark mb-1 small">Effective Date</label>
                                    <input class="form-control" type="date" name="effective_date" value="{{ $hd->effective_date }}">
                                </div>
                            </div>
                            <div class="col-6 col-md-2">
                                <div class="form-group mb-2">
                                    <label class="font-weight-bold text-dark mb-1 small">Type</label>
                                    <input class="form-control" type="text" name="document_type" value="{{ $hd->document_type }}">
                                </div>
                            </div>
                            <div class="col-6 col-md-2">
                                <div class="form-group mb-2">
                                    <label class="font-weight-bold text-dark mb-1 small">Agency</label>
                                    <input class="form-control" type="text" name="document_agency" value="{{ $hd->document_agency }}">
                                </div>
                            </div>
                        </div>

                        <!-- Table Section Header -->
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-3">
                            <h6 class="m-0 font-weight-bold text-dark mb-2 mb-md-0">รายการตรวจสอบ (Checklist Items)</h6>
                            <div class="mobile-toolbar d-flex align-items-center gap-2">
                                <button type="button" class="btn btn-indigo-add btn-sm" id="toggleMobileViewBtn">
                                    <i class="fas fa-mobile-alt" id="toggleViewIcon"></i> <span id="toggleViewLabel">Mobile View</span>
                                </button>
                                <button type="button" class="btn btn-indigo-add btn-sm" id="addRowBtn">
                                    <i class="fas fa-plus"></i> เพิ่มแถว
                                </button>
                            </div>
                        </div>

                        <!-- Dynamic Audit Table (Form Source of Truth) -->
                        <div class="table-responsive mb-4" id="tableViewWrapper">
                            <table class="table table-bordered modern-table align-middle" id="auditTable">
                                <thead>
                                    <tr>
                                        <th style="width: 3%;">Item</th>
                                        <th style="width: 25%;">Check List</th>
                                        <th style="width: 25%;">Finding</th>
                                        <th style="width: 15%;">Conclusion</th>
                                        <th style="width: 15%;">Comment by MD or DMD</th>
                                        <th style="width: 9%;">Acknowledgement</th>
                                        <th style="width: 15%;">Action</th>
                                        <th style="width: 3%;"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(isset($dt) && count($dt) > 0)
                                        @foreach($dt as $index => $detail)
                                        <tr data-row-index="{{ $index }}">
                                            <td class="row-no text-center font-weight-bold">
                                                {{ $index + 1 }}
                                                <input class="form-control form-control-sm table-input" name="audit[{{ $index }}][internalaudit_report_dts_id]" type="hidden" value="{{ $detail->internalaudit_report_dts_id}}">  
                                            </td>
                                            <td>
                                                <textarea class="form-control form-control-sm table-input field-checklist" name="audit[{{ $index }}][checklist]" rows="5" placeholder="ระบุรายการที่ตรวจสอบ">{{ $detail->checklist ?? '' }}</textarea>
                                            </td>
                                            <td>
                                                <textarea class="form-control form-control-sm table-input field-finding" name="audit[{{ $index }}][finding]" rows="5" placeholder="ระบุสิ่งที่พบจากการตรวจ">{{ $detail->finding ?? '' }}</textarea>
                                            </td>
                                            <td>
                                                <input class="form-control form-control-sm table-input field-conclusion" name="audit[{{ $index }}][conclusion]" value="{{ $detail->conclusion ?? '' }}">               
                                            </td>
                                            <td>
                                                <textarea class="form-control form-control-sm table-input field-comment" name="audit[{{ $index }}][comment]" rows="5" placeholder="ข้อคิดเห็น">{{ $detail->comment ?? '' }}</textarea>
                                            </td>
                                            <td class="text-center">
                                                <input class="form-control form-control-sm table-input field-acknowledgement" name="audit[{{ $index }}][acknowledgement]" value="{{ $detail->acknowledgement ?? '' }}">
                                            </td>
                                            <td>
                                                <select class="form-control form-control-sm table-input field-action" name="audit[{{ $index }}][action]">
                                                    <option value="{{ $detail->action }}">{{ $detail->action ?: 'กรุณาเลือก' }}</option>
                                                    <option value="NC">NC</option>
                                                    <option value="OFI">OFI</option>
                                                    <option value="OBS">OBS</option>
                                                </select>
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-outline-danger btn-sm action-btn delete-row" title="ลบแถว">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    @else
                                        <!-- Fallback Row 1 ถ้ายังไม่มีข้อมูลย่อย -->
                                        <tr data-row-index="0">
                                            <td class="row-no text-center font-weight-bold">1</td>
                                            <td>
                                                <textarea class="form-control form-control-sm table-input field-checklist" name="audit[0][checklist]" rows="5" placeholder="ระบุรายการที่ตรวจสอบ"></textarea>
                                            </td>
                                            <td>
                                                <textarea class="form-control form-control-sm table-input field-finding" name="audit[0][finding]" rows="5" placeholder="ระบุสิ่งที่พบจากการตรวจ"></textarea>
                                            </td>
                                            <td>
                                                <input class="form-control form-control-sm table-input field-conclusion" name="audit[0][conclusion]">               
                                            </td>
                                            <td>
                                                <textarea class="form-control form-control-sm table-input field-comment" name="audit[0][comment]" rows="5" placeholder="ข้อคิดเห็น"></textarea>
                                            </td>
                                            <td class="text-center">
                                                <input class="form-control form-control-sm table-input field-acknowledgement" name="audit[0][acknowledgement]">
                                            </td>
                                            <td>
                                                <select class="form-control form-control-sm table-input field-action" name="audit[0][action]">
                                                    <option value="-">กรุณาเลือก</option>
                                                    <option value="NC">NC</option>
                                                    <option value="OFI">OFI</option>
                                                    <option value="OBS">OBS</option>
                                                </select>
                                            </td>                                           
                                            <td class="text-center">
                                                <button type="button" class="btn btn-outline-danger btn-sm action-btn delete-row" title="ลบแถว">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>

                        <!-- Mobile Card View Container -->
                        <div class="mb-4 d-none" id="mobileAuditCards"></div>

                        <!-- Signatures Section -->
                        <div class="row g-2 g-md-3 mb-4">
                            <div class="col-6 col-md-2">
                                <div class="form-group mb-2">
                                    <label class="font-weight-bold text-dark mb-1 small">Auditor</label>
                                    <input class="form-control" type="text" name="auditor_name" value="{{ $hd->auditor_name ?? auth()->user()->name }}" readonly>
                                </div>
                            </div>
                            <div class="col-6 col-md-2">
                                <div class="form-group mb-2">
                                    <label class="font-weight-bold text-dark mb-1 small">Date</label>
                                    <input class="form-control" type="date" name="auditor_date" value="{{ $hd->auditor_date ?? date('Y-m-d') }}" readonly>
                                </div>
                            </div>
                            <div class="col-6 col-md-2">
                                <div class="form-group mb-2">
                                    <label class="font-weight-bold text-dark mb-1 small">Auditee</label>
                                    <input class="form-control" type="text" name="auditee_name" value="{{ $hd->auditee_name ?? '' }}" placeholder="ผู้รับการตรวจ" readonly>
                                </div>
                            </div>
                            <div class="col-6 col-md-2">
                                <div class="form-group mb-2">
                                    <label class="font-weight-bold text-dark mb-1 small">Date</label>
                                    <input class="form-control" type="date" name="auditee_date" value="{{ $hd->auditee_date ?? '' }}" readonly>
                                </div>
                            </div>
                            <div class="col-6 col-md-2">
                                <div class="form-group mb-2">
                                    <label class="font-weight-bold text-dark mb-1 small">MD or DMD</label>
                                    <input class="form-control" type="text" name="approver_name" value="{{ $hd->approver_name ?? auth()->user()->name }}" placeholder="ผู้อนุมัติ" readonly>
                                </div>
                            </div>
                            <div class="col-6 col-md-2">
                                <div class="form-group mb-2">
                                    <label class="font-weight-bold text-dark mb-1 small">Date</label>
                                    <input class="form-control" type="date" name="approver_date" value="{{ $hd->approver_date ?? date('Y-m-d') }}">
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions (Sticky on Mobile) -->
                        <div class="d-flex justify-content-end gap-2 border-top pt-3 form-actions-bar">
                            <a href="{{ url()->previous() }}" class="btn btn-light mr-2">ยกเลิก</a>
                            <button type="submit" class="btn btn-primary" style="background-color: var(--indigo-primary); border-color: var(--indigo-primary);">
                                <i class="fas fa-save mr-1"></i> บันทึกข้อมูล
                            </button>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scriptjs')
<script src="{{ asset('assets/plugins/sweetalert2/sweetalert2.min.js') }}"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tableBody = document.querySelector('#auditTable tbody');
        const tableWrapper = document.getElementById('tableViewWrapper');
        const mobileCardsContainer = document.getElementById('mobileAuditCards');
        const toggleMobileBtn = document.getElementById('toggleMobileViewBtn');
        const toggleViewLabel = document.getElementById('toggleViewLabel');
        const toggleViewIcon = document.getElementById('toggleViewIcon');

        // กำหนด rowIndex เริ่มต้นตามจำนวนแถวที่มีอยู่จริงในตาราง เพื่อไม่ให้ Index ชนกับข้อมูลเดิม
        let rowIndex = tableBody.querySelectorAll('tr').length;
        let isMobileCardMode = window.innerWidth < 768;

        // ฟังก์ชัน Escape HTML ป้องกันตัวอักษรพิเศษทำให้โครงสร้างการ์ดเพี้ยน
        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        // ฟังก์ชันปรับความสูง Textarea อัตโนมัติบนมือถือ
        function autoResizeTextarea(el) {
            el.style.height = 'auto';
            el.style.height = (el.scrollHeight + 2) + 'px';
        }

        // ฟังก์ชันอัปเดตสถานะการแสดงผล (Table vs Mobile Card)
        function applyViewMode() {
            if (isMobileCardMode) {
                tableWrapper.classList.add('d-none');
                mobileCardsContainer.classList.remove('d-none');
                toggleViewLabel.innerText = 'Table View';
                toggleViewIcon.className = 'fas fa-table';
                renderMobileCards();
            } else {
                tableWrapper.classList.remove('d-none');
                mobileCardsContainer.classList.add('d-none');
                toggleViewLabel.innerText = 'Mobile View';
                toggleViewIcon.className = 'fas fa-mobile-alt';
            }
        }

        // ฟังก์ชันอัปเดตลำดับเลขข้อในตาราง
        function updateRowNumbers() {
            const rows = tableBody.querySelectorAll('tr');
            rows.forEach((row, index) => {
                const noCell = row.querySelector('.row-no');
                const hiddenIdInput = noCell.querySelector('input[type="hidden"]');
                noCell.childNodes[0].nodeValue = (index + 1) + ' ';
                if (hiddenIdInput && !noCell.contains(hiddenIdInput)) {
                    noCell.appendChild(hiddenIdInput);
                }
            });
            if (isMobileCardMode) {
                renderMobileCards();
            }
        }

        // สร้างตัวเลือก Action ให้ตรงกับแถวในตาราง
        function buildActionOptionsHtml(selectedValue) {
            const presets = [
                { value: '-', label: 'กรุณาเลือก' },
                { value: 'NC', label: 'NC' },
                { value: 'OFI', label: 'OFI' },
                { value: 'OBS', label: 'OBS' }
            ];
            const options = [...presets];
            if (selectedValue && !presets.some(item => item.value === selectedValue)) {
                options.unshift({ value: selectedValue, label: selectedValue });
            }
            return options.map(opt => {
                const isSelected = opt.value === selectedValue ? 'selected' : '';
                return `<option value="${escapeHtml(opt.value)}" ${isSelected}>${escapeHtml(opt.label)}</option>`;
            }).join('');
        }

        // เรนเดอร์การ์ดสำหรับมุมมองมือถือจากข้อมูลในตารางปัจจุบัน
        function renderMobileCards() {
            const rows = tableBody.querySelectorAll('tr');
            mobileCardsContainer.innerHTML = '';

            rows.forEach((row, idx) => {
                const checklistVal = row.querySelector('.field-checklist')?.value ?? '';
                const findingVal = row.querySelector('.field-finding')?.value ?? '';
                const conclusionVal = row.querySelector('.field-conclusion')?.value ?? '';
                const commentVal = row.querySelector('.field-comment')?.value ?? '';
                const ackVal = row.querySelector('.field-acknowledgement')?.value ?? '';
                const actionVal = row.querySelector('.field-action')?.value ?? '-';

                const card = document.createElement('div');
                card.className = 'mobile-audit-card';
                card.dataset.targetRowIndex = idx;

                card.innerHTML = `
                    <div class="mobile-audit-card-header">
                        <span class="mobile-audit-badge">Item #${idx + 1}</span>
                        <button type="button" class="btn btn-outline-danger btn-sm action-btn mobile-delete-row" title="ลบแถว">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                    <div class="mobile-audit-card-body">
                        <div class="mobile-field-group">
                            <label class="mobile-field-label"><i class="fas fa-check-square"></i> Check List</label>
                            <textarea class="form-control table-input mobile-sync auto-resize" data-field="checklist" rows="3" placeholder="ระบุรายการที่ตรวจสอบ">${escapeHtml(checklistVal)}</textarea>
                        </div>
                        <div class="mobile-field-group">
                            <label class="mobile-field-label"><i class="fas fa-search"></i> Finding</label>
                            <textarea class="form-control table-input mobile-sync auto-resize" data-field="finding" rows="3" placeholder="ระบุสิ่งที่พบจากการตรวจ">${escapeHtml(findingVal)}</textarea>
                        </div>
                        <div class="mobile-field-group">
                            <label class="mobile-field-label"><i class="fas fa-clipboard-check"></i> Conclusion</label>
                            <input type="text" class="form-control table-input mobile-sync" data-field="conclusion" value="${escapeHtml(conclusionVal)}" placeholder="สรุปผล">
                        </div>
                        <div class="mobile-field-group">
                            <label class="mobile-field-label"><i class="fas fa-comment-dots"></i> Comment by MD or DMD</label>
                            <textarea class="form-control table-input mobile-sync auto-resize" data-field="comment" rows="2" placeholder="ข้อคิดเห็น">${escapeHtml(commentVal)}</textarea>
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="mobile-field-label"><i class="fas fa-user-check"></i> Acknowledgement</label>
                                <input type="text" class="form-control table-input mobile-sync" data-field="acknowledgement" value="${escapeHtml(ackVal)}" placeholder="รับทราบ">
                            </div>
                            <div class="col-6">
                                <label class="mobile-field-label"><i class="fas fa-flag"></i> Action</label>
                                <select class="form-control table-input mobile-sync action-select-mobile" data-field="action">
                                    ${buildActionOptionsHtml(actionVal)}
                                </select>
                            </div>
                        </div>
                    </div>
                `;

                mobileCardsContainer.appendChild(card);
            });

            // ปรับความสูง textarea ที่มีข้อความอยู่แล้วให้พอดี
            mobileCardsContainer.querySelectorAll('.auto-resize').forEach(autoResizeTextarea);
        }

        // ซิงค์ค่าจากการ์ดมือถือกลับไปยังแถวในตารางหลัก
        function syncMobileToTable(control) {
            const card = control.closest('.mobile-audit-card');
            if (!card) return;
            const rowIdx = Number(card.dataset.targetRowIndex);
            const targetRow = tableBody.querySelectorAll('tr')[rowIdx];
            if (!targetRow) return;

            const field = control.dataset.field;
            const tableInput = targetRow.querySelector(`.field-${field}`);
            if (tableInput) {
                tableInput.value = control.value;
            }
        }

        mobileCardsContainer.addEventListener('input', function (e) {
            const control = e.target.closest('.mobile-sync');
            if (!control) return;
            if (control.classList.contains('auto-resize')) {
                autoResizeTextarea(control);
            }
            syncMobileToTable(control);
        });

        mobileCardsContainer.addEventListener('change', function (e) {
            const control = e.target.closest('.mobile-sync');
            if (!control) return;
            syncMobileToTable(control);
        });

        // ปุ่มสลับโหมด Mobile View / Table View
        toggleMobileBtn.addEventListener('click', function () {
            isMobileCardMode = !isMobileCardMode;
            applyViewMode();
        });

        // เพิ่มแถวใหม่
        document.getElementById('addRowBtn').addEventListener('click', function () {
            const newRow = document.createElement('tr');
            newRow.dataset.rowIndex = rowIndex;

            newRow.innerHTML = `
                <td class="row-no text-center font-weight-bold">${tableBody.querySelectorAll('tr').length + 1}</td>
                <td>
                    <textarea class="form-control form-control-sm table-input field-checklist" name="audit[${rowIndex}][checklist]" rows="5" placeholder="ระบุรายการที่ตรวจสอบ"></textarea>
                </td>
                <td>
                    <textarea class="form-control form-control-sm table-input field-finding" name="audit[${rowIndex}][finding]" rows="5" placeholder="ระบุสิ่งที่พบจากการตรวจ"></textarea>
                </td>
                <td>
                    <input class="form-control form-control-sm table-input field-conclusion" name="audit[${rowIndex}][conclusion]">               
                </td>
                <td>
                    <textarea class="form-control form-control-sm table-input field-comment" name="audit[${rowIndex}][comment]" rows="5" placeholder="ข้อคิดเห็น"></textarea>
                </td>
                <td class="text-center">
                    <input class="form-control form-control-sm table-input field-acknowledgement" name="audit[${rowIndex}][acknowledgement]">
                </td>
                <td>
                    <select class="form-control form-control-sm table-input field-action" name="audit[${rowIndex}][action]">
                        <option value="-">กรุณาเลือก</option>
                        <option value="NC">NC</option>
                        <option value="OFI">OFI</option>
                        <option value="OBS">OBS</option>
                    </select>
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-outline-danger btn-sm action-btn delete-row" title="ลบแถว">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </td>
            `;

            tableBody.appendChild(newRow);
            rowIndex++;
            updateRowNumbers();

            // ถ้าอยู่ในโหมดมือถือ ให้เลื่อนไปยังการ์ดใหม่ที่เพิ่งเพิ่ม
            if (isMobileCardMode) {
                const cards = mobileCardsContainer.querySelectorAll('.mobile-audit-card');
                const lastCard = cards[cards.length - 1];
                if (lastCard) {
                    lastCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });

        // ฟังก์ชันลบแถว
        function handleDeleteRow(targetRow) {
            const rows = tableBody.querySelectorAll('tr');
            if (rows.length <= 1) {
                Swal.fire({
                    icon: 'warning',
                    title: 'ไม่สามารถลบได้',
                    text: 'ต้องมีรายการตรวจสอบอย่างน้อย 1 รายการ',
                    confirmButtonColor: '#4f46e5'
                });
                return;
            }
            targetRow.remove();
            updateRowNumbers();
        }

        // ลบแถวจากตารางหลัก
        tableBody.addEventListener('click', function (e) {
            const deleteBtn = e.target.closest('.delete-row');
            if (deleteBtn) {
                handleDeleteRow(deleteBtn.closest('tr'));
            }
        });

        // ลบแถวจากการ์ดมือถือ
        mobileCardsContainer.addEventListener('click', function (e) {
            const deleteBtn = e.target.closest('.mobile-delete-row');
            if (deleteBtn) {
                const card = deleteBtn.closest('.mobile-audit-card');
                const rowIdx = Number(card.dataset.targetRowIndex);
                const targetRow = tableBody.querySelectorAll('tr')[rowIdx];
                if (targetRow) {
                    handleDeleteRow(targetRow);
                }
            }
        });

        // เรียกใช้งานตามโหมดหน้าจอเริ่มต้น
        applyViewMode();
    });
</script>
@endpush