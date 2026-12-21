@extends('layouts.main')
@section('content')

<link href="{{ asset('assets/plugins/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
<style>
    /* Modern Indigo Theme Customization */
    :root {
        --primary-indigo: #4f46e5;
        --primary-hover: #4338ca;
        --light-indigo: #e0e7ff;
        --dark-indigo: #312e81;
        --border-radius-sm: 8px;
        --border-radius-md: 12px;
    }

    body {
        background-color: #f8fafc;
    }

    .custom-card {
        border: none;
        border-radius: var(--border-radius-md);
        box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05), 0 2px 4px -2px rgb(0 0 0 / 0.05);
        background: #ffffff;
        overflow: hidden;
    }

    .custom-card-header {
        background: linear-gradient(135deg, var(--dark-indigo) 0%, var(--primary-indigo) 100%);
        color: #ffffff;
        padding: 1.25rem 1.5rem;
        border-bottom: none;
    }

    .custom-card-header h5 {
        font-weight: 700;
        letter-spacing: 0.5px;
        margin: 0;
    }

    .section-title {
        color: var(--dark-indigo);
        border-left: 4px solid var(--primary-indigo);
        padding-left: 10px;
        font-weight: 600;
        margin-bottom: 1rem;
    }

    .form-control, .form-control-file, .select2-container .select2-selection--single {
        border-radius: var(--border-radius-sm) !important;
        border: 1px solid #cbd5e1 !important;
        padding: 0.45rem 0.75rem;
        height: auto;
        transition: all 0.2s ease-in-out;
    }

    .form-control:focus {
        border-color: var(--primary-indigo) !important;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15) !important;
    }

    /* Responsive Table Wrapper */
    .table-responsive-custom {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        border-radius: var(--border-radius-sm);
        border: 1px solid #cbd5e1;
    }

    .table-modern {
        border-collapse: separate;
        border-spacing: 0;
        width: 100%;
        margin-bottom: 0;
    }

    .table-vendor {
        min-width: 1320px;
    }

    .table-eval {
        min-width: 920px;
    }

    .table-modern thead th {
        background-color: var(--light-indigo);
        color: var(--dark-indigo);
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

    /* ปรับขนาดช่องเลือกเกรดให้เด่นชัด */
    .select-grade {
        min-width: 70px;
        height: 36px !important;
        padding: 0.2rem 0.35rem !important;
        font-weight: 800;
        font-size: 1rem !important;
        color: #1e293b;
        border: 1.5px solid #94a3b8 !important;
        border-radius: 8px !important;
        background-color: #ffffff;
    }

    .input-grade-b {
        min-width: 92px;
        height: 36px !important;
        font-weight: 600;
        font-size: 0.9rem !important;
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

    /* Sticky Column คอลัมน์แรก */
    .sticky-col {
        position: sticky;
        left: 0;
        z-index: 2;
        background-color: #ffffff !important;
        box-shadow: 2px 0 6px rgba(0,0,0,0.06);
    }
    thead .sticky-col {
        background-color: var(--light-indigo) !important;
        z-index: 3;
    }

    /* Buttons */
    .btn-indigo {
        background-color: var(--primary-indigo);
        color: white;
        border-radius: var(--border-radius-sm);
        padding: 0.55rem 1.25rem;
        font-weight: 500;
        border: none;
        transition: background-color 0.2s;
    }

    .btn-indigo:hover {
        background-color: var(--primary-hover);
        color: white;
    }

    .btn-add-row {
        background-color: var(--light-indigo);
        color: var(--primary-indigo);
        border: 1px dashed var(--primary-indigo);
        border-radius: var(--border-radius-sm);
        font-weight: 600;
        transition: all 0.2s;
    }

    .btn-add-row:hover {
        background-color: var(--primary-indigo);
        color: white;
    }

    .evaluation-block {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-left: 4px solid var(--primary-indigo);
        border-radius: var(--border-radius-md);
        padding: 1.25rem;
        box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1);
    }

    .select2-container--default .select2-selection--single {
        height: 40px !important;
        display: flex;
        align-items: center;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 38px !important;
    }

    @media (max-width: 768px) {
        .container-fluid {
            padding-left: 10px;
            padding-right: 10px;
        }
        .custom-card-header {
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
            <div class="card custom-card">
                <div class="card-header custom-card-header">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center text-center text-md-left">
                        <div class="w-100 text-center">
                            <h5 class="mb-1">ESSOM CO.,LTD</h5>
                            <small class="opacity-75 d-block">ใบคัดเลือกสินค้า/ผู้ขายและประเมิน (SUPPLIER QUALIFICATION AND EVALUATION)</small>
                        </div>
                        <div class="mt-2 mt-md-0 flex-shrink-0 text-center">
                            <span class="badge badge-light text-dark px-2 py-1">F8411.1</span><br>
                            <small class="opacity-75">15 Aug. 19</small>
                        </div>
                    </div>             
                </div>
                
                <div class="card-body p-3 p-md-4">       
                   <form method="POST" class="form-horizontal" action="{{ route('product-selection.evaluation.update', $hd->product_selection_hd_id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                        <div class="row mb-3">
                            <div class="col-12">
                                <h5 class="section-title">ประเภทสินค้า</h5>
                                <input type="hidden" name="checkdoc" value="Evaluation">  
                            </div>
                            <div class="col-12 col-sm-4 col-md-4 mb-3">
                                <label class="font-weight-500 text-secondary" for="product_selection_hd_type">ประเภทจัดซื้อ</label>
                                <select class="form-control" name="product_selection_hd_type">
                                    <option value="{{$hd->product_selection_hd_type}}">{{$hd->product_selection_hd_type}}</option>
                                    <option value="โรงงาน">โรงงาน</option>
                                    <option value="สำนักงาน-การศึกษา">สำนักงาน-การศึกษา</option>
                                    <option value="สำนักงาน-ขายอุตสาหกรรม">สำนักงาน-ขายอุตสาหกรรม</option>
                                    <option value="สำนักงาน-ส่วนกลาง">สำนักงาน-ส่วนกลาง</option>
                                    <option value="ต่างประเทศ">ต่างประเทศ</option>
                                </select>
                            </div>
                            <div class="col-12 col-sm-4 col-md-4 mb-3">
                                <label for="product_selection_hd_group">กลุ่มสินค้า</label>
                                <select class="form-control" name="product_selection_hd_group">
                                    <option value="{{$hd->product_selection_hd_group}}">{{$hd->product_selection_hd_group}}</option>
                                    <option value="สินค้า">สินค้า</option>
                                    <option value="บริการ">บริการ</option>
                                </select>
                            </div>
                            <div class="col-12 col-sm-4 col-md-4 mb-3">
                                <label for="product_selection_hd_department">แผนก</label>
                                <select class="form-control" name="product_selection_hd_department">
                                    <option value="{{$hd->product_selection_hd_department}}">{{$hd->product_selection_hd_department}}</option>
                                    @foreach ($dep as $item)
                                        <option value="{{$item->ms_department_name}}">{{$item->ms_department_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-12 col-sm-6 col-md-3 mb-2">
                                        <label class="small text-muted">ประเภทที่ 1 <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="product_type1" value="{{$hd->product_type1}}" required>
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-3 mb-2">
                                        <label class="small text-muted">ประเภทที่ 2</label>
                                        <input type="text" class="form-control" name="product_type2" value="{{$hd->product_type2}}">
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-3 mb-2">
                                        <label class="small text-muted">ประเภทที่ 3</label>
                                        <input type="text" class="form-control" name="product_type3" value="{{$hd->product_type3}}">
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-3 mb-2">
                                        <label class="small text-muted">ประเภทที่ 4</label>
                                        <input type="text" class="form-control" name="product_type4" value="{{$hd->product_type4}}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4" style="border-color: #f1f5f9;">

                        <div class="row mb-4">
                            <div class="col-12 d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                <h5 class="section-title mb-0">รายละเอียดผู้ขายและการตรวจเยี่ยม</h5>
                                <button type="button" class="btn btn-sm btn-add-row px-3" onclick="addRow()">
                                    <i class="fas fa-plus mr-1"></i> เพิ่มแถวผู้ขาย
                                </button>
                            </div>

                            <div class="col-12 d-block d-xl-none text-muted mb-2" style="font-size: 0.82rem;">
                                <i class="fas fa-arrows-alt-h text-indigo mr-1"></i> ปัดตารางไปทางซ้าย-ขวาเพื่อดูและแก้ไขข้อมูลให้ครบทุกช่อง
                            </div>
                            
                            <div class="col-12">
                                <div class="table-responsive-custom">
                                    <table class="table table-modern table-vendor text-center" id="destroyTable">
                                        <thead>
                                            <tr>
                                                <th rowspan="2" class="sticky-col" style="width: 55px;">ลำดับ</th>
                                                <th rowspan="2" style="min-width: 260px;">รายละเอียดผู้ขายสินค้า</th>
                                                <th rowspan="2" style="min-width: 140px;">ยี่ห้อ</th>
                                                <th colspan="3" class="th-qual-main">
                                                    <i class="fas fa-check-circle mr-1"></i> คุณสมบัติเบื้องต้น
                                                </th>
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
                                        <tbody id="dtExisting">
                                            @foreach ($dt as $item)
                                                <tr>
                                                    <td class="sticky-col font-weight-bold">
                                                        <span class="row-number">{{$item->product_selection_dt_listno}}</span>
                                                        <input type="hidden" name="product_selection_dt_listno[]" value="{{$item->product_selection_dt_listno}}">
                                                        <input type="hidden" name="product_selection_dt_id[]" value="{{$item->product_selection_dt_id}}">
                                                    </td>
                                                    <td class="text-left p-2">
                                                        <input class="form-control form-control-sm mb-1" name="product_selection_dt_vendor[]" value="{{$item->product_selection_dt_vendor}}" placeholder="ชื่อบริษัท">
                                                        <input class="form-control form-control-sm mb-1" name="product_selection_dt_vendor_name[]" value="{{$item->product_selection_dt_vendor_name}}" placeholder="ผู้ติดต่อ">
                                                        <div class="row no-gutters mb-1">
                                                            <div class="col-6 pr-1">
                                                                <input class="form-control form-control-sm" name="product_selection_dt_vendor_tel[]" value="{{$item->product_selection_dt_vendor_tel}}" placeholder="เบอร์โทร">
                                                            </div>
                                                            <div class="col-6 pl-1">
                                                                <input class="form-control form-control-sm" name="product_selection_dt_vendor_email[]" value="{{$item->product_selection_dt_vendor_email}}" placeholder="อีเมล">
                                                            </div>
                                                        </div>
                                                        <input class="form-control form-control-sm" name="product_selection_dt_vendor_remark[]" value="{{$item->product_selection_dt_vendor_remark}}" placeholder="ข้อมูลเพิ่มเติม">
                                                    </td>
                                                    <td>
                                                        <textarea class="form-control form-control-sm" name="product_selection_dt_brand[]" rows="5" placeholder="ยี่ห้อสินค้า">{{$item->product_selection_dt_brand}}</textarea>                                       
                                                    </td>

                                                    <!-- โซนคุณสมบัติเบื้องต้น -->
                                                    <td class="td-qual-zone border-group-left">
                                                        <select class="form-control form-control-sm text-center select-grade mx-auto" name="product_selection_hd_grade_a[]">
                                                            <option value="0" {{ !$item->product_selection_hd_grade_a ? 'selected' : '' }}>-</option>
                                                            <option value="1" {{ $item->product_selection_hd_grade_a ? 'selected' : '' }}>/</option>
                                                        </select>
                                                        <span class="cell-mini-label text-info">(A) ตรงสเปก</span>
                                                    </td>
                                                    <td class="td-qual-zone">
                                                        <textarea type="text" class="form-control form-control-sm" name="product_selection_hd_grade_b[]" rows="5" placeholder="ระบุ...">{{$item->product_selection_hd_grade_b}}</textarea>
                                                        <span class="cell-mini-label text-info">(B) มาตรฐาน</span>
                                                    </td>
                                                    <td class="td-qual-zone">
                                                        <select class="form-control form-control-sm text-center select-grade mx-auto" name="product_selection_hd_grade_c[]">
                                                            <option value="0" {{ !$item->product_selection_hd_grade_c ? 'selected' : '' }}>-</option>
                                                            <option value="1" {{ $item->product_selection_hd_grade_c ? 'selected' : '' }}>/</option>
                                                        </select>
                                                        <span class="cell-mini-label text-info">(C) ยอมรับ</span>
                                                    </td>

                                                    <!-- โซนผลการตรวจเยี่ยมสถานที่ผู้ขาย -->
                                                    <td class="td-visit-zone border-group-left">
                                                        <select class="form-control form-control-sm text-center select-grade mx-auto" name="product_selection_hd_results1[]">
                                                            <option value="0" {{ !$item->product_selection_hd_results1 ? 'selected' : '' }}>-</option>
                                                            <option value="1" {{ $item->product_selection_hd_results1 ? 'selected' : '' }}>/</option>
                                                        </select>
                                                        <span class="cell-mini-label text-success">ระบบ</span>
                                                    </td>
                                                    <td class="td-visit-zone">
                                                        <select class="form-control form-control-sm text-center select-grade mx-auto" name="product_selection_hd_results2[]">
                                                            <option value="0" {{ !$item->product_selection_hd_results2 ? 'selected' : '' }}>-</option>
                                                            <option value="1" {{ $item->product_selection_hd_results2 ? 'selected' : '' }}>/</option>
                                                        </select>
                                                        <span class="cell-mini-label text-success">บุคลากร</span>
                                                    </td>
                                                    <td class="td-visit-zone">
                                                        <select class="form-control form-control-sm text-center select-grade mx-auto" name="product_selection_hd_results3[]">
                                                            <option value="0" {{ !$item->product_selection_hd_results3 ? 'selected' : '' }}>-</option>
                                                            <option value="1" {{ $item->product_selection_hd_results3 ? 'selected' : '' }}>/</option>
                                                        </select>
                                                        <span class="cell-mini-label text-success">เครื่องมือ</span>
                                                    </td>

                                                    <td class="border-group-left">
                                                        <input class="form-control form-control-sm" name="product_selection_dt_remark[]" value="{{$item->product_selection_dt_remark}}" placeholder="หมายเหตุ">
                                                    </td>
                                                    <td>
                                                        <input type="file" class="form-control-file mb-1" name="product_selection_dt_file[]" style="font-size: 0.75rem; max-width: 150px;">
                                                        @if ($item->product_selection_dt_file)
                                                            <a href="{{asset($item->product_selection_dt_file)}}" target="_blank" class="text-indigo small font-weight-600">
                                                                <i class="fas fa-file-alt"></i> ดูไฟล์แนบ
                                                            </a>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <a href="javascript:void(0)" class="btn btn-outline-danger btn-sm" onclick="confirmDel('{{ $item->product_selection_dt_id }}')">
                                                            <i class="fas fa-trash"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tbody id="dt"></tbody>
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

                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="section-title">การประเมินสินค้าและผู้ขาย</h5>
                            </div>
                            <div class="col-12">
                                @foreach ($sub as $vendorListNo => $items)
                                    <div class="evaluation-block mb-4" data-index="{{ $vendorListNo }}">
                                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                                            <h6 class="text-indigo font-weight-bold mb-0">
                                                <i class="fas fa-clipboard-check mr-2"></i>ใบประเมินผู้ขายลำดับที่ <span class="eval-title-number">{{ $vendorListNo }}</span>
                                            </h6>
                                            <span class="d-block d-lg-none text-muted" style="font-size: 0.75rem;">
                                                <i class="fas fa-arrows-alt-h"></i> ปัดซ้าย-ขวาเพื่อประเมิน
                                            </span>
                                        </div>

                                        <div class="table-responsive-custom">
                                            <table class="table table-modern table-eval table-sm text-center mb-0">
                                                <thead>
                                                    <tr>
                                                        <th rowspan="2" class="sticky-col" style="width: 55px;">ลำดับ</th>
                                                        <th rowspan="2" class="text-left sticky-col" style="left: 55px; min-width: 200px;">รายการประเมิน</th>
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
                                                                        <select class="form-control form-control-sm text-center select-grade mx-auto" style="min-width: 54px; height: 34px !important;" name="{{ $field }}[]">
                                                                            <option value="0" {{ $item->$field == 0 ? 'selected' : '' }}>-</option>
                                                                            <option value="1" {{ $item->$field == 1 ? 'selected' : '' }}>/</option>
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

                                <div id="evaluationContainer"></div>
                            </div>
                        </div>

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

                        <div class="row p-3 bg-light rounded-lg border">
                            <div class="col-12 col-md-6 col-lg-4 mb-3">
                                <label class="font-weight-bold text-dark">จัดทำโดย</label>
                                <input class="form-control bg-white" name="requested_by" value="{{ $hd->requested_by ?? auth()->user()->name }}" readonly>
                                <label class="small text-muted mt-2">วันที่จัดทำ</label>
                                <input class="form-control" type="date" name="requested_date" value="{{ old('requested_date', $hd->requested_date ? \Carbon\Carbon::parse($hd->requested_date)->format('Y-m-d') : now()->format('Y-m-d')) }}" required>
                            </div>

                            <div class="col-12 col-md-6 col-lg-4 mb-3">
                                <label class="font-weight-bold text-dark">ทบทวนโดย</label>
                                <select class="form-control receiver-select" name="reviewed_by">
                                    <option value=""></option>
                                    @foreach ($emp as $item)
                                        <option value="{{ $item->ms_employee_fullname }}" {{ $hd->reviewed_by == $item->ms_employee_fullname ? 'selected' : '' }}>{{ $item->ms_employee_fullname }}</option>
                                    @endforeach
                                </select>
                                <label class="small text-muted mt-2">วันที่ทบทวน</label>
                                <input class="form-control bg-white" type="date" name="reviewed_date" value="{{ $hd->reviewed_date ? \Carbon\Carbon::parse($hd->reviewed_date)->format('Y-m-d') : '' }}">
                            </div>

                            <div class="col-12 col-md-6 col-lg-4 mb-3">
                                <label class="font-weight-bold text-dark">อนุมัติโดย (จัดซื้อ)</label>
                                <select class="form-control receiver-select" name="approved_by1">
                                    <option value=""></option>
                                    @foreach ($emp as $item)
                                        <option value="{{ $item->ms_employee_fullname }}" {{ $hd->approved_by1 == $item->ms_employee_fullname ? 'selected' : '' }}>{{ $item->ms_employee_fullname }}</option>
                                    @endforeach
                                </select>
                                <label class="small text-muted mt-2">ผู้อนุมัติวันที่</label>
                                <input class="form-control bg-white" type="date" name="approved_date1" value="{{ $hd->approved_date1 ? \Carbon\Carbon::parse($hd->approved_date1)->format('Y-m-d') : '' }}">
                            </div>

                            <div class="col-12 col-md-6 col-lg-4 mb-3">
                                <label class="font-weight-bold text-dark">ผู้ประเมินสินค้า</label>
                                <select class="form-control receiver-select" name="assessor_by">
                                    <option value=""></option>
                                    @foreach ($emp as $item)
                                        <option value="{{ $item->ms_employee_fullname }}" {{ $hd->assessor_by == $item->ms_employee_fullname ? 'selected' : '' }}>{{ $item->ms_employee_fullname }}</option>
                                    @endforeach
                                </select>
                                <label class="small text-muted mt-2">วันที่ประเมิน</label>
                                <input class="form-control bg-white" type="date" name="assessor_date" value="{{ $hd->assessor_date ? \Carbon\Carbon::parse($hd->assessor_date)->format('Y-m-d') : '' }}">
                            </div>

                            <div class="col-12 col-md-6 col-lg-4 mb-3">
                                <label class="font-weight-bold text-dark">ผู้ประเมินบริการ</label>
                                <select class="form-control receiver-select" name="purchase_by">
                                    <option value=""></option>
                                    @foreach ($emp as $item)
                                        <option value="{{ $item->ms_employee_fullname }}" {{ $hd->purchase_by == $item->ms_employee_fullname ? 'selected' : '' }}>{{ $item->ms_employee_fullname }}</option>
                                    @endforeach
                                </select>
                                <label class="small text-muted mt-2">วันที่ประเมิน</label>
                                <input class="form-control bg-white" type="date" name="purchase_date" value="{{ $hd->purchase_date ? \Carbon\Carbon::parse($hd->purchase_date)->format('Y-m-d') : '' }}">
                            </div>

                            <div class="col-12 col-md-6 col-lg-4 mb-3">
                                <label class="font-weight-bold text-dark">ผู้อนุมัติขั้นสุดท้าย</label>
                                <select class="form-control receiver-select" name="approved_by2">
                                    <option value=""></option>
                                    @foreach ($emp as $item)
                                        <option value="{{ $item->ms_employee_fullname }}" {{ $hd->approved_by2 == $item->ms_employee_fullname ? 'selected' : '' }}>{{ $item->ms_employee_fullname }}</option>
                                    @endforeach
                                </select>
                                <label class="small text-muted mt-2">วันที่อนุมัติ</label>
                                <input class="form-control bg-white" type="date" name="approved_date2" value="{{ $hd->approved_date2 ? \Carbon\Carbon::parse($hd->approved_date2)->format('Y-m-d') : '' }}">
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12 col-sm-6 col-md-3 col-lg-2 ml-auto">
                                <button type="submit" class="btn btn-indigo btn-block shadow-sm py-2 w-100">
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
});

function addRow() {
    const tableBody = document.querySelector("#dt");
    const totalRows = document.querySelectorAll("#destroyTable tbody tr").length + 1;

    const row = document.createElement("tr");
    row.innerHTML = `
        <td class="sticky-col font-weight-bold">
            <span class="row-number">${totalRows}</span>
            <input type="hidden" name="product_selection_dt_listno[]" value="${totalRows}">
            <input type="hidden" name="product_selection_dt_id[]" value="0">
        </td>
        <td class="text-left p-2">
            <input type="text" class="form-control form-control-sm mb-1" placeholder="ชื่อบริษัท" name="product_selection_dt_vendor[]">
            <input type="text" class="form-control form-control-sm mb-1" placeholder="ผู้ติดต่อ" name="product_selection_dt_vendor_name[]">
            <div class="row no-gutters mb-1">
                <div class="col-6 pr-1"><input type="text" class="form-control form-control-sm" placeholder="โทร" name="product_selection_dt_vendor_tel[]"></div>
                <div class="col-6 pl-1"><input type="text" class="form-control form-control-sm" placeholder="E-mail" name="product_selection_dt_vendor_email[]"></div>
            </div>
            <input type="text" class="form-control form-control-sm" placeholder="หมายเหตุผู้ขาย" name="product_selection_dt_vendor_remark[]">
        </td>
        <td>
            <input type="text" class="form-control form-control-sm" placeholder="ยี่ห้อ" name="product_selection_dt_brand[]">
        </td>

        <!-- โซนคุณสมบัติเบื้องต้น -->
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

        <!-- โซนผลการตรวจเยี่ยมสถานที่ผู้ขาย -->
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
        <td>
            <button type="button" class="btn btn-sm btn-danger" onclick="removeNewRow(this)">
                <i class="fas fa-trash"></i>
            </button>
        </td>
    `;
    tableBody.appendChild(row);
    updateRowNumbers();
    addEvaluationSection(totalRows);
}

function addEvaluationSection(index) {
    const evaluation = document.querySelector("#evaluationContainer");
    const html = `
        <div class="evaluation-block mb-4" data-index="${index}">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                <h6 class="text-indigo font-weight-bold mb-0">
                    <i class="fas fa-clipboard-check mr-2"></i>ใบประเมินผู้ขายลำดับที่ <span class="eval-title-number">${index}</span> (รายการใหม่)
                </h6>
                <span class="d-block d-lg-none text-muted" style="font-size: 0.75rem;">
                    <i class="fas fa-arrows-alt-h"></i> ปัดซ้าย-ขวาเพื่อประเมิน
                </span>
            </div>

            <div class="table-responsive-custom">
                <table class="table table-modern table-eval table-sm text-center mb-0">
                    <thead>
                        <tr>
                            <th rowspan="2" class="sticky-col" style="width: 55px;">ลำดับ</th>
                            <th rowspan="2" class="text-left sticky-col" style="left: 55px; min-width: 200px;">รายการประเมิน</th>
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
                        ${createNewEvalRow(1, "คุณภาพการใช้งานของสินค้า", index)}
                        ${createNewEvalRow(2, "ความเรียบร้อยของสินค้า", index)}
                        ${createNewEvalRow(3, "บริการของผู้ขาย", index)}
                        ${createNewEvalRow(4, "การให้บริการหลังการขาย", index)}
                    </tbody>
                </table>
            </div>
        </div>
    `;
    evaluation.insertAdjacentHTML("beforeend", html);
}

function createNewEvalRow(no, title, index) {
    let cells = "";
    for (let group = 1; group <= 4; group++) {
        for (let grade = 1; grade <= 3; grade++) {
            cells += `
                <td>
                    <select class="form-control form-control-sm text-center select-grade mx-auto"
                            style="min-width: 54px; height: 34px !important;"
                            name="evaluation[${index}][results${group}_${no}][]">
                        <option value="0">-</option>
                        <option value="1">/</option>
                    </select>
                </td>
            `;
        }
    }

    return `
        <tr>
            <td class="sticky-col font-weight-bold">${no}</td>
            <td class="text-left font-weight-500 sticky-col" style="left: 55px; white-space: nowrap;">
                ${title}
                <input type="hidden" name="evaluation[${index}][sub_listno][]" value="${no}">
                <input type="hidden" name="evaluation[${index}][sub_name][]" value="${title}">
                <input type="hidden" name="evaluation[${index}][vendorlistno][]" value="${index}">
            </td>
            ${cells}
        </tr>
    `;
}

function removeNewRow(button) {
    const row = button.closest("tr");
    const rows = document.querySelectorAll("#destroyTable tbody tr");
    const index = Array.from(rows).indexOf(row) + 1;

    row.remove();
    const ev = document.querySelector(`#evaluationContainer .evaluation-block[data-index="${index}"]`);
    if (ev) ev.remove();

    updateRowNumbers();
}

function updateRowNumbers() {
    document.querySelectorAll("#destroyTable tbody tr").forEach((row, i) => {
        const number = i + 1;
        const numSpan = row.querySelector(".row-number");
        if (numSpan) numSpan.textContent = number;
        const listnoInput = row.querySelector('input[name="product_selection_dt_listno[]"]');
        if (listnoInput) listnoInput.value = number;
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