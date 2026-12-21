@extends('layouts.main')
@section('content')

<link href="{{ asset('assets/plugins/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />

<style>
    /* Modern Indigo Theme Design System */
    :root {
        --indigo-primary: #4f46e5;
        --indigo-hover: #4338ca;
        --indigo-light: #f5f3ff;
        --indigo-border: #e0e7ff;
        --indigo-text: #312e81;
        --surface-bg: #f8fafc;
        --text-main: #1e293b;
        --text-muted: #64748b;
    }

    body {
        background-color: var(--surface-bg);
        color: var(--text-main);
    }

    .custom-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 10px 25px -5px rgba(79, 70, 229, 0.05), 0 8px 10px -6px rgba(79, 70, 229, 0.05);
        background: #ffffff;
        overflow: hidden;
    }

    .custom-card-header {
        background: #ffffff;
        border-bottom: 1px solid #f1f5f9;
        padding: 1.5rem 2rem;
    }

    .company-title {
        color: var(--indigo-primary);
        font-weight: 800;
        letter-spacing: 0.5px;
    }

    .doc-subtitle {
        color: var(--text-main);
        font-weight: 600;
        font-size: 1.05rem;
        line-height: 1.4;
    }

    .doc-code-badge {
        background-color: var(--surface-bg);
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 0.35rem 0.75rem;
        font-size: 0.8rem;
        color: var(--text-muted);
        display: inline-block;
    }

    .section-title {
        color: var(--indigo-text);
        font-weight: 600;
        font-size: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    /* Form Controls */
    .form-control {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 0.55rem 0.75rem;
        height: auto;
        font-size: 0.9rem;
        transition: all 0.2s ease;
        background-color: #ffffff;
    }

    .form-control:focus {
        border-color: var(--indigo-primary);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }

    label {
        font-weight: 500;
        color: var(--text-muted);
        font-size: 0.85rem;
        margin-bottom: 0.35rem;
    }

    /* Modern Tables & Responsive Scroll */
    .table-responsive-custom {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
    }

    .table-modern {
        border-collapse: separate;
        border-spacing: 0;
        width: 100%;
        margin-bottom: 0;
    }

    /* ขยายความกว้างขั้นต่ำเพื่อให้ช่องคุณสมบัติและการตรวจเยี่ยมกว้าง อ่านง่าย */
    .table-vendor {
        min-width: 1320px;
    }

    .table-eval {
        min-width: 920px;
    }

    .table-modern thead th {
        background-color: var(--indigo-light);
        color: var(--indigo-text);
        font-weight: 700;
        border: 1px solid #cbd5e1 !important;
        padding: 10px 8px !important;
        font-size: 0.88rem;
        vertical-align: middle !important;
        white-space: nowrap;
    }

    /* สีหัวตารางแยกกลุ่มให้เห็นชัด */
    .th-qual-main {
        background-color: #e0f2fe !important;
        color: #0369a1 !important;
        border-left: 2px solid #7dd3fc !important;
    }
    .th-qual-sub {
        background-color: #f0f9ff !important;
        color: #0284c7 !important;
    }

    .th-visit-main {
        background-color: #d1fae5 !important;
        color: #065f46 !important;
        border-left: 2px solid #6ee7b7 !important;
    }
    .th-visit-sub {
        background-color: #ecfdf5 !important;
        color: #047857 !important;
    }

    /* พื้นหลังเซลล์อ่อนๆ แยกโซนข้อมูล */
    .td-qual-zone {
        background-color: #f8fafc !important;
    }
    .td-visit-zone {
        background-color: #f6fef9 !important;
    }
    .border-group-left {
        border-left: 2px solid #cbd5e1 !important;
    }

    .table-modern td {
        padding: 10px 8px !important;
        vertical-align: middle !important;
        border-bottom: 1px solid #e2e8f0 !important;
        border-top: none !important;
        border-left: 1px solid #e2e8f0 !important;
        border-right: 1px solid #e2e8f0 !important;
        background: #ffffff;
    }

    /* ปรับแต่ง Select และ Input ในตารางให้เด่นชัด */
    .select-grade {
        min-width: 72px;
        height: 38px !important;
        padding: 0.25rem 0.4rem !important;
        font-weight: 800;
        font-size: 1.05rem !important;
        color: #1e293b;
        border: 1.5px solid #94a3b8 !important;
        border-radius: 8px !important;
        background-color: #ffffff;
    }
    .select-grade:focus {
        border-color: var(--indigo-primary) !important;
        background-color: #eef2ff;
    }

    .input-grade-b {
        min-width: 95px;
        height: 38px !important;
        font-weight: 600;
        font-size: 0.95rem !important;
        border: 1.5px solid #94a3b8 !important;
        border-radius: 8px !important;
    }

    .cell-mini-label {
        display: block;
        font-size: 0.72rem;
        font-weight: 600;
        margin-top: 4px;
        line-height: 1.1;
    }

    /* Sticky Column คอลัมน์แรกสำหรับหน้าจอเล็ก */
    .sticky-col {
        position: sticky;
        left: 0;
        z-index: 2;
        background-color: #ffffff !important;
        box-shadow: 2px 0 6px rgba(0,0,0,0.06);
    }
    thead .sticky-col {
        background-color: var(--indigo-light) !important;
        z-index: 3;
    }

    /* Buttons */
    .btn-indigo {
        background-color: var(--indigo-primary);
        color: white !important;
        border-radius: 10px;
        font-weight: 500;
        padding: 0.65rem 1.5rem;
        transition: all 0.2s ease;
        border: none;
    }

    .btn-indigo:hover {
        background-color: var(--indigo-hover);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
    }

    .btn-success-modern {
        background-color: #10b981;
        color: white !important;
        border-radius: 8px;
        font-weight: 500;
        padding: 0.5rem 1rem;
        border: none;
        transition: all 0.2s ease;
    }

    .btn-success-modern:hover {
        background-color: #059669;
        box-shadow: 0 4px 10px rgba(16, 185, 129, 0.2);
    }

    /* Evaluation Blocks */
    .evaluation-block {
        background: #fafafa;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 1.25rem;
        border-left: 4px solid var(--indigo-primary);
    }

    /* Select2 Restyling */
    .select2-container--default .select2-selection--single {
        border: 1px solid #e2e8f0 !important;
        border-radius: 10px !important;
        height: 40px !important;
        display: flex;
        align-items: center;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 38px !important;
    }

    /* Mobile Adjustments */
    @media (max-width: 768px) {
        .container-fluid {
            padding-left: 10px;
            padding-right: 10px;
        }
        .custom-card-header {
            padding: 1.25rem 1rem;
        }
        .card-body {
            padding: 1.25rem 1rem !important;
        }
        .evaluation-block {
            padding: 1rem 0.75rem;
        }
        .company-title {
            font-size: 1.25rem;
        }
        .doc-subtitle {
            font-size: 0.95rem;
        }
    }
</style>

<div class="container-fluid py-3 py-md-4">
    <div class="row">  
        <div class="col-12">
            <div class="card custom-card">
                
                <!-- Header -->
                <div class="custom-card-header">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center text-center text-md-left">
                        <div class="w-100 text-center">
                            <h4 class="company-title mb-1">ESSOM CO.,LTD</h4>
                            <h5 class="doc-subtitle mb-2 mb-md-0">ใบคัดเลือกสินค้า/ผู้ขายและประเมิน<br class="d-md-none"> (SUPPLIER QUALIFICATION AND EVALUATION)</h5>
                        </div>
                        <div class="mt-2 mt-md-0 flex-shrink-0">
                            <div class="doc-code-badge text-center">
                                <strong>F8411.1</strong> | 15 Aug. 19
                            </div>
                        </div>
                    </div>
                </div>
          
                <div class="card-body p-3 p-md-4">       
                    <form method="POST" class="form-horizontal" action="{{ route('product-selection.store') }}" enctype="multipart/form-data">
                        @csrf        
                        
                        <div class="row align-items-end">
                            <div class="col-12 col-lg-3 mb-3">
                                <h5 class="section-title mb-0">
                                    <i class="fas fa-boxes text-indigo"></i> ประเภทสินค้า
                                </h5>
                            </div>
                            <div class="col-12 col-sm-4 col-lg-3 mb-3">
                                <label for="product_selection_hd_type">ประเภทจัดซื้อ</label>
                                <select class="form-control" name="product_selection_hd_type">
                                    <option value="">กรุณาเลือก</option>
                                    <option value="โรงงาน">โรงงาน</option>
                                    <option value="สำนักงาน-การศึกษา">สำนักงาน-การศึกษา</option>
                                    <option value="สำนักงาน-ขายอุตสาหกรรม">สำนักงาน-ขายอุตสาหกรรม</option>
                                    <option value="สำนักงาน-ส่วนกลาง">สำนักงาน-ส่วนกลาง</option>
                                    <option value="ต่างประเทศ">ต่างประเทศ</option>
                                </select>
                            </div>
                            <div class="col-12 col-sm-4 col-lg-3 mb-3">
                                <label for="product_selection_hd_group">กลุ่มสินค้า</label>
                                <select class="form-control" name="product_selection_hd_group">
                                    <option value="">กรุณาเลือก</option>
                                    <option value="สินค้า">สินค้า</option>
                                    <option value="บริการ">บริการ</option>
                                </select>
                            </div>
                            <div class="col-12 col-sm-4 col-lg-3 mb-3">
                                <label for="product_selection_hd_department">แผนก</label>
                                <select class="form-control" name="product_selection_hd_department">
                                    <option value="">กรุณาเลือก</option>
                                    @foreach ($dep as $item)
                                        <option value="{{$item->ms_department_name}}">{{$item->ms_department_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-12 col-sm-6 col-lg-3 mb-2">
                                <label for="product_type1">ระบุประเภทสินค้า 1 <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="product_type1" required placeholder="ประเภทที่ 1">
                            </div>
                            <div class="col-12 col-sm-6 col-lg-3 mb-2">
                                <label for="product_type2">ระบุประเภทสินค้า 2</label>
                                <input type="text" class="form-control" name="product_type2" placeholder="ประเภทที่ 2">
                            </div>
                            <div class="col-12 col-sm-6 col-lg-3 mb-2">
                                <label for="product_type3">ระบุประเภทสินค้า 3</label>
                                <input type="text" class="form-control" name="product_type3" placeholder="ประเภทที่ 3">
                            </div>
                            <div class="col-12 col-sm-6 col-lg-3 mb-2">
                                <label for="product_type4">ระบุประเภทสินค้า 4</label>
                                <input type="text" class="form-control" name="product_type4" placeholder="ประเภทที่ 4">
                            </div>
                        </div>

                        <hr class="my-4" style="border-color: #f1f5f9;">

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <h5 class="section-title mb-0">
                                <i class="fas fa-store text-indigo"></i> รายละเอียดผู้ขายสินค้าและเกณฑ์พิจารณา
                            </h5>
                            <button type="button" class="btn btn-success-modern btn-sm mt-2 mt-sm-0" onclick="addRow()">
                                <i class="fas fa-plus mr-1"></i> เพิ่มแถวผู้ขาย
                            </button>
                        </div>

                        <!-- แถบแจ้งเตือนการเลื่อนตารางบนมือถือ -->
                        <div class="d-block d-xl-none text-muted mb-2" style="font-size: 0.82rem;">
                            <i class="fas fa-arrows-alt-h text-indigo mr-1"></i> ปัดตารางไปทางซ้าย-ขวาเพื่อกรอกข้อมูลให้ครบทุกช่อง
                        </div>

                        <div class="table-responsive-custom mb-3">
                            <table class="table table-modern table-vendor text-center" id="destroyTable">
                                <thead>
                                    <tr>
                                        <th rowspan="2" class="sticky-col" style="width: 55px;">ลำดับ</th>
                                        <th rowspan="2" style="min-width: 260px;">รายละเอียดผู้ขายสินค้า</th>
                                        <th rowspan="2" style="min-width: 140px;">ยี่ห้อ</th>
                                        <!-- แยกสีหัวข้อคุณสมบัติเบื้องต้น -->
                                        <th colspan="3" class="th-qual-main">
                                            <i class="fas fa-check-circle mr-1"></i> คุณสมบัติเบื้องต้น
                                        </th>
                                        <!-- แยกสีหัวข้อผลการตรวจเยี่ยมสถานที่ผู้ขาย -->
                                        <th colspan="3" class="th-visit-main">
                                            <i class="fas fa-building mr-1"></i> ผลการตรวจเยี่ยมสถานที่ผู้ขาย
                                        </th>
                                        <th rowspan="2" class="border-group-left" style="min-width: 150px;">หมายเหตุ</th>
                                        <th rowspan="2" style="min-width: 160px;">ไฟล์แนบ</th>
                                        <th rowspan="2" style="width: 60px;">ลบ</th>
                                    </tr>
                                    <tr>
                                        <th class="th-qual-sub border-group-left" style="min-width: 85px;">(A)</th>
                                        <th class="th-qual-sub" style="min-width: 105px;">(B)</th>
                                        <th class="th-qual-sub" style="min-width: 85px;">(C)</th>
                                        <th class="th-visit-sub border-group-left" style="min-width: 85px;">ระบบ</th>
                                        <th class="th-visit-sub" style="min-width: 85px;">บุคลากร</th>
                                        <th class="th-visit-sub" style="min-width: 85px;">เครื่องมือ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>

                        <div class="card p-3 mb-4" style="background-color: #f0f9ff; border: 1px solid #bae6fd; border-radius: 10px;">
                            <div style="font-size: 0.88rem; line-height: 1.6; color: #0369a1;">
                                <i class="fas fa-info-circle mr-1"></i> <strong>คำอธิบายเกณฑ์คุณสมบัติเบื้องต้น:</strong> 
                                <span class="badge badge-primary bg-white text-primary border ml-1 mr-1">(A)</span> คุณสมบัติสินค้าตรงความต้องการ, 
                                <span class="badge badge-primary bg-white text-primary border ml-1 mr-1">(B)</span> มาตรฐานของสินค้าบริการ, 
                                <span class="badge badge-primary bg-white text-primary border ml-1 mr-1">(C)</span> สินค้า/บริการเป็นที่ยอมรับ
                            </div>
                        </div>

                        <div id="evaluationContainer" class="mb-4"></div>

                        <hr class="my-4" style="border-color: #f1f5f9;">

                        <h5 class="section-title mb-3">
                            <i class="fas fa-file-signature text-indigo"></i> ข้อมูลการตรวจสอบและบันทึกข้อมูล
                        </h5>

                        <div class="row mb-3">
                            <div class="col-6 mb-2">
                                <label for="product_selection_hd_remark">หมายเหตุเพิ่มเติม (ผู้ประเมินสินค้า)</label>
                                <textarea class="form-control" name="product_selection_hd_remark" rows="2" placeholder="กรอกข้อความแนบท้ายใบประเมิน..."></textarea>
                            </div>
                            <div class="col-6 mb-2">
                                <label for="product_selection_hd_remark1">หมายเหตุเพิ่มเติม (ผู้ประเมินบริการ)</label>
                                <textarea class="form-control" name="product_selection_hd_remark1" rows="2" placeholder="กรอกข้อความแนบท้ายใบประเมิน..."></textarea>
                            </div>                    
                        </div>

                        <div class="row mb-3">
                            <div class="col-12 col-md-8 col-lg-9 mb-2">
                                <label for="requested_by">จัดทำโดย</label>
                                <input class="form-control font-weight-600 bg-light" name="requested_by" value="{{auth()->user()->name}}" readonly>
                            </div>
                            <div class="col-12 col-md-4 col-lg-3 mb-2">
                                <label for="requested_date">วันที่จัดทำ</label>
                                <input class="form-control" type="date" name="requested_date" value="{{ old('date', now()->format('Y-m-d')) }}" required>
                            </div>
                        </div>   

                        <div class="row mb-3">
                            <div class="col-12 col-md-8 col-lg-9 mb-2">
                                <label for="reviewed_by">ทบทวนโดย</label>
                                <select class="form-control receiver-select" name="reviewed_by">
                                    <option value=""></option>
                                    @foreach ($emp as $item)
                                        <option value="{{ $item->ms_employee_fullname }}">{{ $item->ms_employee_fullname }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-4 col-lg-3 mb-2">
                                <label for="reviewed_date">วันที่ทบทวน</label>
                                <input class="form-control bg-light" type="date" name="reviewed_date" readonly>
                            </div>
                        </div> 

                        <div class="row mb-3">
                            <div class="col-12 col-md-8 col-lg-9 mb-2">
                                <label for="assessor_by">ผู้ประเมินสินค้า</label>
                                <select class="form-control receiver-select" name="assessor_by">
                                    <option value=""></option>
                                    @foreach ($emp as $item)
                                        <option value="{{ $item->ms_employee_fullname }}">{{ $item->ms_employee_fullname }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-4 col-lg-3 mb-2">
                                <label for="assessor_date">วันที่ประเมินสินค้า</label>
                                <input class="form-control bg-light" type="date" name="assessor_date" readonly>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-12 col-md-8 col-lg-9 mb-2">
                                <label for="purchase_by">ผู้ประเมินบริการ</label>
                                <select class="form-control receiver-select" name="purchase_by">
                                    <option value=""></option>
                                    @foreach ($emp as $item)
                                        <option value="{{ $item->ms_employee_fullname }}">{{ $item->ms_employee_fullname }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-4 col-lg-3 mb-2">
                                <label for="purchase_date">วันที่ประเมินบริการ</label>
                                <input class="form-control bg-light" type="date" name="purchase_date" readonly>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-12 col-md-8 col-lg-9 mb-2">
                                <label for="approved_by2">ผู้อนุมัติ</label>
                                <select class="form-control receiver-select" name="approved_by2">
                                    <option value=""></option>
                                    @foreach ($emp as $item)
                                        <option value="{{ $item->ms_employee_fullname }}">{{ $item->ms_employee_fullname }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-4 col-lg-3 mb-2">
                                <label for="approved_date2">วันที่อนุมัติ</label>
                                <input class="form-control bg-light" type="date" name="approved_date2" readonly>
                            </div>
                        </div>

                        <div class="row pt-2">
                            <div class="col-12 col-sm-6 col-md-3 col-lg-2">
                                <button type="submit" class="btn btn-block btn-indigo py-2 w-100">
                                    <i class="fas fa-save mr-1"></i> บันทึกข้อมูล          
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scriptjs')
<script src="{{ asset('assets/plugins/sweetalert2/sweetalert2.min.js') }}"></script>
<script>
$(document).ready(function () {
    $('.receiver-select').select2({
        placeholder: 'กรุณาเลือกพนักงาน',
        width: '100%'
    });

    if ($("#destroyTable tbody tr").length === 0) {
        addRow();
    }
});

function addRow() {
    const tableBody = document.querySelector("#destroyTable tbody");
    const rowCount = tableBody.querySelectorAll("tr").length + 1;
    const row = document.createElement("tr");
    
    row.innerHTML = `
        <td class="sticky-col">
            <span class="row-number font-weight-bold text-indigo" style="font-size: 1.05rem;">${rowCount}</span>
            <input type="hidden" name="product_selection_dt_listno[]" value="${rowCount}">
        </td>
        <td class="p-2">
            <input type="text" class="form-control form-control-sm mb-1" placeholder="ชื่อบริษัทผู้ขาย" name="product_selection_dt_vendor[]">
            <input type="text" class="form-control form-control-sm mb-1" placeholder="ผู้ติดต่อ" name="product_selection_dt_vendor_name[]">
            <div class="row no-gutters">
                <div class="col-6 pr-1"><input type="text" class="form-control form-control-sm" placeholder="โทร" name="product_selection_dt_vendor_tel[]"></div>
                <div class="col-6 pl-1"><input type="text" class="form-control form-control-sm" placeholder="E-mail" name="product_selection_dt_vendor_email[]"></div>
            </div>
            <input type="text" class="form-control form-control-sm mt-1" placeholder="หมายเหตุย่อย" name="product_selection_dt_vendor_remark[]">
        </td>
        <td>
            <input type="text" class="form-control form-control-sm" placeholder="ยี่ห้อสินค้า" name="product_selection_dt_brand[]">
        </td>
        
        <!-- โซนคุณสมบัติเบื้องต้น (สีฟ้าอ่อน + ป้ายกำกับใต้ช่อง) -->
        <td class="td-qual-zone border-group-left">
            <select class="form-control form-control-sm text-center select-grade mx-auto" name="product_selection_hd_grade_a[]">
                <option value="0">-</option><option value="1">/</option>
            </select>
            <span class="cell-mini-label text-info">(A) ตรงสเปก</span>
        </td>
        <td class="td-qual-zone">
            <input type="text" class="form-control form-control-sm text-center input-grade-b mx-auto" placeholder="ระบุ..." name="product_selection_hd_grade_b[]">
            <span class="cell-mini-label text-info">(B) มาตรฐาน</span>
        </td>
        <td class="td-qual-zone">
            <select class="form-control form-control-sm text-center select-grade mx-auto" name="product_selection_hd_grade_c[]">
                <option value="0">-</option><option value="1">/</option>
            </select>
            <span class="cell-mini-label text-info">(C) ยอมรับ</span>
        </td>

        <!-- โซนผลการตรวจเยี่ยมสถานที่ผู้ขาย (สีเขียวอ่อน + ป้ายกำกับใต้ช่อง) -->
        <td class="td-visit-zone border-group-left">
            <select class="form-control form-control-sm text-center select-grade mx-auto" name="product_selection_hd_results1[]">
                <option value="0">-</option><option value="1">/</option>
            </select>
            <span class="cell-mini-label text-success">ระบบ</span>
        </td>
        <td class="td-visit-zone">
            <select class="form-control form-control-sm text-center select-grade mx-auto" name="product_selection_hd_results2[]">
                <option value="0">-</option><option value="1">/</option>
            </select>
            <span class="cell-mini-label text-success">บุคลากร</span>
        </td>
        <td class="td-visit-zone">
            <select class="form-control form-control-sm text-center select-grade mx-auto" name="product_selection_hd_results3[]">
                <option value="0">-</option><option value="1">/</option>
            </select>
            <span class="cell-mini-label text-success">เครื่องมือ</span>
        </td>

        <td class="border-group-left">
            <input type="text" class="form-control form-control-sm" placeholder="หมายเหตุ" name="product_selection_dt_remark[]">
        </td>
        <td>
            <input type="file" class="form-control-file" name="product_selection_dt_file[]" style="font-size: 0.75rem; max-width: 150px;">
        </td>
        <td class="text-center">
            <button type="button" class="btn btn-sm btn-danger btn-action" onclick="removeRow(this)" style="border-radius: 6px; padding: 0.4rem 0.65rem;">
                <i class="fas fa-trash"></i>
            </button>
        </td>
    `;
    tableBody.appendChild(row);
    updateRowNumbers();
    addEvaluationSection(rowCount);
}

function addEvaluationSection(index) {
    const evaluation = document.querySelector("#evaluationContainer");
    const html = `
        <div class="evaluation-block mb-4 shadow-sm" data-index="${index}">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                <h6 class="font-weight-bold text-indigo mb-0">
                    <i class="fas fa-clipboard-check mr-1"></i> ใบประเมินสินค้า/ผู้ขาย ( รายการพิจารณาที่ <span class="eval-title-number">${index}</span> )
                </h6>
                <span class="d-block d-lg-none text-muted" style="font-size: 0.75rem;">
                    <i class="fas fa-arrows-alt-h"></i> ปัดซ้าย-ขวาเพื่อประเมิน
                </span>
            </div>

            <div class="table-responsive-custom">
                <table class="table table-modern table-eval table-sm text-center">
                    <thead>
                        <tr>
                            <th rowspan="2" class="text-center sticky-col" style="min-width: 210px;">รายการประเมิน</th>
                            <th colspan="3" class="text-center">( 1 ) คุณภาพ</th>
                            <th colspan="3" class="text-center">( 2 ) ความเรียบร้อย</th>
                            <th colspan="3" class="text-center">( 3 ) บริการผู้ขาย</th>
                            <th colspan="3" class="text-center">( 4 ) บริการหลังการขาย</th>
                        </tr>
                        <tr>
                            <th class="text-center" style="background:#f0fdf4!important; color:#166534!important;">ดี</th>
                            <th class="text-center" style="background:#fefce8!important; color:#854d0e!important;">พอใช้</th>
                            <th class="text-center" style="background:#fef2f2!important; color:#991b1b!important;">ไม่ดี</th>
                            
                            <th class="text-center" style="background:#f0fdf4!important; color:#166534!important;">ดี</th>
                            <th class="text-center" style="background:#fefce8!important; color:#854d0e!important;">พอใช้</th>
                            <th class="text-center" style="background:#fef2f2!important; color:#991b1b!important;">ไม่ดี</th>
                            
                            <th class="text-center" style="background:#f0fdf4!important; color:#166534!important;">ดี</th>
                            <th class="text-center" style="background:#fefce8!important; color:#854d0e!important;">พอใช้</th>
                            <th class="text-center" style="background:#fef2f2!important; color:#991b1b!important;">ไม่ดี</th>
                            
                            <th class="text-center" style="background:#f0fdf4!important; color:#166534!important;">ดี</th>
                            <th class="text-center" style="background:#fefce8!important; color:#854d0e!important;">พอใช้</th>
                            <th class="text-center" style="background:#fef2f2!important; color:#991b1b!important;">ไม่ดี</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${createEvaluationRow(1, "คุณภาพการใช้งานของสินค้า", index)}
                        ${createEvaluationRow(2, "ความเรียบร้อยของสินค้า", index)}
                        ${createEvaluationRow(3, "บริการของผู้ขาย", index)}
                        ${createEvaluationRow(4, "การให้บริการหลังการขาย", index)}
                    </tbody>
                </table>
            </div>
        </div>
    `;
    evaluation.insertAdjacentHTML("beforeend", html);
}

function createEvaluationRow(no, title, index) {
    return `
        <tr>
            <td class="text-left font-weight-500 pl-3 sticky-col" style="white-space: nowrap;">
                <span class="text-muted mr-1">•</span> ${title}
                <input type="hidden" name="evaluation[${index}][sub_listno][]" value="${no}">
                <input type="hidden" name="evaluation[${index}][sub_name][]" value="${title}">
                <input type="hidden" name="evaluation[${index}][vendorlistno][]" value="${index}">
            </td>
            ${createSelectCells(index, no)}
        </tr>
    `;
}

function createSelectCells(index, subNo) {
    let html = "";
    for (let group = 1; group <= 4; group++) {
        for (let grade = 1; grade <= 3; grade++) {
            html += `
                <td>
                    <select class="form-control form-control-sm text-center select-grade mx-auto" 
                            style="min-width: 56px; height: 34px !important;"
                            name="evaluation[${index}][results${group}_${subNo}][]">
                        <option value="0">-</option>
                        <option value="1">/</option>
                    </select>
                </td>
            `;
        }
    }
    return html;
}

function removeRow(button) {
    const row = button.closest("tr");
    const rows = document.querySelectorAll("#destroyTable tbody tr");
    const index = Array.from(rows).indexOf(row) + 1;

    row.remove();
    
    const ev = document.querySelector(`.evaluation-block[data-index="${index}"]`);
    if (ev) ev.remove();

    updateRowNumbers();
}

function updateRowNumbers() {
    document.querySelectorAll("#destroyTable tbody tr").forEach((row, i) => {
        const number = i + 1;
        row.querySelector(".row-number").textContent = number;
        row.querySelector('input[name="product_selection_dt_listno[]"]').value = number;
    });

    document.querySelectorAll("#evaluationContainer .evaluation-block").forEach((block, i) => {
        const number = i + 1;
        block.setAttribute("data-index", number);
        const titleNum = block.querySelector(".eval-title-number");
        if (titleNum) titleNum.textContent = number;
    });
}
</script>
@endpush