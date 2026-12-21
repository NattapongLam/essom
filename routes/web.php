<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Livewire\Employee\EmployeeFormPage;
use App\Http\Livewire\Employee\EmployeeListPage;
use App\Http\Livewire\Employee\RolePermissionPage;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [DashboardController::class, 'index'])->middleware(['auth']);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');
require __DIR__.'/auth.php';  
Route::middleware(['auth'])->group(function () {
    Route::get('/api/notifications', [App\Http\Controllers\NotificationController::class, 'getNotifications']);
    Route::get('/notifications/all', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
});
Route::middleware(['auth'])->group(function () {
    Route::put('/user/password', [App\Http\Controllers\NotificationController::class, 'update'])->name('password.update');
});
Route::group([
    'prefix' => 'employees',
    'as' => 'employee.',
    'middleware' =>  ['auth','permission:setup-users']
],function(){
    Route::get('/', EmployeeListPage::class)->name('list');
    Route::get('/create', EmployeeFormPage::class)->name('create');
    Route::get('/update/{id}', EmployeeFormPage::class)->name('update');
    Route::get('/role-permission/{id}',RolePermissionPage::class)->name('role.permission');
});
Route::group([
    'middleware' =>  ['auth','permission:docu-productionnotices']
],function(){
    Route::resource('/pd-noti' , App\Http\Controllers\ProductionNotice::class);
    Route::post('/getData' , [App\Http\Controllers\ProductionNotice::class , 'getData']);
    Route::post('/cancelDocsNotice' , [App\Http\Controllers\ProductionNotice::class , 'cancelDocsNotice']);
});
Route::group([
    'middleware' =>  ['auth','permission:docu-deliveryorders']
],function(){
    Route::resource('/del-order' , App\Http\Controllers\DeliveryOrder::class);
    Route::post('/getDataDel' , [App\Http\Controllers\DeliveryOrder::class , 'getDataDel']);
});
Route::group([
    'middleware' =>  ['auth','permission:docu-productionopenjobs']
],function(){
    Route::resource('/pd-open' , App\Http\Controllers\ProductionOpen::class);
    Route::post('/getData-Open' , [App\Http\Controllers\ProductionOpen::class , 'getDataOpen']);
    Route::post('/getLogData-Open' , [App\Http\Controllers\ProductionOpen::class , 'getLogDataOpen']);
});
Route::group([
    'middleware' =>  ['auth','permission:docu-workorders']
],function(){
    Route::resource('/pd-work' , App\Http\Controllers\ProductionWorkOrder::class);
    Route::post('/getData-Work' , [App\Http\Controllers\ProductionWorkOrder::class , 'getDataWork']);
});
Route::group([
    'middleware' =>  ['auth','permission:docu-ladingorders']
],function(){
    Route::resource('/pd-ladi' , App\Http\Controllers\ProductionLadingOrder::class);
    Route::post('/getData-Ladi' , [App\Http\Controllers\ProductionLadingOrder::class , 'getDataLadi']);
    Route::post('/getProduct' , [App\Http\Controllers\ProductionLadingOrder::class , 'getProduct']);
});
Route::group([
    'middleware' =>  ['auth','permission:docu-returnorders']
],function(){
    Route::resource('/pd-retu' , App\Http\Controllers\ProductionReturnOrder::class);
    Route::post('/getData-Retu' , [App\Http\Controllers\ProductionReturnOrder::class , 'getDataRetu']);
});
Route::group([
    'middleware' =>  ['auth','permission:docu-requestorders']
],function(){
    Route::resource('/pd-requ' , App\Http\Controllers\ProductionRequestOrder::class);
    Route::post('/getData-Requ' , [App\Http\Controllers\ProductionRequestOrder::class , 'getDataRequ']);
});
Route::group([
    'middleware' =>  ['auth','permission:docu-workinghours']
],function(){
    Route::resource('/pd-woho' , App\Http\Controllers\ProductionWorkingHours::class);
    Route::post('/getData-Woho' , [App\Http\Controllers\ProductionWorkingHours::class , 'getDataWoho']);
    Route::post('/getEmployee' , [App\Http\Controllers\ProductionWorkingHours::class , 'getEmployee']);
    Route::post('/cancelDocsMan' , [App\Http\Controllers\ProductionWorkingHours::class , 'cancelDocsMan']);
    Route::get('/employee/jobs', [App\Http\Controllers\ProductionWorkingHours::class, 'getJobs'])->name('employee.jobs');
    Route::post('/employee/check-leave', [App\Http\Controllers\ProductionWorkingHours::class, 'checkLeave'])->name('employee.checkLeave');
});
Route::group([
    'middleware' =>  ['auth','permission:docu-finalinspections']
],function(){
    Route::resource('/fl-inst' , App\Http\Controllers\FinalInspection::class);
    Route::post('/getData-Inst' , [App\Http\Controllers\FinalInspection::class , 'getDataInst']);
});
Route::group([
    'middleware' =>  ['auth','permission:docu-productionclosejobs']
],function(){
    Route::resource('/pd-close' , App\Http\Controllers\ProductionClose::class);
    Route::post('/getData-Close' , [App\Http\Controllers\ProductionClose::class , 'getDataClose']);
    Route::post('/getLogData-Close' , [App\Http\Controllers\ProductionClose::class , 'getLogDataClose']);
});
Route::group([
    'middleware' =>  ['auth','permission:Report-productionplan']
],function(){
    Route::resource('/pd-calendar' , App\Http\Controllers\ProductionCalendar::class);
    Route::post('/pd-calendar/getDataProductioncalendar' , [App\Http\Controllers\ProductionCalendar::class , 'getDataProductioncalendar']);
    Route::post('/pd-popup-calendar' , [App\Http\Controllers\ProductionCalendar::class , 'popupCalendar']);
    Route::post('/pd-calendar-filter' , [App\Http\Controllers\ProductionCalendar::class , 'filterCalendar']);
});
Route::group([
    'middleware' =>  ['auth','permission:Report-followupplan']
],function(){
    Route::resource('/pd-follow' , App\Http\Controllers\ProductionFollow::class);
});
Route::group([
    'middleware' =>  ['auth','permission:Report-manhours']
],function(){
    Route::resource('/mn-report' , App\Http\Controllers\ManhourReport::class);
    Route::post('/getData-ManHour' , [App\Http\Controllers\ManhourReport::class , 'getDataManHour']);
});
Route::group([
    'middleware' =>  ['auth','permission:Report-costmaterials']
],function(){
    Route::resource('/cm-report' , App\Http\Controllers\CostMaterialReport::class);
    Route::post('/getData-Cost' , [App\Http\Controllers\CostMaterialReport::class , 'getDataCost']);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-ncr']
],function(){
    Route::resource('/ncr-report' , App\Http\Controllers\NcrReport::class);
    Route::post('/cancelDocsNcr' , [App\Http\Controllers\NcrReport::class , 'cancelDocsNcr']);
    Route::post('/ncr-report/update-car', [App\Http\Controllers\NcrReport::class, 'updateCarDocuno'])->name('ncr-report.update-car');
});
Route::group([
    'middleware' =>  ['auth','permission:iso-car']
],function(){
    Route::resource('/car-report' , App\Http\Controllers\CarReport::class);
    Route::post('/cancelDocsCar' , [App\Http\Controllers\CarReport::class , 'cancelDocsCar']);
});
Route::resource('/wh-stock' , App\Http\Controllers\WareHouseStock::class);
Route::resource('/fl-form' , App\Http\Controllers\FinalInspectionForm::class);
// ISO 30 //
Route::resource('/documents' , App\Http\Controllers\MainDocument::class);
Route::group([
    'middleware' =>  ['auth','permission:iso-assessrisk']
],function(){
    Route::resource('/assessrisk' , App\Http\Controllers\IsoAssessrisk::class);
    Route::post('/cancelAssessrisk' , [App\Http\Controllers\IsoAssessrisk::class , 'cancelAssessrisk']);
    Route::post('/approvedAssessrisk' , [App\Http\Controllers\IsoAssessrisk::class , 'approvedAssessrisk']);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-assessrisk-swot']
],function(){
    Route::resource('/assessrisk-swot' , App\Http\Controllers\IsoAssessriskSwot::class);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-objective']
],function(){
    Route::resource('/objcctives' , App\Http\Controllers\IsoObjcctives::class);
    Route::get('/objectives/{id}/print', [App\Http\Controllers\IsoObjcctives::class, 'printView'])->name('objectives.print');
    Route::get('/objectives/{id}/duplicate', [App\Http\Controllers\IsoObjcctives::class, 'duplicate'])->name('objectives.duplicate');
});
Route::group([
    'middleware' =>  ['auth','permission:iso-plan']
],function(){
    Route::resource('/iso-plan' , App\Http\Controllers\IsoPlan::class);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-maintenancerecords']
],function(){
    Route::resource('/maintenance-records' , App\Http\Controllers\IsoMaintenanceRecords::class);
    Route::delete('/maintenance-records/{id}', [App\Http\Controllers\IsoMaintenanceRecords::class, 'destroy'])->name('maintenance-records.destroy');
});
Route::group([
    'middleware' =>  ['auth','permission:iso-machinehistorys']
],function(){
    Route::resource('/machine-history' , App\Http\Controllers\IsoMachineHistory::class);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-computerhistorys']
],function(){
    Route::resource('/computer-history' , App\Http\Controllers\IsoComputerHistory::class);
    Route::get('/computer-history/{id}/popup', [App\Http\Controllers\IsoComputerHistory::class, 'popup']);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-itmaintenance']
],function(){
    Route::resource('/computer-records' , App\Http\Controllers\IsoComputerRecords::class);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-emailregistration']
],function(){
    Route::resource('/email-registration' , App\Http\Controllers\IsoEmailRegistration::class);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-knowledgesurvey']
],function(){
    Route::resource('/knowledge-survey' , App\Http\Controllers\IsoKnowledgesurvey::class);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-knowledgerecord']
],function(){
    Route::resource('/knowledge-record' , App\Http\Controllers\IsoKnowledgerecord::class);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-knowledgetransfer']
],function(){
    Route::resource('/knowledge-transfer' , App\Http\Controllers\IsoKnowledgetransfer::class);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-knowledgeregister']
],function(){
    Route::resource('/knowledge-register' , App\Http\Controllers\IsoKnowledgeregister::class);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-documentcontrol']
],function(){
    Route::resource('/document-register' , App\Http\Controllers\IsoDocumentregister::class);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-documentdistribution']
],function(){
    Route::resource('/document-distribution' , App\Http\Controllers\IsoDocumentdistribution::class);
    Route::post('/cancelDistribution' , [App\Http\Controllers\IsoDocumentdistribution::class , 'cancelDistribution']);
    Route::post('/approvedDistribution' , [App\Http\Controllers\IsoDocumentdistribution::class , 'approvedDistribution']);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-documentcorrection']
],function(){
    Route::resource('/document-correction' , App\Http\Controllers\IsoDocumentcorrection::class);
    Route::post('/cancelCorrection' , [App\Http\Controllers\IsoDocumentcorrection::class , 'cancelCorrection']);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-documentdestruction']
],function(){
    Route::resource('/document-destruction' , App\Http\Controllers\IsoDocumentdestruction::class);
    Route::post('/cancelDestruction' , [App\Http\Controllers\IsoDocumentdestruction::class , 'cancelDestruction']);
    Route::post('/cancelDestructionDt' , [App\Http\Controllers\IsoDocumentdestruction::class , 'cancelDestructionDt']);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-externaldocument']
],function(){
    Route::resource('/document-external' , App\Http\Controllers\IsoDocumentexternal::class);
    Route::post('/cancelExternalHd' , [App\Http\Controllers\IsoDocumentexternal::class , 'cancelExternalHd']);
    Route::post('/cancelExternalDt' , [App\Http\Controllers\IsoDocumentexternal::class , 'cancelExternalDt']);
    Route::post('/document-external/save-row/{id}', [App\Http\Controllers\IsoDocumentexternal::class, 'saveRow'])->name('document-external.save-row');
});
Route::group([
    'middleware' =>  ['auth','permission:iso-referencedocuments']
],function(){
    Route::resource('/document-reference' , App\Http\Controllers\IsoDocumentreference::class);
    Route::post('/cancelReference' , [App\Http\Controllers\IsoDocumentreference::class , 'cancelReference']);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-designplan']
],function(){
    Route::resource('/design-plan' , App\Http\Controllers\IsoDesignPlan::class);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-designreview-a']
],function(){
    Route::resource('/design-review-a' , App\Http\Controllers\IsoDesignReviewA::class);
    Route::post('/cancelReviewAHd' , [App\Http\Controllers\IsoDesignReviewA::class , 'cancelReviewAHd']);
    Route::post('/cancelReviewADt' , [App\Http\Controllers\IsoDesignReviewA::class , 'cancelReviewADt']);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-designreview-b']
],function(){
    Route::resource('/design-review-b' , App\Http\Controllers\IsoDesignReviewB::class);
    Route::post('/cancelReviewB' , [App\Http\Controllers\IsoDesignReviewB::class , 'cancelReviewB']);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-detailedtesting']
],function(){
    Route::resource('/detailed-testing' , App\Http\Controllers\IsoDetailedTesting::class);
    Route::post('/cancelTesting' , [App\Http\Controllers\IsoDetailedTesting::class , 'cancelTesting']);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-editdesign']
],function(){
    Route::resource('/design-edit' , App\Http\Controllers\IsoDesignEdit::class);
    Route::post('/cancelDesignedit' , [App\Http\Controllers\IsoDesignEdit::class , 'cancelDesignedit']);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-productregistration']
],function(){
    Route::resource('/product-registration' , App\Http\Controllers\IsoProductRegistration::class);
    Route::post('/cancelRegistrationHd' , [App\Http\Controllers\IsoProductRegistration::class , 'cancelRegistrationHd']);
    Route::post('/cancelRegistrationDt' , [App\Http\Controllers\IsoProductRegistration::class , 'cancelRegistrationDt']);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-qualityplan']
],function(){
    Route::resource('/quality-plan' , App\Http\Controllers\IsoQualityPlan::class);
    Route::post('/cancelQualityplanHd' , [App\Http\Controllers\IsoQualityPlan::class , 'cancelQualityplanHd']);
    Route::post('/cancelQualityplanDt' , [App\Http\Controllers\IsoQualityPlan::class , 'cancelQualityplanDt']);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-productselection']
],function(){
    Route::get('/product-selection-evaluation/{id}', [App\Http\Controllers\IsoProductSelection::class, 'evaluation'])->name('product-selection.evaluation');
    Route::put('/product-selection-evaluation/{id}', [App\Http\Controllers\IsoProductSelection::class, 'updateEvaluation'])->name('product-selection.evaluation.update');
    Route::resource('/product-selection' , App\Http\Controllers\IsoProductSelection::class);
    Route::post('/cancelProductSelectionHd' , [App\Http\Controllers\IsoProductSelection::class , 'cancelProductSelectionHd']);
    Route::post('/cancelProductSelectionDt' , [App\Http\Controllers\IsoProductSelection::class , 'cancelProductSelectionDt']);
    Route::post('/ApprovedProductSelectionHd' , [App\Http\Controllers\IsoProductSelection::class , 'ApprovedProductSelectionHd']);
    Route::post('/updateProductSelection' , [App\Http\Controllers\IsoProductSelection::class , 'updateProductSelection']);
    Route::get('/product-selection-report', [App\Http\Controllers\IsoProductSelection::class, 'report'])->name('product-selection.report');
    Route::resource('/product-selection-master' , App\Http\Controllers\IsoProductSelectionMaster::class);
    Route::post('/cancelProductSelectionMaster' , [App\Http\Controllers\IsoProductSelectionMaster::class , 'cancelProductSelectionMaster']);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-recipientselection']
],function(){
    Route::resource('/recipient-selection' , App\Http\Controllers\IsoRecipientSelection::class);
    Route::post('/cancelRecipientSelection' , [App\Http\Controllers\IsoRecipientSelection::class , 'cancelRecipientSelection']);
    Route::post('/ApprovedRecipientSelection' , [App\Http\Controllers\IsoRecipientSelection::class , 'ApprovedRecipientSelection']);
    Route::post('/updateRecipientSelection' , [App\Http\Controllers\IsoRecipientSelection::class , 'updateRecipientSelection']);
     Route::get('/recipient-selection-report', [App\Http\Controllers\IsoRecipientSelection::class, 'report'])->name('recipient-selection.report');
});
Route::group([
    'middleware' =>  ['auth','permission:iso-selectedproduct']
],function(){
    Route::resource('/product-list-selected' , App\Http\Controllers\IsoProductListSelected::class);
    Route::post('/cancelProductListSelectedHd' , [App\Http\Controllers\IsoProductListSelected::class , 'cancelProductListSelectedHd']);
    Route::post('/cancelProductListSelectedDt' , [App\Http\Controllers\IsoProductListSelected::class , 'cancelProductListSelectedDt']);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-softwaredesign']
],function(){
    Route::resource('/software-design' , App\Http\Controllers\IsoSoftwareDesign::class);
    Route::post('/cancelSoftwareDesignHd' , [App\Http\Controllers\IsoSoftwareDesign::class , 'cancelSoftwareDesignHd']);
    Route::post('/cancelSoftwareDesignDt' , [App\Http\Controllers\IsoSoftwareDesign::class , 'cancelSoftwareDesignDt']);
    Route::post('/approvedSoftwareDesign' , [App\Http\Controllers\IsoSoftwareDesign::class , 'approvedSoftwareDesign']);
});
// ISO 30 //
Route::group([
    'middleware' =>  ['auth','permission:iso-officerepairrequest']
],function(){
    Route::resource('/office-repairreques' , App\Http\Controllers\IsoOfficeRepairrequest::class);
    Route::post('/cancelOfficeRepairrequeHd' , [App\Http\Controllers\IsoOfficeRepairrequest::class , 'cancelOfficeRepairrequeHd']);
    Route::post('/cancelOfficeRepairrequeDt' , [App\Http\Controllers\IsoOfficeRepairrequest::class , 'cancelOfficeRepairrequeDt']);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-itservicerequest']
],function(){
    Route::resource('/itservice-requests' , App\Http\Controllers\IsoItServiceRequest::class);
    Route::post('/cancelItserviceRequests' , [App\Http\Controllers\IsoItServiceRequest::class , 'cancelItserviceRequests']);
    Route::post('/approveItserviceRequests', [App\Http\Controllers\IsoItServiceRequest::class , 'confirmApproved'])->name('itservice-requests.approve');
});
Route::group([
    'middleware' =>  ['auth','permission:iso-itloanreturn']
],function(){
    Route::resource('/it-loanreturns' , App\Http\Controllers\IsoItLoanReturn::class);
    Route::post('/it-loanreturns/auto-save', [App\Http\Controllers\IsoItLoanReturn::class, 'autoSave'])->name('it_loan_returns.auto_save');
    Route::delete('/it-loanreturns/auto-delete/{id}', [App\Http\Controllers\IsoItLoanReturn::class, 'autoDelete'])->name('it_loan_returns.auto_delete');
});
Route::group([
    'middleware' =>  ['auth','permission:iso-calibrationresultfactory']
],function(){
    Route::resource('/calibration-resultfactory' , App\Http\Controllers\IsoCalibrationResultFactory::class);
    Route::get('/calibration/create-1', [App\Http\Controllers\IsoCalibrationResultFactory::class, 'create1'])->name('calibration.create1');
    Route::get('/calibration/create-2', [App\Http\Controllers\IsoCalibrationResultFactory::class, 'create2'])->name('calibration.create2');
    Route::post('/cancelCalibrationFactory' , [App\Http\Controllers\IsoCalibrationResultFactory::class , 'cancelCalibrationFactory']);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-customerservicecomplaint']
],function(){
Route::resource('/customerservice-complaints' , App\Http\Controllers\IsoCustomerServiceComplaint::class);
Route::post('/cancelCustomerserviceComplaint' , [App\Http\Controllers\IsoCustomerServiceComplaint::class , 'cancelCustomerserviceComplaint']);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-companylimited']
],function(){
Route::resource('/company-limiteds' , App\Http\Controllers\IsoCompanyLimited::class);
Route::post('/cancelCompanylimited' , [App\Http\Controllers\IsoCompanyLimited::class , 'cancelCompanylimited']);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-individualplanning']
],function(){
Route::get('/individual-plannings/descriptions', [App\Http\Controllers\IsoIndividualPlanning::class, 'getDescriptionsByProductCode'])->name('individual-plannings.descriptions');
Route::resource('/individual-plannings' , App\Http\Controllers\IsoIndividualPlanning::class);
Route::post('/cancelIndividualplanning' , [App\Http\Controllers\IsoIndividualPlanning::class , 'cancelIndividualplanning']);
Route::resource('/individual-masters' , App\Http\Controllers\IsoIndividualgroupMaster::class);
Route::post('/cancelIndividualmaster' , [App\Http\Controllers\IsoIndividualgroupMaster::class , 'cancelIndividualmaster']);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-elemchptgplanning']
],function(){
Route::resource('/elemchptg-plannings' , App\Http\Controllers\IsoEleMchPtgPlanning::class);
Route::post('/cancelElemchptgplanning' , [App\Http\Controllers\IsoEleMchPtgPlanning::class , 'cancelElemchptgplanning']);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-internalauditplan']
],function(){
Route::resource('/internalaudit-plans' , App\Http\Controllers\IsoInternalAuditPlan::class);
Route::post('/cancelInternalauditplan' , [App\Http\Controllers\IsoInternalAuditPlan::class , 'cancelInternalauditplan']);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-internalauditreport']
],function(){
Route::get('/internalaudit-reports/lists', [App\Http\Controllers\IsoInternalAuditReport::class, 'lists'])->name('internalaudit-reports.lists');
Route::resource('/internalaudit-reports' , App\Http\Controllers\IsoInternalAuditReport::class);
Route::post('/cancelInternalauditreport' , [App\Http\Controllers\IsoInternalAuditReport::class , 'cancelInternalauditreport']);
Route::resource('/internalaudit-masters' , App\Http\Controllers\IsoInternalAuditMaster::class);
Route::post('/cancelInternalauditmaster' , [App\Http\Controllers\IsoInternalAuditMaster::class , 'cancelInternalauditmaster']);
Route::get('/get-internalaudit-master-details/{id}', [App\Http\Controllers\IsoInternalAuditMaster::class, 'getDetails']);
Route::post('/saveInternalauditSchedule', [App\Http\Controllers\IsoInternalAuditMaster::class, 'saveSchedule'])->name('internalaudit-masters.save-schedule');
});
Route::group([
    'middleware' =>  ['auth','permission:iso-managementreview']
],function(){
Route::resource('/management-reviews' , App\Http\Controllers\IsoManagementReview::class);
Route::post('/cancelManagementreview' , [App\Http\Controllers\IsoManagementReview::class , 'cancelManagementreview']);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-inspectionrecode']
],function(){
Route::resource('/inspection-recodes' , App\Http\Controllers\IsoInspectionRecode::class);
Route::post('/cancelInspectionrecode' , [App\Http\Controllers\IsoInspectionRecode::class , 'cancelInspectionrecode']);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-activity5spdt']
],function(){
Route::resource('/activity-5spdts' , App\Http\Controllers\IsoActivity5sPdt::class);
Route::get('/activity-5spdt/create-1', [App\Http\Controllers\IsoActivity5sPdt::class, 'create1'])->name('activity-5spdts.create1');
Route::get('/activity-5spdt/create-2', [App\Http\Controllers\IsoActivity5sPdt::class, 'create2'])->name('activity-5spdts.create2');
Route::post('/cancelActivity5spdt' , [App\Http\Controllers\IsoActivity5sPdt::class , 'cancelActivity5spdt']);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-activity5soff']
],function(){
Route::get('/activity-5soffs/print-quarter', [App\Http\Controllers\IsoActivity5sOff::class, 'printQuarter'])->name('activity-5soffs.print-quarter');
Route::resource('/activity-5soffs' , App\Http\Controllers\IsoActivity5sOff::class);
Route::post('/cancelActivity5off' , [App\Http\Controllers\IsoActivity5sOff::class , 'cancelActivity5off']);
Route::resource('/activityoff-masters' , App\Http\Controllers\IsoActivityOffMaster::class);
Route::post('/cancelActivityoffmaster' , [App\Http\Controllers\IsoActivityOffMaster::class , 'cancelActivityoffmaster']);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-inspectionrecordhb']
],function(){
Route::resource('/inspection-record-hbs' , App\Http\Controllers\IsoInspectionRecordHb::class);
Route::post('/cancelInspectionrecordhb' , [App\Http\Controllers\IsoInspectionRecordHb::class , 'cancelInspectionrecordhb']);
});
Route::group([
    'middleware' =>  ['auth','permission:iso-inspectionrecordsdm']
],function(){
Route::resource('/inspection-record-sdms' , App\Http\Controllers\IsoInspectionRecordSdm::class);
Route::post('/cancelInspectionrecordsdm' , [App\Http\Controllers\IsoInspectionRecordSdm::class , 'cancelInspectionrecordsdm']);
});