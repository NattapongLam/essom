<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\ProductSelectionDt;
use App\Models\ProductSelectionHd;
use Illuminate\Support\Facades\DB;
use App\Models\ProductSelectionSub;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Models\ProductListSelectedDt;
use App\Models\ProductListSelectedHd;

class IsoProductSelection extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $hd = ProductSelectionHd::where('product_selection_hd_flag',true)->get(); 
        return view('iso.form-product-selection-list',compact('hd'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $hd = null;
        $emp = DB::table('ms_employee')->where('ms_employee_flag',true)->get(); 
        $dep = DB::table('ms_department')->where('ms_department_flag',true)->get();      
        return view('iso.form-product-selection-create',compact('hd','emp','dep'));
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
            'product_type1' => ['required'],
            'requested_by' => ['required'],
            'requested_date' => ['required'],
        ]);
        $data = [
            'product_type1' => $request->product_type1,
            'product_type2' => $request->product_type2,
            'product_type3' => $request->product_type3,
            'product_type4' => $request->product_type4,
            'requested_by' => $request->requested_by,
            'requested_date' => $request->requested_date,
            'product_selection_hd_flag' => true,
            'created_at' => Carbon::now(),
            'reviewed_by' => $request->reviewed_by,
            'approved_by1' => $request->approved_by1,
            'assessor_by' => $request->assessor_by,
            'approved_by2' => $request->approved_by2,
            'reviewed_status' => "N",
            'approved_status1' => "N",
            'assessor_status' => "N",
            'approved_status2' => "N",
            'product_selection_hd_type' => $request->product_selection_hd_type,
            'purchase_by' => $request->purchase_by,
            'product_selection_hd_group' => $request->product_selection_hd_group,
            'product_selection_hd_department' => $request->product_selection_hd_department,
        ];
        try{
            DB::beginTransaction();
            $insertHD = ProductSelectionHd::create($data);
            foreach ($request->product_selection_dt_listno as $key => $value) { 
                $data_dt = [
                    'product_selection_hd_id' => $insertHD->product_selection_hd_id,
                    'product_selection_dt_listno' => $request->product_selection_dt_listno[$key],
                    'product_selection_dt_vendor' => $request->product_selection_dt_vendor[$key],
                    'product_selection_dt_brand' => $request->product_selection_dt_brand[$key],
                    'product_selection_hd_grade_a' => $request->product_selection_hd_grade_a[$key],
                    'product_selection_hd_grade_b' => $request->product_selection_hd_grade_b[$key],
                    'product_selection_hd_grade_c' => $request->product_selection_hd_grade_c[$key],
                    'product_selection_hd_results1' => $request->product_selection_hd_results1[$key],
                    'product_selection_hd_results2' => $request->product_selection_hd_results2[$key],
                    'product_selection_hd_results3' => $request->product_selection_hd_results3[$key],
                    'product_selection_dt_remark' => $request->product_selection_dt_remark[$key],
                    'product_selection_dt_flag' => true,
                    'person_at' => Auth::user()->name,
                    'created_at'  => Carbon::now(),
                    'product_selection_dt_vendor_name' => $request->product_selection_dt_vendor_name[$key],
                    'product_selection_dt_vendor_tel' => $request->product_selection_dt_vendor_tel[$key],
                    'product_selection_dt_vendor_email' => $request->product_selection_dt_vendor_email[$key],
                    'product_selection_dt_vendor_remark' => $request->product_selection_dt_vendor_remark[$key],
                ]; 
                if ($request->hasFile('product_selection_dt_file') 
                    && isset($request->file('product_selection_dt_file')[$key])) {

                    $file = $request->file('product_selection_dt_file')[$key];

                    $data_dt['product_selection_dt_file'] = $file->storeAs(
                        'img/productselection',
                        'IMG_' . Carbon::now()->format('YmdHis') . '_' . Str::random(5) . '.' . $file->extension()
                    );
                }
                ProductSelectionDt::create($data_dt);
            }
            if ($request->has('evaluation')) {
            foreach ($request->evaluation as $vendorIndex => $rows) {

                // จำนวนรายการประเมิน เช่น 1–4
                foreach ($rows['sub_listno'] as $i => $subListNo) {

                    ProductSelectionSub::insert([
                        'product_selection_hd_id' => $insertHD->product_selection_hd_id,
                        'product_selection_sub_vendorlistno' => $rows['vendorlistno'][$key], 
                        'product_selection_sub_listno' => $rows['sub_listno'][$i],
                        'product_selection_sub_name' => $rows['sub_name'][$i],

                        // results group 1 (ดี / พอใช้ / ไม่ดี)
                        'product_selection_hd_results1_1' => $rows['results1_'.$subListNo][$i] ?? 0,
                        'product_selection_hd_results1_2' => $rows['results1_'.$subListNo][$i] ?? 0,
                        'product_selection_hd_results1_3' => $rows['results1_'.$subListNo][$i] ?? 0,

                        // results group 2
                        'product_selection_hd_results2_1' => $rows['results2_'.$subListNo][$i] ?? 0,
                        'product_selection_hd_results2_2' => $rows['results2_'.$subListNo][$i] ?? 0,
                        'product_selection_hd_results2_3' => $rows['results2_'.$subListNo][$i] ?? 0,

                        // results group 3
                        'product_selection_hd_results3_1' => $rows['results3_'.$subListNo][$i] ?? 0,
                        'product_selection_hd_results3_2' => $rows['results3_'.$subListNo][$i] ?? 0,
                        'product_selection_hd_results3_3' => $rows['results3_'.$subListNo][$i] ?? 0,

                        // results group 4
                        'product_selection_hd_results4_1' => $rows['results4_'.$subListNo][$i] ?? 0,
                        'product_selection_hd_results4_2' => $rows['results4_'.$subListNo][$i] ?? 0,
                        'product_selection_hd_results4_3' => $rows['results4_'.$subListNo][$i] ?? 0,

                        'person_at' => Auth::user()->name,
                        'created_at' => Carbon::now(),
                    ]);
                }
            }
        }
            DB::commit();
            return redirect()->route('product-selection.index')->with('success', 'บันทึกข้อมูลสำเร็จ');
        }catch(\Exception $e){
            Log::error($e->getMessage());
            dd($e->getMessage());
            return redirect()->route('product-selection.index')->with('error', 'บันทึกข้อมูลไม่สำเร็จ');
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
        $hd = ProductSelectionHd::find($id);    
        $dt = ProductSelectionDt::where('product_selection_hd_id',$id)->where('product_selection_dt_flag',true)->get();  
        $sub = ProductSelectionSub::where('product_selection_hd_id', $id)
            ->orderBy('product_selection_sub_vendorlistno')
            ->get()
            ->groupBy('product_selection_sub_vendorlistno');  
        $dep = DB::table('ms_department')->where('ms_department_flag',true)->get();  
        return view('iso.form-product-selection-update',compact('hd','dt','sub','dep'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $hd = ProductSelectionHd::find($id);    
        $dt = ProductSelectionDt::where('product_selection_hd_id',$id)->where('product_selection_dt_flag',true)->get();  
        $sub = ProductSelectionSub::where('product_selection_hd_id', $id)
            ->orderBy('product_selection_sub_vendorlistno')
            ->get()
            ->groupBy('product_selection_sub_vendorlistno');  
        $emp = DB::table('ms_employee')->where('ms_employee_flag',true)->get();   
        $dep = DB::table('ms_department')->where('ms_department_flag',true)->get();         
        return view('iso.form-product-selection-edit',compact('hd','dt','sub','emp','dep'));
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
        
        if($request->checkdoc == "Edit"){
            $request->validate([
                'product_type1' => ['required'],
                'requested_by' => ['required'],
                'requested_date' => ['required'],
            ]);
            $data = [
                'product_type1' => $request->product_type1,
                'product_type2' => $request->product_type2,
                'product_type3' => $request->product_type3,
                'product_type4' => $request->product_type4,
                'requested_by' => $request->requested_by,
                'requested_date' => $request->requested_date,
                'product_selection_hd_flag' => true,
                'updated_at' => Carbon::now(),
                'assessor_by' => $request->assessor_by,
                'assessor_date' => $request->assessor_date,
                'purchase_by' => $request->purchase_by,
                'purchase_date' => $request->purchase_date,
                'reviewed_by' => $request->reviewed_by,
                'approved_by1' => $request->approved_by1,
                'approved_by2' => $request->approved_by2,
                'product_selection_hd_group' => $request->product_selection_hd_group,
                'product_selection_hd_department' => $request->product_selection_hd_department,
            ];
            try{
                DB::beginTransaction();
                ProductSelectionHd::where('product_selection_hd_id',$id)->update($data);
                $insertHD = ProductSelectionHd::find($id);
                foreach ($request->product_selection_dt_id  as $key => $value) {
                    if($value == 0){    
                        $data_dt = [
                            'product_selection_hd_id' => $insertHD->product_selection_hd_id,
                            'product_selection_dt_listno' => $request->product_selection_dt_listno[$key],
                            'product_selection_dt_vendor' => $request->product_selection_dt_vendor[$key],
                            'product_selection_dt_brand' => $request->product_selection_dt_brand[$key],
                            'product_selection_hd_grade_a' => $request->product_selection_hd_grade_a[$key],
                            'product_selection_hd_grade_b' => $request->product_selection_hd_grade_b[$key],
                            'product_selection_hd_grade_c' => $request->product_selection_hd_grade_c[$key],
                            'product_selection_hd_results1' => $request->product_selection_hd_results1[$key],
                            'product_selection_hd_results2' => $request->product_selection_hd_results2[$key],
                            'product_selection_hd_results3' => $request->product_selection_hd_results3[$key],
                            'product_selection_dt_remark' => $request->product_selection_dt_remark[$key],
                            'product_selection_dt_flag' => true,
                            'person_at' => Auth::user()->name,
                            'created_at'  => Carbon::now(),
                            'product_selection_dt_vendor_name' => $request->product_selection_dt_vendor_name[$key],
                            'product_selection_dt_vendor_tel' => $request->product_selection_dt_vendor_tel[$key],
                            'product_selection_dt_vendor_email' => $request->product_selection_dt_vendor_email[$key],
                            'product_selection_dt_vendor_remark' => $request->product_selection_dt_vendor_remark[$key],
                        ]; 
                       
                        if ($request->hasFile('product_selection_dt_file') 
                            && isset($request->file('product_selection_dt_file')[$key])) {

                            $file = $request->file('product_selection_dt_file')[$key];

                            $data_dt['product_selection_dt_file'] = $file->storeAs(
                                'img/productselection',
                                'IMG_' . Carbon::now()->format('YmdHis') . '_' . Str::random(5) . '.' . $file->extension()
                            );
                        }
                        ProductSelectionDt::create($data_dt);                  
                           
                    }elseif($value <> 0){
                        
                          $data_dt = [
                                'product_selection_hd_id' => $insertHD->product_selection_hd_id,
                                'product_selection_dt_listno' => $request->product_selection_dt_listno[$key],
                                'product_selection_dt_vendor' => $request->product_selection_dt_vendor[$key],
                                'product_selection_dt_brand' => $request->product_selection_dt_brand[$key],
                                'product_selection_hd_grade_a' => $request->product_selection_hd_grade_a[$key],
                                'product_selection_hd_grade_b' => $request->product_selection_hd_grade_b[$key],
                                'product_selection_hd_grade_c' => $request->product_selection_hd_grade_c[$key],
                                'product_selection_hd_results1' => $request->product_selection_hd_results1[$key],
                                'product_selection_hd_results2' => $request->product_selection_hd_results2[$key],
                                'product_selection_hd_results3' => $request->product_selection_hd_results3[$key],
                                'product_selection_dt_remark' => $request->product_selection_dt_remark[$key],
                                'product_selection_dt_flag' => true,
                                'person_at' => Auth::user()->name,
                                'created_at'  => Carbon::now(),
                                'product_selection_dt_vendor_name' => $request->product_selection_dt_vendor_name[$key],
                                'product_selection_dt_vendor_tel' => $request->product_selection_dt_vendor_tel[$key],
                                'product_selection_dt_vendor_email' => $request->product_selection_dt_vendor_email[$key],
                                'product_selection_dt_vendor_remark' => $request->product_selection_dt_vendor_remark[$key],
                            ]; 
                        if ($request->hasFile('product_selection_dt_file') 
                                && isset($request->file('product_selection_dt_file')[$key])) {

                                $file = $request->file('product_selection_dt_file')[$key];

                                $data_dt['product_selection_dt_file'] = $file->storeAs(
                                    'img/productselection',
                                    'IMG_' . Carbon::now()->format('YmdHis') . '_' . Str::random(5) . '.' . $file->extension()
                                );
                            }
                        ProductSelectionDt::where('product_selection_dt_id',$value)->update($data_dt);
                    }
                   
                }           
                if ($request->has('evaluation')) {

                    foreach ($request->evaluation as $vendorIndex => $rows) {

                        if (!isset($rows['sub_listno'])) {
                            continue;
                        }

                        foreach ($rows['sub_listno'] as $i => $subListNo) {

                            $subId = $request->product_selection_sub_id[$i] ?? 0;

                            $data = [

                                'product_selection_hd_id' => $insertHD->product_selection_hd_id,

                                'product_selection_sub_vendorlistno' => $rows['vendorlistno'][$i] ?? $vendorIndex,

                                'product_selection_sub_listno' => $subListNo,

                                'product_selection_sub_name' => $rows['sub_name'][$i] ?? '',

                                // group 1
                                'product_selection_hd_results1_1' => $request->input("results1_{$subListNo}.{$i}",0),
                                'product_selection_hd_results1_2' => $request->input("results1_{$subListNo}.{$i}",0),
                                'product_selection_hd_results1_3' => $request->input("results1_{$subListNo}.{$i}",0),

                                // group 2
                                'product_selection_hd_results2_1' => $request->input("results2_{$subListNo}.{$i}",0),
                                'product_selection_hd_results2_2' => $request->input("results2_{$subListNo}.{$i}",0),
                                'product_selection_hd_results2_3' => $request->input("results2_{$subListNo}.{$i}",0),

                                // group 3
                                'product_selection_hd_results3_1' => $request->input("results3_{$subListNo}.{$i}",0),
                                'product_selection_hd_results3_2' => $request->input("results3_{$subListNo}.{$i}",0),
                                'product_selection_hd_results3_3' => $request->input("results3_{$subListNo}.{$i}",0),

                                // group 4
                                'product_selection_hd_results4_1' => $request->input("results4_{$subListNo}.{$i}",0),
                                'product_selection_hd_results4_2' => $request->input("results4_{$subListNo}.{$i}",0),
                                'product_selection_hd_results4_3' => $request->input("results4_{$subListNo}.{$i}",0),

                                'person_at' => Auth::user()->name,
                            ];

                            if ($subId == 0) {

                                $data['created_at'] = now();

                                ProductSelectionSub::insert($data);

                            } 
                            // else {

                            //     $data['updated_at'] = now();

                            //     ProductSelectionSub::where('product_selection_sub_id',$subId)->update($data);

                            // }

                        }

                    }

                }
                DB::commit();
                return redirect()->route('product-selection.index')->with('success', 'บันทึกข้อมูลสำเร็จ');
            }catch(\Exception $e){
                Log::error($e->getMessage());
                dd($e->getMessage());
                return redirect()->route('product-selection.index')->with('error', 'บันทึกข้อมูลไม่สำเร็จ');
            }
        }elseif($request->checkdoc == "Update"){
            $data = [
                'reviewed_by' => $request->reviewed_by,
                'reviewed_date' => $request->reviewed_date,
                'approved_by1' => $request->approved_by1,
                'approved_date1' => $request->approved_date1,
                'approved_by2' => $request->approved_by2,
                'approved_date2' => $request->approved_date2
            ];
            try{
                DB::beginTransaction();
                $insertHD = ProductSelectionHd::where('product_selection_hd_id',$id)->update($data);
                DB::commit();
                return redirect()->route('product-selection.index')->with('success', 'บันทึกข้อมูลสำเร็จ');
            }catch(\Exception $e){
                Log::error($e->getMessage());
                dd($e->getMessage());
                return redirect()->route('product-selection.index')->with('error', 'บันทึกข้อมูลไม่สำเร็จ');
            }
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

    public function cancelProductSelectionHd(Request $request)
    {
        $hd = ProductSelectionHd::where('product_selection_hd_id',$request->refid)->update([
            'product_selection_hd_flag' => 0,
            'updated_at' => Carbon::now(),
            'requested_by' => Auth::user()->name,
        ]);
        return response()->json([
            'status' => true,
            'message' => 'ยกเลิกเอกสารเรียบร้อยแล้ว'
        ]);    
    }

    public function cancelProductSelectionDt(Request $request)
    {
        $hd = ProductSelectionDt::where('product_selection_dt_id',$request->refid)->update([
            'product_selection_dt_flag' => 0,
            'updated_at' => Carbon::now(),
            'person_at' => Auth::user()->name,
        ]);
        return response()->json([
            'status' => true,
            'message' => 'ยกเลิกเอกสารเรียบร้อยแล้ว'
        ]);    
    }
    
    public function ApprovedProductSelectionHd(Request $request)
    {
        $request->validate([
            'refid'         => 'required',
            'status'        => 'required|in:reviewed,approved1,approved2',
            'selected_date' => 'required|date',
        ]);

        $dateValue = Carbon::parse($request->selected_date)->format('Y-m-d');

        $map = [
            'reviewed' => [
                'reviewed_status' => 'Y',
                'reviewed_date'   => $dateValue,
            ],
            'approved1' => [
                'approved_status1' => 'Y',
                'approved_date1'   => $dateValue,
            ],
            'approved2' => [
                'approved_status2' => 'Y',
                'approved_date2'   => $dateValue,
            ],
        ];

        $updated = ProductSelectionHd::where('product_selection_hd_id', $request->refid)
            ->update($map[$request->status]);

        if ($updated === 0) {
            return response()->json([
                'status'  => false,
                'message' => 'ไม่พบข้อมูลเอกสารที่ต้องการอัปเดต',
            ], 404);
        }

        return response()->json([
            'status'         => true,
            'message'        => 'อนุมัติเอกสารเรียบร้อยแล้ว',
            'approved_date2' => $request->status === 'approved2' ? $dateValue : null,
        ]);
    }

    public function updateProductSelection(Request $request)
    {
        try {
            $hd = ProductSelectionHd::findOrFail($request->refid);
            $ckhd = ProductListSelectedHd::where(
                'product_list_selected_hd_product',
                $hd->product_type1
            )->first();

            // ถ้ามีแล้ว ไม่ต้องทำซ้ำ
            if ($ckhd) {
                ProductListSelectedHd::where('product_list_selected_hd_id',$ckhd->product_list_selected_hd_id)
                ->update([
                    'product_list_selected_hd_type' => $hd->product_selection_hd_type,
                    'product_list_selected_hd_group' => $hd->product_selection_hd_group,
                    'product_list_selected_hd_department' => $hd->product_selection_hd_department,
                ]);
                $ckdt = ProductSelectionDt::where('product_selection_dt_flag', true)
                ->where('product_selection_hd_id', $hd->product_selection_hd_id)
                ->get();
                foreach ($ckdt as $value) {
                    $ck = ProductListSelectedDt::where('product_list_selected_dt_vendor',$value->product_selection_dt_vendor)->first();
                    if($ck){

                    }else{
                        ProductListSelectedDt::create([
                            'product_list_selected_hd_id' => $ckhd->product_list_selected_hd_id,
                            'product_list_selected_dt_listno' => $value->product_selection_dt_listno,
                            'product_list_selected_dt_vendor' => $value->product_selection_dt_vendor,
                            'product_list_selected_dt_product' => $hd->product_type1,
                            'product_list_selected_dt_results1' => 0,
                            'product_list_selected_dt_results2' => 0,
                            'product_list_selected_dt_results3' => 0,
                            'product_list_selected_dt_results4' => 0,
                            'product_list_selected_dt_results5' => 1,
                            'person_at' => Auth::user()->name,
                            'product_list_selected_dt_flag' => true,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
                return response()->json([
                    'status' => true,
                    'message' => 'อัพเดทเรียบร้อยแล้ว'
                ]);
            }

            DB::beginTransaction();

            $insertHD = ProductListSelectedHd::create([
                'product_list_selected_hd_product' => $hd->product_type1,
                'product_list_selected_hd_type' => $hd->product_selection_hd_type,
                'product_list_selected_hd_group' => $hd->product_selection_hd_group,
                'product_list_selected_hd_department' => $hd->product_selection_hd_department,
                'person_at' => Auth::user()->name,
                'product_list_selected_hd_flag' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $ckdt = ProductSelectionDt::where('product_selection_dt_flag', true)
                ->where('product_selection_hd_id', $hd->product_selection_hd_id)
                ->get();

            foreach ($ckdt as $value) {

                ProductListSelectedDt::create([
                    'product_list_selected_hd_id' => $insertHD->product_list_selected_hd_id,
                    'product_list_selected_dt_listno' => $value->product_selection_dt_listno,
                    'product_list_selected_dt_vendor' => $value->product_selection_dt_vendor,
                    'product_list_selected_dt_product' => $hd->product_type1,
                    'product_list_selected_dt_results1' => 0,
                    'product_list_selected_dt_results2' => 0,
                    'product_list_selected_dt_results3' => 0,
                    'product_list_selected_dt_results4' => 0,
                    'product_list_selected_dt_results5' => 1,
                    'person_at' => Auth::user()->name,
                    'product_list_selected_dt_flag' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'อัพเดทเรียบร้อยแล้ว'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e);
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function report()
    {
        // ดึงข้อมูลจาก View ที่เราทำไว้ร่วมกันขึ้นมา
        $reports = DB::table('vw_supplier_evaluation_report')->get();

        // ส่งข้อมูลไปยังหน้า View ของ Laravel (สมมติชื่อไฟล์ report.blade.php)
        return view('iso.form-product-selection-report', compact('reports'));
    }

    public function evaluation($id)
    {
        $hd = ProductSelectionHd::findOrFail($id);    
        $dt = ProductSelectionDt::where('product_selection_hd_id', $id)
            ->where('product_selection_dt_flag', true)
            ->get();  
        $sub = ProductSelectionSub::where('product_selection_hd_id', $id)
            ->orderBy('product_selection_sub_vendorlistno')
            ->get()
            ->groupBy('product_selection_sub_vendorlistno');  
        $emp = DB::table('ms_employee')->where('ms_employee_flag', true)->get();   
        $dep = DB::table('ms_department')->where('ms_department_flag', true)->get();         

        return view('iso.form-product-selection-evaluation', compact('hd', 'dt', 'sub', 'emp', 'dep'));
    }
    public function updateEvaluation(Request $request, $id)
    {
        $hd = ProductSelectionHd::findOrFail($id);

        DB::transaction(function () use ($request, $hd) {
            // 1. อัปเดตข้อมูลส่วนหัวและผู้ประเมิน/ผู้อนุมัติ
            $hd->update([
                'product_selection_hd_type'       => $request->product_selection_hd_type,
                'product_selection_hd_group'      => $request->product_selection_hd_group,
                'product_selection_hd_department' => $request->product_selection_hd_department,
                'product_type1'                   => $request->product_type1,
                'product_type2'                   => $request->product_type2,
                'product_type3'                   => $request->product_type3,
                'product_type4'                   => $request->product_type4,
                'product_selection_hd_remark'     => $request->product_selection_hd_remark,
                'requested_by'                    => $request->requested_by,
                'requested_date'                  => $request->requested_date,
                'reviewed_by'                     => $request->reviewed_by,
                'reviewed_date'                   => $request->reviewed_date,
                'approved_by1'                    => $request->approved_by1,
                'approved_date1'                  => $request->approved_date1,
                'assessor_by'                     => $request->assessor_by,
                'assessor_date'                   => $request->assessor_date,
                'purchase_by'                     => $request->purchase_by,
                'purchase_date'                   => $request->purchase_date,
                'approved_by2'                    => $request->approved_by2,
                'approved_date2'                  => $request->approved_date2,
            ]);

            // 2. อัปเดต/เพิ่ม รายละเอียดผู้ขายและผลการตรวจเยี่ยม (DT)
            $dtIds = $request->input('product_selection_dt_id', []);
            $listNos = $request->input('product_selection_dt_listno', []);
            $vendors = $request->input('product_selection_dt_vendor', []);
            $vendorNames = $request->input('product_selection_dt_vendor_name', []);
            $vendorTels = $request->input('product_selection_dt_vendor_tel', []);
            $vendorEmails = $request->input('product_selection_dt_vendor_email', []);
            $vendorRemarks = $request->input('product_selection_dt_vendor_remark', []);
            $brands = $request->input('product_selection_dt_brand', []);
            $gradeA = $request->input('product_selection_hd_grade_a', []);
            $gradeB = $request->input('product_selection_hd_grade_b', []);
            $gradeC = $request->input('product_selection_hd_grade_c', []);
            $res1 = $request->input('product_selection_hd_results1', []);
            $res2 = $request->input('product_selection_hd_results2', []);
            $res3 = $request->input('product_selection_hd_results3', []);
            $dtRemarks = $request->input('product_selection_dt_remark', []);
            $files = $request->file('product_selection_dt_file', []);

            foreach ($dtIds as $i => $dtId) {
                $dtData = [
                    'product_selection_hd_id'            => $hd->product_selection_hd_id,
                    'product_selection_dt_listno'        => $listNos[$i] ?? ($i + 1),
                    'product_selection_dt_vendor'        => $vendors[$i] ?? null,
                    'product_selection_dt_vendor_name'   => $vendorNames[$i] ?? null,
                    'product_selection_dt_vendor_tel'    => $vendorTels[$i] ?? null,
                    'product_selection_dt_vendor_email'  => $vendorEmails[$i] ?? null,
                    'product_selection_dt_vendor_remark' => $vendorRemarks[$i] ?? null,
                    'product_selection_dt_brand'         => $brands[$i] ?? null,
                    'product_selection_hd_grade_a'       => $gradeA[$i] ?? 0,
                    'product_selection_hd_grade_b'       => $gradeB[$i] ?? null,
                    'product_selection_hd_grade_c'       => $gradeC[$i] ?? 0,
                    'product_selection_hd_results1'      => $res1[$i] ?? 0,
                    'product_selection_hd_results2'      => $res2[$i] ?? 0,
                    'product_selection_hd_results3'      => $res3[$i] ?? 0,
                    'product_selection_dt_remark'        => $dtRemarks[$i] ?? null,
                    'product_selection_dt_flag'          => true,
                ];

                if (!empty($files[$i])) {
                    $path = $files[$i]->store('public/product-selection');
                    $dtData['product_selection_dt_file'] = str_replace('public/', 'storage/', $path);
                }

                if ((int) $dtId > 0) {
                    ProductSelectionDt::where('product_selection_dt_id', $dtId)
                        ->where('product_selection_hd_id', $hd->product_selection_hd_id)
                        ->update($dtData);
                } else {
                    ProductSelectionDt::create($dtData);
                }
            }

            // 3. อัปเดตผลประเมินเดิม (SUB)
            $subIds = $request->input('product_selection_sub_id', []);
            $resultFields = [];
            for ($group = 1; $group <= 4; $group++) {
                for ($grade = 1; $grade <= 3; $grade++) {
                    $field = "product_selection_hd_results{$group}_{$grade}";
                    $resultFields[$field] = $request->input($field, []);
                }
            }

            foreach ($subIds as $i => $subId) {
                $updateSub = [];
                foreach ($resultFields as $field => $values) {
                    $updateSub[$field] = $values[$i] ?? 0;
                }

                ProductSelectionSub::where('product_selection_sub_id', $subId)
                    ->where('product_selection_hd_id', $hd->product_selection_hd_id)
                    ->update($updateSub);
            }

            // 4. บันทึกใบประเมินใหม่ที่เพิ่มจากปุ่ม "เพิ่มแถวผู้ขาย"
            $newEvaluations = $request->input('evaluation', []);
            foreach ($newEvaluations as $vendorIndex => $evalBlock) {
                $subListNos = $evalBlock['sub_listno'] ?? [];
                $subNames   = $evalBlock['sub_name'] ?? [];
                $vendorNos  = $evalBlock['vendorlistno'] ?? [];

                foreach ($subListNos as $rowIdx => $listNo) {
                    $newSub = [
                        'product_selection_hd_id'          => $hd->product_selection_hd_id,
                        'product_selection_sub_vendorlistno' => $vendorNos[$rowIdx] ?? $vendorIndex,
                        'product_selection_sub_listno'     => $listNo,
                        'product_selection_sub_name'       => $subNames[$rowIdx] ?? '',
                    ];

                    for ($group = 1; $group <= 4; $group++) {
                        $key = "results{$group}_{$listNo}";
                        $vals = $evalBlock[$key] ?? [];
                        for ($grade = 1; $grade <= 3; $grade++) {
                            $field = "product_selection_hd_results{$group}_{$grade}";
                            $newSub[$field] = $vals[$grade - 1] ?? 0;
                        }
                    }

                    ProductSelectionSub::create($newSub);
                }
            }
        });

        return redirect()
            ->route('product-selection.evaluation', $hd->product_selection_hd_id)
            ->with('success', 'บันทึกผลการประเมินเรียบร้อยแล้ว');
    }
}
