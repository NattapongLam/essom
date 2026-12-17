@extends('layouts.main')

@section('content')
<link href="{{ asset('assets/plugins/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('assets/plugins/select2/css/select2.min.css') }}" rel="stylesheet" type="text/css" />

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
        gap: 0.5rem;
        text-decoration: none !important;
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
        padding: 1.2rem 0.5rem !important;
        border-bottom: 2px solid #e2e8f0 !important;
        border-top: none !important;
    }

    .modern-table tbody tr {
        transition: background-color 0.2s ease;
    }

    .modern-table tbody tr:hover {
        background-color: #f1f5f9;
    }

    .modern-table tbody td {
        padding: 1rem 0.5rem !important;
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

    /* DataTables Overrides */
    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: var(--indigo-primary) !important;
        color: white !important;
        border: 1px solid var(--indigo-primary) !important;
        border-radius: 6px;
    }
    .dt-buttons .dt-button {
        background: #f1f5f9 !important;
        color: #475569 !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 6px !important;
        font-size: 0.85rem !important;
    }

    /* Select2 inside SweetAlert2 */
    .swal2-container .select2-container {
        width: 100% !important;
        text-align: left;
    }
    .swal2-container .select2-selection--single {
        height: 38px !important;
        display: flex !important;
        align-items: center !important;
        border: 1px solid #ced4da !important;
        border-radius: 0.25rem !important;
    }
    .swal2-container .select2-selection__arrow {
        height: 36px !important;
    }
    .select2-container--open {
        z-index: 99999 !important;
    }
</style>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card custom-card">
                <div class="card-header custom-card-header">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                        <div class="text-center text-md-left mb-3 mb-md-0">
                            <h5 class="m-0">ESSOM CO.,LTD</h5>
                            <h5 class="m-0 font-weight-normal" style="font-size: 1.1rem; opacity: 0.9;">ตั้งค่ารายงานการตรวจสอบภายใน</h5>
                        </div>
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            <a href="{{ route('internalaudit-masters.create') }}" class="btn-indigo-add mb-2 mb-md-0">
                                <i class="fas fa-plus"></i> เพิ่มเอกสาร
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table id="tb_job" class="table modern-table text-center w-100">
                            <thead>
                                <tr>
                                    <th>Status</th>
                                    <th>Document No.</th>
                                    <th>Name</th>
                                    <th>Rev.</th>
                                    <th>Effective Date</th>
                                    <th>Type</th>
                                    <th>Agency</th>
                                    <th>รายการตรวจ</th>
                                    <th>แก้ไข</th>
                                    <th>ลบ</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($hd as $item)
                                    <tr>
                                        <td>{{ $item->document_status }}</td>
                                        <td>{{ $item->document_no }}</td>
                                        <td>{{ $item->document_name }}</td>
                                        <td>{{ $item->revision }}</td>
                                        <td>{{ $item->effective_date }}</td>
                                        <td>{{ $item->document_type }}</td>
                                        <td>{{ $item->document_agency }}</td>
                                        <td>
                                            <a href="javascript:void(0)" class="btn btn-sm btn-info action-btn text-white" style="background-color: #0ea5e9;"
                                                onclick="openAuditModal('{{ $item->internalaudit_master_hds_id }}', '{{ $item->auditor_name ?? '' }}', '{{ $item->audit_start_date ?? '' }}', '{{ $item->audit_end_date ?? '' }}', '{{ $item->approver_name ?? '' }}')"
                                                title="รายการตรวจ">
                                                <i class="fas fa-clipboard-check"></i>
                                            </a>
                                        </td>
                                        <td>
                                            <a href="{{ route('internalaudit-masters.edit', $item->internalaudit_master_hds_id) }}" class="btn btn-sm btn-warning action-btn text-white" style="background-color: #f59e0b;" title="แก้ไข">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </td>
                                        <td>
                                            <a href="javascript:void(0)" class="btn btn-danger btn-sm action-btn" style="background-color: #ef4444;"
                                                onclick="confirmDel('{{ $item->internalaudit_master_hds_id }}')" title="ลบ">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scriptjs')
<script src="{{ asset('assets/plugins/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="{{ asset('assets/plugins/select2/js/select2.min.js') }}"></script>

<script>
const employees = @json($emp ?? []);

function buildAuditorOptions(selectedValue = '', placeholder = '-- เลือกผู้ตรวจ --') {
    let html = `<option value="">${placeholder}</option>`;
    employees.forEach(emp => {
        // ปรับชื่อคอลัมน์ให้ตรงกับตาราง ms_employee เช่น ms_employee_name, ms_employee_code หรือ id
        const empValue = String(emp.ms_employee_fullname ?? emp.ms_employee_id ?? '');
        const empCode  = emp.ms_employee_code ? `${emp.ms_employee_code} - ` : '';
        const empName  = emp.ms_employee_fullname ?? '';
        const empText  = `${empCode}${empName}`;
        const isSelected = (String(selectedValue) === empValue || String(selectedValue) === empName) ? 'selected' : '';

        html += `<option value="${empValue}" ${isSelected}>${empText}</option>`;
    });
    return html;
}

$(document).ready(function() {
    $('#tb_job').DataTable({
        "pageLength": 50,
        "lengthMenu": [
            [10, 25, 50, -1],
            [10, 25, 50, "All"]
        ],
        dom: 'Bfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ],
        order: [
            [0, "asc"]
        ],
        pagingType: "full_numbers",
        bSort: true
    });
});

function openAuditModal(refid, selectedAuditor = '', startDate = '', endDate = '', selectedApprover = '') {
    const now = new Date();
    const offset = now.getTimezoneOffset();
    const today = new Date(now.getTime() - (offset * 60 * 1000)).toISOString().split('T')[0];

    const defaultStart = startDate || today;
    const defaultEnd = endDate || today;

    // รองรับข้อมูลเดิมทั้งแบบ Array และแบบข้อความคั่นด้วยเครื่องหมายจุลภาค
    const existingAuditors = Array.isArray(selectedAuditor)
        ? selectedAuditor.map(String)
        : String(selectedAuditor || '').split(',').map(s => s.trim()).filter(Boolean);

    const opt1 = buildAuditorOptions(existingAuditors[0] || '');
    const opt2 = buildAuditorOptions(existingAuditors[1] || '');
    const opt3 = buildAuditorOptions(existingAuditors[2] || '');
    const opt4 = buildAuditorOptions(existingAuditors[3] || '');
    const optApprover = buildAuditorOptions(selectedApprover || '', '-- เลือกผู้อนุมัติ --');

    Swal.fire({
        title: 'กำหนดรายการตรวจ',
        html: `
            <div class="text-left mt-3">
                <div class="row">
                    <div class="col-md-12 form-group mb-3">
                        <label for="swal-auditor-1" class="font-weight-bold mb-1">
                            ผู้ตรวจคนที่ 1 <span class="text-danger">*</span>
                        </label>
                        <select id="swal-auditor-1" class="form-control auditor-select2">
                            ${opt1}
                        </select>
                    </div>
                    <div class="col-md-12 form-group mb-3">
                        <label for="swal-auditor-2" class="font-weight-bold mb-1">
                            ผู้ตรวจคนที่ 2
                        </label>
                        <select id="swal-auditor-2" class="form-control auditor-select2">
                            ${opt2}
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 form-group mb-3">
                        <label for="swal-auditor-3" class="font-weight-bold mb-1">
                            ผู้ถูกตรวจคนที่ 1
                        </label>
                        <select id="swal-auditor-3" class="form-control auditor-select2">
                            ${opt3}
                        </select>
                    </div>
                    <div class="col-md-12 form-group mb-3">
                        <label for="swal-auditor-4" class="font-weight-bold mb-1">
                            ผู้ถูกตรวจคนที่ 2
                        </label>
                        <select id="swal-auditor-4" class="form-control auditor-select2">
                            ${opt4}
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 form-group mb-3">
                        <label for="swal-approver" class="font-weight-bold mb-1">
                            ผู้อนุมัติ <span class="text-danger">*</span>
                        </label>
                        <select id="swal-approver" class="form-control approver-select2">
                            ${optApprover}
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label for="swal-audit-start" class="font-weight-bold mb-1">
                            วันที่ตรวจ <span class="text-danger">*</span>
                        </label>
                        <input type="date" id="swal-audit-start" class="form-control" value="${defaultStart}">
                    </div>
                    <div class="col-md-6">
                        <label for="swal-audit-end" class="font-weight-bold mb-1">
                            ถึงวันที่ตรวจ <span class="text-danger">*</span>
                        </label>
                        <input type="date" id="swal-audit-end" class="form-control" value="${defaultEnd}">
                    </div>
                </div>
            </div>
        `,
        icon: 'info',
        width: '620px',
        showCancelButton: true,
        confirmButtonText: 'บันทึก',
        cancelButtonText: 'ยกเลิก',
        confirmButtonColor: '#4f46e5',
        cancelButtonColor: '#64748b',
        didOpen: () => {
            $('.auditor-select2').select2({
                placeholder: '-- เลือกผู้ตรวจ --',
                allowClear: true,
                dropdownParent: $('.swal2-container')
            });
            $('.approver-select2').select2({
                placeholder: '-- เลือกผู้อนุมัติ --',
                allowClear: true,
                dropdownParent: $('.swal2-container')
            });
        },
        preConfirm: () => {
            const a1 = $('#swal-auditor-1').val() || '';
            const a2 = $('#swal-auditor-2').val() || '';
            const a3 = $('#swal-auditor-3').val() || '';
            const a4 = $('#swal-auditor-4').val() || '';
            const approver = $('#swal-approver').val() || '';

            const auditStart = document.getElementById('swal-audit-start').value;
            const auditEnd = document.getElementById('swal-audit-end').value;

            if (!a1) {
                Swal.showValidationMessage('กรุณาเลือกผู้ตรวจคนที่ 1');
                return false;
            }

            const selectedList = [a1, a2, a3, a4].filter(Boolean);
            const uniqueList = [...new Set(selectedList)];
            if (uniqueList.length !== selectedList.length) {
                Swal.showValidationMessage('ไม่สามารถเลือกผู้ตรวจซ้ำกันในช่องที่ 1–4 ได้');
                return false;
            }

            if (!approver) {
                Swal.showValidationMessage('กรุณาเลือกผู้อนุมัติ');
                return false;
            }

            if (!auditStart) {
                Swal.showValidationMessage('กรุณาเลือกวันที่ตรวจ');
                return false;
            }
            if (!auditEnd) {
                Swal.showValidationMessage('กรุณาเลือกถึงวันที่ตรวจ');
                return false;
            }
            if (auditEnd < auditStart) {
                Swal.showValidationMessage('ถึงวันที่ตรวจ ต้องไม่น้อยกว่าวันที่ตรวจ');
                return false;
            }

            return {
                auditor_1: a1,
                auditor_2: a2,
                auditor_3: a3,
                auditor_4: a4,
                auditors: selectedList,
                auditor_name: selectedList.join(', '),
                approver_name: approver,
                audit_start_date: auditStart,
                audit_end_date: auditEnd
            };
        }
    }).then(function(result) {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'กำลังบันทึกข้อมูล...',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => Swal.showLoading()
            });

            $.ajax({
                url: `{{ url('/saveInternalauditSchedule') }}`,
                type: "POST",
                data: {
                    "_token": "{{ csrf_token() }}",
                    "refid": refid,
                    "auditor_1": result.value.auditor_1,
                    "auditor_2": result.value.auditor_2,
                    "auditor_3": result.value.auditor_3,
                    "auditor_4": result.value.auditor_4,
                    "auditors": result.value.auditors,
                    "auditor_name": result.value.auditor_name,
                    "approver_name": result.value.approver_name,
                    "audit_start_date": result.value.audit_start_date,
                    "audit_end_date": result.value.audit_end_date
                },
                dataType: "json",
                success: function(data) {
                    if (data.status == true) {
                        Swal.fire({
                            title: 'สำเร็จ',
                            text: data.message || 'บันทึกข้อมูลรายการตรวจเรียบร้อยแล้ว',
                            icon: 'success',
                            confirmButtonColor: '#6366f1'
                        }).then(function() {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            title: 'ไม่สำเร็จ',
                            text: data.message || 'ไม่สามารถบันทึกข้อมูลได้',
                            icon: 'error',
                            confirmButtonColor: '#6366f1'
                        });
                    }
                },
                error: function(xhr) {
                    let msg = 'ไม่สามารถเชื่อมต่อกับเซิร์ฟเวอร์ได้';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    Swal.fire({
                        title: 'เกิดข้อผิดพลาด',
                        text: msg,
                        icon: 'error',
                        confirmButtonColor: '#6366f1'
                    });
                }
            });
        }
    });
}

function confirmDel(refid) {
    Swal.fire({
        title: 'คุณแน่ใจหรือไม่ !',
        text: `คุณต้องการลบรายการนี้หรือไม่ ?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'ยืนยัน',
        cancelButtonText: 'ยกเลิก',
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
    }).then(function(result) {
        if (result.value) {
            $.ajax({
                url: `{{ url('/cancelInternalauditmaster') }}`,
                type: "POST",
                data: {
                    "_token": "{{ csrf_token() }}",
                    "refid": refid
                },
                dataType: "json",
                success: function(data) {
                    if (data.status == true) {
                        Swal.fire({
                            title: 'สำเร็จ',
                            text: 'ยกเลิกเอกสารเรียบร้อยแล้ว',
                            icon: 'success',
                            confirmButtonColor: '#6366f1'
                        }).then(function() {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            title: 'ไม่สำเร็จ',
                            text: 'ยกเลิกเอกสารไม่สำเร็จ',
                            icon: 'error',
                            confirmButtonColor: '#6366f1'
                        });
                    }
                }
            });
        } else if (result.dismiss === Swal.DismissReason.cancel) {
            Swal.fire({
                title: 'ยกเลิก',
                text: 'โปรดตรวจสอบข้อมูลอีกครั้งเพื่อความถูกต้อง :)',
                icon: 'error',
                confirmButtonColor: '#6366f1'
            });
        }
    });
}
</script>
@endpush