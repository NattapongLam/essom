@extends('layouts.main')
@section('content')

<!-- Sweet Alert & Modern Indigo Styles -->
<link href="{{ asset('assets/plugins/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
<style>
    /* Modern Indigo Theme Variables & Utilities */
    :root {
        --indigo-primary: #6366f1;
        --indigo-dark: #4338ca;
        --indigo-light: #e0e7ff;
        --indigo-bg: #f8fafc;
        --radius-md: 12px;
        --radius-sm: 8px;
    }

    body {
        background-color: var(--indigo-bg);
    }

    .modern-card {
        border: none;
        border-radius: var(--radius-md);
        box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05), 0 2px 4px -2px rgb(0 0 0 / 0.05);
        background: #ffffff;
        overflow: hidden;
    }

    .modern-header {
        background: linear-gradient(135deg, var(--indigo-dark) 0%, var(--indigo-primary) 100%);
        color: #ffffff;
        padding: 1.25rem 1.5rem;
        border-bottom: none;
    }

    .modern-header h5 {
        font-weight: 700;
        letter-spacing: 0.5px;
        margin: 0;
    }

    .section-title {
        color: var(--indigo-dark);
        border-left: 4px solid var(--indigo-primary);
        padding-left: 10px;
        font-weight: 600;
        margin-bottom: 1.15rem;
    }

    .form-control, .form-select {
        border-radius: var(--radius-sm) !important;
        border: 1px solid #cbd5e1 !important;
        padding: 0.45rem 0.75rem;
        height: auto;
        background-color: #ffffff;
        color: #334155;
    }

    .form-control[readonly], .form-control[disabled] {
        background-color: #f1f5f9 !important;
        color: #334155;
        opacity: 1;
    }

    /* Responsive Table Wrapper */
    .table-responsive-custom {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        border-radius: var(--radius-sm);
        border: 1px solid #cbd5e1;
    }

    .table-modern {
        border-collapse: separate;
        border-spacing: 0;
        width: 100%;
        margin-bottom: 0;
    }

    .table-vendor {
        min-width: 1280px;
    }

    .table-eval {
        min-width: 920px;
    }

    .table-modern thead th {
        background-color: var(--indigo-light);
        color: var(--indigo-dark);
        font-weight: 700;
        border: 1px solid #cbd5e1 !important;
        padding: 10px 8px !important;
        font-size: 0.86rem;
        vertical-align: middle !important;
        white-space: nowrap;
    }

    /* แยกสีหัวตาราง คุณสมบัติเบื้องต้น และ ผลการตรวจเยี่ยมสถานที่ผู้ขาย */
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

    .table-modern tbody tr:hover td {
        background-color: #f8fafc;
    }
    .table-modern tbody tr:hover td.td-qual-zone {
        background-color: #eff6ff !important;
    }
    .table-modern tbody tr:hover td.td-visit-zone {
        background-color: #ecfdf5 !important;
    }

    /* ช่องแสดงผลเกรด/คะแนนให้เห็นชัด */
    .select-grade {
        min-width: 68px;
        height: 36px !important;
        padding: 0.2rem 0.35rem !important;
        font-weight: 800;
        font-size: 1rem !important;
        color: #1e293b;
        border: 1.5px solid #94a3b8 !important;
        border-radius: 8px !important;
    }

    .input-grade-b {
        min-width: 150px;
        font-weight: 600;
        font-size: 0.85rem !important;
        border: 1.5px solid #94a3b8 !important;
        border-radius: 8px !important;
        line-height: 1.35;
    }

    .cell-mini-label {
        display: block;
        font-size: 0.72rem;
        font-weight: 600;
        margin-top: 4px;
        line-height: 1.1;
    }

    /* Sticky Column คอลัมน์แรก */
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

    /* Custom Badges */
    .badge-modern {
        padding: 0.45em 0.8em;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.78rem;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        white-space: nowrap;
    }
    .badge-modern-warning { background-color: #fef3c7; color: #d97706; }
    .badge-modern-success { background-color: #dcfce7; color: #15803d; }

    /* Button Action */
    .btn-action-indigo {
        background-color: var(--indigo-primary);
        color: white !important;
        border: none;
        padding: 0.3rem 0.7rem;
        border-radius: var(--radius-sm);
        font-weight: 600;
        transition: all 0.2s;
        white-space: nowrap;
    }
    .btn-action-indigo:hover {
        background-color: var(--indigo-dark);
        color: white !important;
        box-shadow: 0 2px 5px rgba(99, 102, 241, 0.4);
    }
    
    .evaluation-block {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-left: 4px solid var(--indigo-primary);
        border-radius: var(--radius-md);
        padding: 1.25rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }

    .approval-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: var(--radius-md);
        padding: 1rem;
        height: 100%;
    }

    @media (max-width: 768px) {
        .container-fluid {
            padding-left: 10px;
            padding-right: 10px;
        }
        .modern-header {
            padding: 1rem;
        }
        .card-body {
            padding: 1rem !important;
        }
        .evaluation-block {
            padding: 1rem 0.75rem;
        }
    }
</style>

<div class="container-fluid py-3 py-md-4">
    <div class="row">  
        <div class="col-12">
            <div class="card modern-card">
                <!-- Header ส่วนหัวข้อ -->
                <div class="card-header modern-header">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center text-center text-md-left">
                        <div class="w-100 text-center">
                            <h5 class="mb-1">ESSOM CO.,LTD</h5>
                            <small class="opacity-75 d-block">ใบคัดเลือกสินค้า/ผู้ขายและประเมิน (SUPPLIER QUALIFICATION AND EVALUATION)</small>
                        </div>
                        <div class="mt-2 mt-md-0 flex-shrink-0 text-center">
                            <span class="badge badge-light text-dark font-weight-bold px-2 py-1">F8411.1</span><br>
                            <small class="opacity-75">15 Aug. 19</small>
                        </div>
                    </div>             
                </div>

                <div class="card-body p-3 p-md-4">       
                    <input type="hidden" name="checkdoc" value="Update">    

                    <!-- ส่วนที่ 1: ประเภทสินค้า -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <h5 class="section-title">ประเภทสินค้า</h5>
                        </div>
                        <div class="col-12 col-sm-4 col-md-4 mb-3">
                            <label class="font-weight-500 text-secondary" for="product_selection_hd_type">ประเภทจัดซื้อ</label>
                            <select class="form-control" name="product_selection_hd_type" disabled>
                                <option value="{{$hd->product_selection_hd_type}}">{{$hd->product_selection_hd_type}}</option>
                            </select>
                        </div>
                        <div class="col-12 col-sm-4 col-md-4 mb-3">
                            <label for="product_selection_hd_group">กลุ่มสินค้า</label>
                            <select class="form-control" name="product_selection_hd_group" disabled>
                                <option value="{{$hd->product_selection_hd_group}}">{{$hd->product_selection_hd_group}}</option>
                            </select>
                        </div>
                        <div class="col-12 col-sm-4 col-md-4 mb-3">
                            <label for="product_selection_hd_department">แผนก</label>
                            <select class="form-control" name="product_selection_hd_department" disabled>
                                <option value="{{$hd->product_selection_hd_department}}">{{$hd->product_selection_hd_department}}</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <div class="row">
                                <div class="col-12 col-sm-6 col-md-3 mb-2">
                                    <label class="small text-muted font-weight-bold" for="product_type1">ประเภทที่ 1</label>
                                    <input type="text" class="form-control" name="product_type1" value="{{$hd->product_type1}}" readonly>
                                </div>
                                <div class="col-12 col-sm-6 col-md-3 mb-2">
                                    <label class="small text-muted font-weight-bold" for="product_type2">ประเภทที่ 2</label>
                                    <input type="text" class="form-control" name="product_type2" value="{{$hd->product_type2}}" readonly>
                                </div>
                                <div class="col-12 col-sm-6 col-md-3 mb-2">
                                    <label class="small text-muted font-weight-bold" for="product_type3">ประเภทที่ 3</label>
                                    <input type="text" class="form-control" name="product_type3" value="{{$hd->product_type3}}" readonly>
                                </div>
                                <div class="col-12 col-sm-6 col-md-3 mb-2">
                                    <label class="small text-muted font-weight-bold" for="product_type4">ประเภทที่ 4</label>
                                    <input type="text" class="form-control" name="product_type4" value="{{$hd->product_type4}}" readonly>
                                </div>
                            </div> 
                        </div>                                            
                    </div>

                    <hr class="my-4" style="border-color: #f1f5f9;">

                    <!-- ส่วนที่ 2: ตารางรายละเอียดผู้ขาย -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="section-title">รายละเอียดผู้ขายและการตรวจเยี่ยม</h5>
                        </div>

                        <div class="col-12 d-block d-xl-none text-muted mb-2" style="font-size: 0.82rem;">
                            <i class="fas fa-arrows-alt-h text-indigo mr-1"></i> ปัดตารางไปทางซ้าย-ขวาเพื่อดูข้อมูลผู้ขายและผลการประเมิน
                        </div>

                        <div class="col-12">
                            <div class="table-responsive-custom">
                                <table class="table table-modern table-vendor text-center" id="destroyTable">
                                    <thead>
                                        <tr>
                                            <th rowspan="2" class="sticky-col" style="width: 55px;">ลำดับ</th>
                                            <th rowspan="2" style="min-width: 250px;">รายละเอียดผู้ขายสินค้า</th>
                                            <th rowspan="2" style="min-width: 140px;">ยี่ห้อ</th>
                                            <th colspan="3" class="th-qual-main">
                                                <i class="fas fa-check-circle mr-1"></i> คุณสมบัติเบื้องต้น
                                            </th>
                                            <th colspan="3" class="th-visit-main">
                                                <i class="fas fa-building mr-1"></i> ผลการตรวจเยี่ยมสถานที่ผู้ขาย
                                            </th>
                                            <th rowspan="2" class="border-group-left" style="min-width: 150px;">หมายเหตุ</th>
                                            <th rowspan="2" style="min-width: 110px;">ไฟล์แนบ</th>
                                        </tr>
                                        <tr>
                                            <th class="th-qual-sub border-group-left" style="min-width: 85px;">(A)</th>
                                            <th class="th-qual-sub" style="min-width: 160px;">(B)</th>
                                            <th class="th-qual-sub" style="min-width: 85px;">(C)</th>
                                            <th class="th-visit-sub border-group-left" style="min-width: 85px;">ระบบ</th>
                                            <th class="th-visit-sub" style="min-width: 85px;">บุคลากร</th>
                                            <th class="th-visit-sub" style="min-width: 85px;">เครื่องมือ</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($dt as $item)
                                            <tr>
                                                <td class="sticky-col font-weight-bold">
                                                    {{$item->product_selection_dt_listno}}
                                                    <input type="hidden" name="product_selection_dt_id[]" value="{{$item->product_selection_dt_id}}">
                                                </td>
                                                <td class="p-2 text-left">
                                                    <input class="form-control form-control-sm mb-1" name="product_selection_dt_vendor[]" value="{{$item->product_selection_dt_vendor}}" readonly>
                                                    <input class="form-control form-control-sm mb-1" name="product_selection_dt_vendor_name[]" value="{{$item->product_selection_dt_vendor_name}}" readonly>
                                                    <div class="row no-gutters mb-1">
                                                        <div class="col-6 pr-1">
                                                            <input class="form-control form-control-sm" name="product_selection_dt_vendor_tel[]" value="{{$item->product_selection_dt_vendor_tel}}" readonly>
                                                        </div>
                                                        <div class="col-6 pl-1">
                                                            <input class="form-control form-control-sm" name="product_selection_dt_vendor_email[]" value="{{$item->product_selection_dt_vendor_email}}" readonly>
                                                        </div>
                                                    </div>
                                                    <input class="form-control form-control-sm" name="product_selection_dt_vendor_remark[]" value="{{$item->product_selection_dt_vendor_remark}}" readonly>
                                                </td>
                                                <td>
                                                    <textarea class="form-control form-control-sm" name="product_selection_dt_brand[]" rows="5" readonly>{{$item->product_selection_dt_brand}}</textarea>                                      
                                                </td>

                                                <!-- โซนคุณสมบัติเบื้องต้น -->
                                                <td class="td-qual-zone border-group-left">
                                                    <select class="form-control form-control-sm text-center select-grade mx-auto" name="product_selection_hd_grade_a[]" disabled>
                                                        <option value="1" {{ $item->product_selection_hd_grade_a ? 'selected' : '' }}>/</option>
                                                        <option value="0" {{ !$item->product_selection_hd_grade_a ? 'selected' : '' }}>-</option>
                                                    </select>
                                                    <span class="cell-mini-label text-info">(A) ตรงสเปก</span>
                                                </td>
                                                <td class="td-qual-zone">
                                                    <textarea class="form-control form-control-sm text-left input-grade-b mx-auto" rows="5" name="product_selection_hd_grade_b[]" readonly>{{$item->product_selection_hd_grade_b}}</textarea>
                                                    <span class="cell-mini-label text-info">(B) มาตรฐาน</span>
                                                </td>
                                                <td class="td-qual-zone">
                                                    <select class="form-control form-control-sm text-center select-grade mx-auto" name="product_selection_hd_grade_c[]" disabled>
                                                        <option value="1" {{ $item->product_selection_hd_grade_c ? 'selected' : '' }}>/</option>
                                                        <option value="0" {{ !$item->product_selection_hd_grade_c ? 'selected' : '' }}>-</option>
                                                    </select>
                                                    <span class="cell-mini-label text-info">(C) ยอมรับ</span>
                                                </td>

                                                <!-- โซนผลการตรวจเยี่ยมสถานที่ผู้ขาย -->
                                                <td class="td-visit-zone border-group-left">
                                                    <select class="form-control form-control-sm text-center select-grade mx-auto" name="product_selection_hd_results1[]" disabled>
                                                        <option value="1" {{ $item->product_selection_hd_results1 ? 'selected' : '' }}>/</option>
                                                        <option value="0" {{ !$item->product_selection_hd_results1 ? 'selected' : '' }}>-</option>
                                                    </select>
                                                    <span class="cell-mini-label text-success">ระบบ</span>
                                                </td>
                                                <td class="td-visit-zone">
                                                    <select class="form-control form-control-sm text-center select-grade mx-auto" name="product_selection_hd_results2[]" disabled>
                                                        <option value="1" {{ $item->product_selection_hd_results2 ? 'selected' : '' }}>/</option>
                                                        <option value="0" {{ !$item->product_selection_hd_results2 ? 'selected' : '' }}>-</option>
                                                    </select>
                                                    <span class="cell-mini-label text-success">บุคลากร</span>
                                                </td>
                                                <td class="td-visit-zone">
                                                    <select class="form-control form-control-sm text-center select-grade mx-auto" name="product_selection_hd_results3[]" disabled>
                                                        <option value="1" {{ $item->product_selection_hd_results3 ? 'selected' : '' }}>/</option>
                                                        <option value="0" {{ !$item->product_selection_hd_results3 ? 'selected' : '' }}>-</option>
                                                    </select>
                                                    <span class="cell-mini-label text-success">เครื่องมือ</span>
                                                </td>

                                                <td class="border-group-left">
                                                    <input class="form-control form-control-sm" name="product_selection_dt_remark[]" value="{{$item->product_selection_dt_remark}}" readonly>
                                                </td>
                                                <td>
                                                    @if ($item->product_selection_dt_file)
                                                        <a href="{{asset($item->product_selection_dt_file)}}" target="_blank" class="text-indigo font-weight-600 small">
                                                            <i class="fas fa-file-alt"></i> เปิดไฟล์
                                                        </a>
                                                    @else
                                                        <span class="text-muted small">-</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="col-12 mt-3">
                            <div class="p-3" style="background-color: #f0f9ff; border: 1px solid #bae6fd; border-radius: 10px; font-size: 0.88rem; color: #0369a1;">
                                <i class="fas fa-info-circle mr-1"></i> <strong>คำอธิบายเกณฑ์คุณสมบัติเบื้องต้น:</strong> 
                                (A) คุณสมบัติสินค้าตรงความต้องการ, 
                                (B) มาตรฐานของสินค้าบริการ, 
                                (C) สินค้า/บริการเป็นที่ยอมรับ
                            </div>
                        </div>
                    </div>

                    <!-- ส่วนที่ 3: ใบประเมินสินค้าแยกตามรายการผู้ขาย -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="section-title">ใบประเมินสินค้า/ผู้ขาย</h5>
                        </div>
                        <div class="col-12">
                            @foreach ($sub as $vendorListNo => $items)
                                <div class="evaluation-block mb-4">
                                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                                        <h6 class="font-weight-bold text-indigo mb-0">
                                            <i class="fas fa-clipboard-check mr-2"></i>ใบประเมินลำดับที่ {{ $vendorListNo }}
                                        </h6>
                                        <span class="d-block d-lg-none text-muted" style="font-size: 0.75rem;">
                                            <i class="fas fa-arrows-alt-h"></i> ปัดซ้าย-ขวาเพื่อดูผลประเมิน
                                        </span>
                                    </div>

                                    <div class="table-responsive-custom">
                                        <table class="table table-modern table-eval table-sm text-center mb-0">
                                            <thead>
                                                <tr>
                                                    <th rowspan="2" class="sticky-col" style="width: 55px;">ลำดับ</th>
                                                    <th rowspan="2" class="text-left sticky-col" style="left: 55px; min-width: 210px;">รายการประเมิน</th>
                                                    <th colspan="3">(1) คุณภาพสินค้า</th>
                                                    <th colspan="3">(2) ความเรียบร้อย</th>
                                                    <th colspan="3">(3) การบริการ</th>
                                                    <th colspan="3">(4) หลังการขาย</th>
                                                </tr>
                                                <tr>
                                                    <th class="small" style="background:#f0fdf4!important; color:#166534!important;">ดี</th>
                                                    <th class="small" style="background:#fefce8!important; color:#854d0e!important;">พอใช้</th>
                                                    <th class="small" style="background:#fef2f2!important; color:#991b1b!important;">ไม่ดี</th>

                                                    <th class="small" style="background:#f0fdf4!important; color:#166534!important;">ดี</th>
                                                    <th class="small" style="background:#fefce8!important; color:#854d0e!important;">พอใช้</th>
                                                    <th class="small" style="background:#fef2f2!important; color:#991b1b!important;">ไม่ดี</th>

                                                    <th class="small" style="background:#f0fdf4!important; color:#166534!important;">ดี</th>
                                                    <th class="small" style="background:#fefce8!important; color:#854d0e!important;">พอใช้</th>
                                                    <th class="small" style="background:#fef2f2!important; color:#991b1b!important;">ไม่ดี</th>

                                                    <th class="small" style="background:#f0fdf4!important; color:#166534!important;">ดี</th>
                                                    <th class="small" style="background:#fefce8!important; color:#854d0e!important;">พอใช้</th>
                                                    <th class="small" style="background:#fef2f2!important; color:#991b1b!important;">ไม่ดี</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($items as $item)
                                                    <tr>
                                                        <td class="sticky-col font-weight-bold">{{ $item->product_selection_sub_listno }}</td>
                                                        <td class="text-left font-weight-500 sticky-col" style="left: 55px; white-space: nowrap;">
                                                            {{ $item->product_selection_sub_name }}
                                                            <input type="hidden" name="product_selection_sub_id[]" value="{{ $item->product_selection_sub_id }}">
                                                        </td>

                                                        @for ($group = 1; $group <= 4; $group++)
                                                            @for ($grade = 1; $grade <= 3; $grade++)
                                                                @php
                                                                    $field = "product_selection_hd_results{$group}_{$grade}";
                                                                @endphp
                                                                <td>
                                                                    <select class="form-control form-control-sm text-center select-grade mx-auto" style="min-width: 54px; height: 34px !important;" name="{{ $field }}[]" disabled>
                                                                        <option value="1" {{ $item->$field == 1 ? 'selected' : '' }}>/</option>
                                                                        <option value="0" {{ $item->$field == 0 ? 'selected' : '' }}>-</option>
                                                                    </select>
                                                                </td>
                                                            @endfor
                                                        @endfor
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- ส่วนที่ 4: หมายเหตุเพิ่มเติม -->
                    <div class="row mb-4">
                        <div class="col-6 mb-3">
                                <label class="font-weight-500 text-secondary" for="product_selection_hd_remark">หมายเหตุเพิ่มเติม (ผู้ประเมินสินค้า)</label>
                                <textarea class="form-control" name="product_selection_hd_remark" rows="3" placeholder="ระบุหมายเหตุการประเมินที่นี่...">{{ $hd->product_selection_hd_remark }}</textarea>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="font-weight-500 text-secondary" for="product_selection_hd_remark1">หมายเหตุเพิ่มเติม (ผู้ประเมินบริการ)</label>
                                <textarea class="form-control" name="product_selection_hd_remark1" rows="3" placeholder="ระบุหมายเหตุการประเมินที่นี่...">{{ $hd->product_selection_hd_remark1 }}</textarea>
                            </div>                    
                    </div>

                    <!-- ส่วนที่ 5: ลายเซ็นและการอนุมัติ -->
                    <div class="row p-2 p-md-3 bg-light rounded border">
                        <!-- จัดทำโดย -->
                        <div class="col-12 col-md-6 col-lg-4 mb-3">
                            <div class="approval-card">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="font-weight-bold text-dark m-0">จัดทำโดย</label>
                                    <span class="badge-modern badge-modern-success"><i class="fas fa-pen"></i> จัดทำแล้ว</span>
                                </div>
                                <input class="form-control mb-2" name="requested_by" value="{{$hd->requested_by}}" readonly>
                                <label class="small text-muted mb-1">วันที่จัดทำ</label>
                                <input class="form-control" type="date" name="requested_date" value="{{$hd->requested_date}}" readonly>
                            </div>
                        </div>

                        <!-- ทบทวนโดย -->
                        <div class="col-12 col-md-6 col-lg-4 mb-3">
                            <div class="approval-card">
                                <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                    <label class="font-weight-bold text-dark m-0">ทบทวนโดย</label>
                                    @if ($hd->reviewed_status == "N")
                                        @if ($hd->reviewed_by == auth()->user()->name)
                                            <a href="javascript:void(0)" class="btn-action-indigo btn-sm" onclick="confirmApp('{{ $hd->product_selection_hd_id }}','reviewed')">
                                                <i class="fas fa-check mr-1"></i> อนุมัติ
                                            </a>
                                        @else
                                            <span class="badge-modern badge-modern-warning"><i class="fas fa-clock"></i> รอดำเนินการ</span>
                                        @endif                           
                                    @else
                                        <span class="badge-modern badge-modern-success"><i class="fas fa-check-circle"></i> เรียบร้อย</span>
                                         <a href="javascript:void(0)" class="btn-action-indigo btn-sm" onclick="confirmApp('{{ $hd->product_selection_hd_id }}','reviewed')">
                                                <i class="fas fa-check mr-1"></i> อนุมัติ
                                            </a>
                                    @endif
                                </div>
                                <input class="form-control mb-2" name="reviewed_by" value="{{$hd->reviewed_by}}" readonly>
                                <label class="small text-muted mb-1">วันที่ทบทวน</label>
                                <input
    id="date_reviewed_{{ $hd->product_selection_hd_id }}"
    class="form-control"
    type="date"
    name="reviewed_date"
    value="{{ $hd->reviewed_date ? \Carbon\Carbon::parse($hd->reviewed_date)->format('Y-m-d') : '' }}"
    {{ $hd->reviewed_status != 'N' ? 'readonly' : '' }}
>
                            </div>
                        </div> 

                        <!-- อนุมัติโดย (ขั้นแรก) -->
                        <div class="col-12 col-md-6 col-lg-4 mb-3">
                            <div class="approval-card">
                                <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                    <label class="font-weight-bold text-dark m-0">อนุมัติโดย</label>
                                    @if ($hd->approved_status1 == "N")
                                        @if ($hd->approved_by1 == auth()->user()->name)
                                            @if ($hd->reviewed_status == "Y")
                                                <a href="javascript:void(0)" class="btn-action-indigo btn-sm" onclick="confirmApp('{{ $hd->product_selection_hd_id }}','approved1')">
                                                    <i class="fas fa-check mr-1"></i> อนุมัติ
                                                </a> 
                                            @endif
                                           
                                        @else
                                            <span class="badge-modern badge-modern-warning"><i class="fas fa-clock"></i> รอดำเนินการ</span>
                                        @endif
                                    @else
                                        <span class="badge-modern badge-modern-success"><i class="fas fa-check-circle"></i> เรียบร้อย</span>
                                        @if ($hd->reviewed_status == "Y")
                                                <a href="javascript:void(0)" class="btn-action-indigo btn-sm" onclick="confirmApp('{{ $hd->product_selection_hd_id }}','approved1')">
                                                    <i class="fas fa-check mr-1"></i> อนุมัติ
                                                </a> 
                                            @endif
                                    @endif
                                </div>
                                <input class="form-control mb-2" name="approved_by1" value="{{$hd->approved_by1}}" readonly>
                                <label class="small text-muted mb-1">วันที่อนุมัติ</label>
                                <input
    id="date_approved1_{{ $hd->product_selection_hd_id }}"
    class="form-control"
    type="date"
    name="approved_date1"
    value="{{ $hd->approved_date1 ? \Carbon\Carbon::parse($hd->approved_date1)->format('Y-m-d') : '' }}"
    {{ $hd->approved_status1 != 'N' ? 'readonly' : '' }}
>
                            </div>
                        </div>                       

                        <!-- ผู้ประเมินสินค้า -->
                        <div class="col-12 col-md-6 col-lg-4 mb-3">
                            <div class="approval-card">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="font-weight-bold text-dark m-0">ผู้ประเมินสินค้า</label>
                                </div>
                                <input class="form-control mb-2" name="assessor_by" value="{{$hd->assessor_by}}" readonly>
                                <label class="small text-muted mb-1">วันที่ประเมิน</label>
                                <input class="form-control" type="date" name="assessor_date" value="{{$hd->assessor_date }}">
                            </div>
                        </div>

                        <!-- ผู้ประเมินบริการ -->
                        <div class="col-12 col-md-6 col-lg-4 mb-3">
                            <div class="approval-card">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="font-weight-bold text-dark m-0">ผู้ประเมินบริการ</label>
                                </div>
                                <input class="form-control mb-2" name="purchase_by" value="{{$hd->purchase_by}}" readonly>
                                <label class="small text-muted mb-1">วันที่ประเมิน</label>
                                <input class="form-control" type="date" name="purchase_date" value="{{$hd->purchase_date }}">
                            </div>
                        </div>

                        <!-- ผู้อนุมัติขั้นสุดท้าย -->
                        <div class="col-12 col-md-6 col-lg-4 mb-3">
                            <div class="approval-card">
                                <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                    <label class="font-weight-bold text-dark m-0">ผู้อนุมัติขั้นสุดท้าย</label>
                                    @if ($hd->approved_status2 == "N")
                                        @if ($hd->approved_by2 == auth()->user()->name)
                                            @if ($hd->reviewed_status == "Y" && $hd->approved_status1 == "Y")
                                            <a href="javascript:void(0)" class="btn-action-indigo btn-sm" onclick="confirmApp('{{ $hd->product_selection_hd_id }}','approved2')">
                                                <i class="fas fa-check mr-1"></i> อนุมัติ
                                            </a>
                                            @endif     
                                        @else
                                            <span class="badge-modern badge-modern-warning"><i class="fas fa-clock"></i> รอดำเนินการ</span>
                                        @endif                                
                                    @else
                                        <span class="badge-modern badge-modern-success"><i class="fas fa-check-circle"></i> เรียบร้อย</span>
                                        @if ($hd->reviewed_status == "Y" && $hd->approved_status1 == "Y")
                                            <a href="javascript:void(0)" class="btn-action-indigo btn-sm" onclick="confirmApp('{{ $hd->product_selection_hd_id }}','approved2')">
                                                <i class="fas fa-check mr-1"></i> อนุมัติ
                                            </a>
                                        @endif     
                                    @endif
                                </div>
                                <input class="form-control mb-2" name="approved_by2" value="{{$hd->approved_by2}}" readonly>
                                <label class="small text-muted mb-1">วันที่อนุมัติ</label>
                              <input
    id="date_approved2_{{ $hd->product_selection_hd_id }}"
    class="form-control"
    type="date"
    name="approved_date2"
    value="{{ $hd->approved_date2 ? \Carbon\Carbon::parse($hd->approved_date2)->format('Y-m-d') : '' }}"
    {{ $hd->approved_status2 != 'N' ? 'readonly' : '' }}
>
                            </div>
                        </div>                 
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scriptjs')
<!-- Sweet Alerts js -->
<script src="{{ asset('assets/plugins/sweetalert2/sweetalert2.min.js') }}"></script>
<script>
function confirmApp(id, step) {
    const dateEl = document.getElementById('date_' + step + '_' + id);
    const selectedDate = dateEl ? dateEl.value : '';

    if (!selectedDate) {
        Swal.fire('แจ้งเตือน', 'กรุณาเลือกวันที่ก่อนยืนยันการดำเนินการ', 'warning');
        return;
    }

    Swal.fire({
        title: 'ยืนยันการดำเนินการ?',
        text: 'คุณต้องการยืนยันขั้นตอน ' + step + ' วันที่ ' + selectedDate + ' ใช่หรือไม่',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#6366f1',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'ยืนยัน',
        cancelButtonText: 'ยกเลิก'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch("/ApprovedProductSelectionHd", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    refid: id,
                    status: step,
                    selected_date: selectedDate
                })
            })
            .then(async (response) => {
                const data = await response.json();
                if (!response.ok) {
                    throw new Error(data.message || 'เกิดข้อผิดพลาดในการอัปเดต');
                }
                return data;
            })
            .then((data) => {
                if (data.status) {
                    Swal.fire('สำเร็จ', data.message, 'success').then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('ผิดพลาด', data.message || 'ไม่สามารถบันทึกข้อมูลได้', 'error');
                }
            })
            .catch((error) => {
                console.error('Error:', error);
                Swal.fire('ผิดพลาด', error.message || 'เกิดข้อผิดพลาดในการเชื่อมต่อเซิร์ฟเวอร์', 'error');
            });
        }
    });
}
</script>
@endpush