<?php

namespace App\Http\Controllers;

use App\Models\InternalauditMasterDt;
use App\Models\InternalauditMasterHd;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class IsoInternalAuditMaster extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $hd = InternalauditMasterHd::where('internalaudit_master_hds_flag',true)->get();
        $emp = DB::table('ms_employee')->where('ms_employee_flag',true)->get();
        return view('iso.internalaudit-master-list', compact('hd','emp'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $hd = null;
        return view('iso.internalaudit-master-create', compact('hd'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'document_no' => ['required'],
            'document_name' => ['required'],
            'revision' => ['required'],
            'effective_date' => ['required'],
        ]);
        $data = [
            'internalaudit_master_hds_flag' => true,
            'document_no' => $request->document_no,
            'document_name' => $request->document_name,
            'revision' => $request->revision,
            'effective_date' => $request->effective_date,
            'person_at' => auth()->user()->name ?? null,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
            'document_type' => $request->document_type,
            'document_status' => $request->document_status,
            'document_agency' => $request->document_agency,
        ];
        try {
            DB::beginTransaction();

            // 1. บันทึก Header
            $insertHD = InternalauditMasterHd::create($data);

            // 2. บันทึก Detail
            $items = $request->input('audit', []);
            foreach ($items as $item) {
                InternalauditMasterDt::create([
                        'internalaudit_master_hds_id' => $insertHD->internalaudit_master_hds_id,
                        'checklist' => $item['checklist'] ?? null,
                        'person_at' => auth()->user()->name ?? null,
                        'internalaudit_master_dts_flag' => true,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                ]);  
            }
            DB::commit();
            return redirect()->route('internalaudit-masters.index')->with('success', 'บันทึกข้อมูลสำเร็จ');

        } catch (\Exception $e) {
            DB::rollBack();
            
            // บรรทัดนี้ช่วยให้คุณเห็น Error ชัดเจนตอนกดบันทึก (สามารถเปิดใช้ชั่วคราวเพื่อ Debug)
            dd($e->getMessage()); 

            Log::error($e->getMessage());
            return redirect()->back()->withInput()->with('error', 'บันทึกข้อมูลไม่สำเร็จ: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $hd = InternalauditMasterHd::find($id);
        $dt = InternalauditMasterDt::where('internalaudit_master_dts_flag',true)->where('internalaudit_master_hds_id',$id)->get();
        return view('iso.internalaudit-master-edit', compact('hd','dt'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
            $hd = InternalauditMasterHd::findOrFail($id);
            DB::beginTransaction();
            try {
                $hd->update([
                    'document_no'   => $request->document_no,
                    'document_name' => $request->document_name,
                    'revision'      => $request->revision,
                    'effective_date'=> $request->effective_date,
                    'updated_at' => Carbon::now(),
                    'person_at' => auth()->user()->name ?? null,
                    'document_type' => $request->document_type,
                    'document_status' => $request->document_status,
                    'document_agency' => $request->document_agency,
                ]);
                InternalauditMasterDt::where('internalaudit_master_hds_id', $id)->delete();
                if ($request->has('audit') && is_array($request->audit)) {
                    foreach ($request->audit as $item) {
                        if (!empty($item['checklist']) || !empty($item['finding'])) {
                            InternalauditMasterDt::create([
                                'internalaudit_master_hds_id' => $hd->internalaudit_master_hds_id,
                                'checklist'                   => $item['checklist'] ?? null,
                                'internalaudit_master_dts_flag' => true,
                                'person_at' => auth()->user()->name ?? null,
                                'created_at' => Carbon::now(),
                                'updated_at' => Carbon::now(),
                            ]);
                        }
                    }
                }

                DB::commit();
                return redirect()->route('internalaudit-masters.index')->with('success', 'อัปเดตข้อมูลรายงานการตรวจสอบภายในสำเร็จ');

            } catch (\Exception $e) {
                DB::rollBack();
                return redirect()->back()->withInput()->with('error', 'เกิดข้อผิดพลาดในการบันทึก: ' . $e->getMessage());
            }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function cancelInternalauditmaster(Request $request)
    {
        $hd = InternalauditMasterHd::where('internalaudit_master_hds_id',$request->refid)->update([
            'internalaudit_master_hds_flag' => 0,
            'updated_at' => Carbon::now(),
        ]);
        return response()->json([
            'status' => true,
            'message' => 'ยกเลิกเอกสารเรียบร้อยแล้ว'
        ]);    
    }
    public function getDetails($id)
    {
        $details = InternalauditMasterDt::where('internalaudit_master_hds_id', $id)
                    ->where('internalaudit_master_dts_flag',true) // ปรับเงื่อนไข flag ตามระบบของคุณถ้ามี
                    ->get();

        return response()->json([
            'status' => true,
            'data' => $details
        ]);
    }
    public function saveSchedule(Request $request)
{
    $request->validate([
        'refid'            => 'required',
        'auditor_1'        => 'required|string|max:255',
        'auditor_2'        => 'nullable|string|max:255',
        'auditor_3'        => 'nullable|string|max:255',
        'auditor_4'        => 'nullable|string|max:255',
        'approver_name'    => 'required|string|max:255',
        'audit_start_date' => 'required|date',
        'audit_end_date'   => 'required|date|after_or_equal:audit_start_date',
    ]);

    // ตรวจสอบว่ามีเอกสารหัวในตารางหลักอยู่จริง (เช็กก่อนเปิด Transaction)
    $hd = DB::table('internalaudit_master_hds')
        ->where('internalaudit_master_hds_id', $request->refid)
        ->first();

    if (!$hd) {
        return response()->json([
            'status'  => false,
            'message' => 'ไม่พบข้อมูลเอกสารที่ต้องการบันทึก'
        ], 404);
    }

    // ตรวจสอบผู้ตรวจซ้ำฝั่ง Backend (ไม่นับค่าว่าง)
    $auditors = array_filter([
        $request->auditor_1,
        $request->auditor_2,
        $request->auditor_3,
        $request->auditor_4,
    ]);
    if (count($auditors) !== count(array_unique($auditors))) {
        return response()->json([
            'status'  => false,
            'message' => 'ไม่สามารถเลือกผู้ตรวจซ้ำกันในช่องที่ 1–4 ได้'
        ], 422);
    }

    DB::beginTransaction();
    try {
        $personAt = auth()->user()->name;

        $payload = [
            'internalaudit_master_hds_id' => $request->refid,
            'auditor_1'                   => $request->auditor_1,
            'auditor_2'                   => $request->auditor_2 ?: null,
            'auditor_3'                   => $request->auditor_3 ?: null,
            'auditor_4'                   => $request->auditor_4 ?: null,
            'approver_name'               => $request->approver_name,
            'audit_start'                 => Carbon::parse($request->audit_start_date)->format('Y-m-d'),
            'audit_end'                   => Carbon::parse($request->audit_end_date)->format('Y-m-d'),
            'update_at'                   => now(),
            'person_at'                   => $personAt,
        ];

        $existing = DB::table('internalaudit_schedule')
            ->where('internalaudit_master_hds_id', $request->refid)
            ->first();

        if ($existing) {
            DB::table('internalaudit_schedule')
                ->where('internalaudit_master_hds_id', $request->refid)
                ->update($payload);
        } else {
            DB::table('internalaudit_schedule')->insert($payload);
        }

        DB::commit();

        return response()->json([
            'status'  => true,
            'message' => 'บันทึกข้อมูลรายการตรวจเรียบร้อยแล้ว'
        ]);
    } catch (\Exception $e) {
        DB::rollBack();

        return response()->json([
            'status'  => false,
            'message' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()
        ], 500);
    }
}
}
