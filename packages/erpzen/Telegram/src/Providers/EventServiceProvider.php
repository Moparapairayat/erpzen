<?php

namespace ErpZen\Telegram\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

use App\Events\CreateUser;
use ErpZen\Telegram\Listeners\CreateUserLis;

use App\Events\CreatePurchaseInvoice;
use ErpZen\Telegram\Listeners\CreatePurchaseInvoiceLis;

use ErpZen\Appointment\Events\AppointmentStatus;
use ErpZen\Telegram\Listeners\AppointmentStatusLis;

use ErpZen\Appointment\Events\CreateSchedule;
use ErpZen\Telegram\Listeners\CreateScheduleLis;

use ErpZen\CMMS\Events\CreateComponent;
use ErpZen\Telegram\Listeners\CreateComponentLis;

use ErpZen\CMMS\Events\CreateLocation;
use ErpZen\Telegram\Listeners\CreateLocationLis;

use ErpZen\CMMS\Events\CreateSupplier;
use ErpZen\Telegram\Listeners\CreateSupplierLis;

use ErpZen\CMMS\Events\CreatePreventiveMaintenance;
use ErpZen\Telegram\Listeners\CreatePreventiveMaintenanceLis;

use ErpZen\CMMS\Events\CreateCmmsPos;
use ErpZen\Telegram\Listeners\CreateCmmsPosLis;

use ErpZen\CMMS\Events\CreateWorkOrder;
use ErpZen\Telegram\Listeners\CreateWorkorderLis;

use ErpZen\CMMS\Events\CreateWorkRequest;
use ErpZen\Telegram\Listeners\CreateWorkRequestLis;

use ErpZen\Contract\Events\CreateContract;
use ErpZen\Telegram\Listeners\CreateContractLis;

use ErpZen\Lead\Events\CreateLead;
use ErpZen\Telegram\Listeners\CreateLeadLis;

use ErpZen\Lead\Events\LeadConvertDeal;
use ErpZen\Telegram\Listeners\LeadConvertDealLis;

use ErpZen\Lead\Events\CreateDeal;
use ErpZen\Telegram\Listeners\CreateDealLis;

use ErpZen\Lead\Events\LeadMoved;
use ErpZen\Telegram\Listeners\LeadMovedLis;

use ErpZen\Lead\Events\DealMoved;
use ErpZen\Telegram\Listeners\DealMovedLis;

use ErpZen\Sales\Events\CreateSalesQuote;
use ErpZen\Telegram\Listeners\CreateSalesQuoteLis;

use ErpZen\Sales\Events\CreateSalesOrder;
use ErpZen\Telegram\Listeners\CreateSalesOrderLis;

use App\Events\CreateSalesInvoice;
use ErpZen\Telegram\Listeners\CreateSalesInvoiceLis;

use App\Events\CreateSalesProposal;
use ErpZen\Telegram\Listeners\CreateSalesProposalLis;

use App\Events\CreateWarehouse;
use ErpZen\Telegram\Listeners\CreateWarehouseLis;

use App\Events\PostSalesInvoice;
use ErpZen\Telegram\Listeners\PostSalesInvoiceLis;

use App\Events\SentSalesProposal;
use ErpZen\Telegram\Listeners\SentSalesProposalLis;

use ErpZen\Account\Events\CreateBankTransfer;
use ErpZen\Telegram\Listeners\CreateBankTransferLis;

use ErpZen\Account\Events\CreateCustomer;
use ErpZen\Telegram\Listeners\CreateCustomerLis;

use ErpZen\Account\Events\CreateRevenue;
use ErpZen\Telegram\Listeners\CreateRevenueLis;

use ErpZen\Account\Events\CreateVendor;
use ErpZen\Telegram\Listeners\CreateVendorLis;

use ErpZen\Sales\Events\CreateSalesMeeting;
use ErpZen\Telegram\Listeners\CreateSalesMeetingLis;

use ErpZen\Taskly\Events\CreateProject;
use ErpZen\Telegram\Listeners\CreateProjectLis;

use ErpZen\Taskly\Events\CreateProjectTask;
use ErpZen\Telegram\Listeners\CreateProjectTaskLis;

use ErpZen\Taskly\Events\CreateProjectBug;
use ErpZen\Telegram\Listeners\CreateProjectBugLis;

use ErpZen\Taskly\Events\CreateProjectMilestone;
use ErpZen\Telegram\Listeners\CreateProjectMilestoneLis;

use ErpZen\Taskly\Events\UpdateProjectTaskStage;
use ErpZen\Telegram\Listeners\UpdateProjectTaskStageLis;

use ErpZen\Taskly\Events\CreateTaskComment;
use ErpZen\Telegram\Listeners\CreateTaskCommentLis;

use ErpZen\ZoomMeeting\Events\CreateZoomMeeting;
use ErpZen\Telegram\Listeners\CreateZoommeetingLis;

use ErpZen\FixEquipment\Events\CreateFixEquipmentAccessory;
use ErpZen\Telegram\Listeners\CreateFixEquipmentAccessoryLis;

use ErpZen\FixEquipment\Events\CreateFixEquipmentAsset;
use ErpZen\Telegram\Listeners\CreateFixEquipmentAssetLis;

use ErpZen\FixEquipment\Events\CreateFixEquipmentAudit;
use ErpZen\Telegram\Listeners\CreateFixEquipmentAuditLis;

use ErpZen\FixEquipment\Events\CreateFixEquipmentComponent;
use ErpZen\Telegram\Listeners\CreateFixEquipmentComponentLis;

use ErpZen\FixEquipment\Events\CreateFixEquipmentConsumable;
use ErpZen\Telegram\Listeners\CreateFixEquipmentConsumableLis;

use ErpZen\FixEquipment\Events\CreateFixEquipmentLicense;
use ErpZen\Telegram\Listeners\CreateFixEquipmentLicenseLis;

use ErpZen\FixEquipment\Events\CreateFixEquipmentLocation;
use ErpZen\Telegram\Listeners\CreateFixEquipmentLocationLis;

use ErpZen\FixEquipment\Events\CreateFixEquipmentMaintenance;
use ErpZen\Telegram\Listeners\CreateFixEquipmentMaintenanceLis;

use ErpZen\Feedback\Events\CreateHistory;
use ErpZen\Telegram\Listeners\CreateHistoryLis;

use ErpZen\Feedback\Events\CreateTemplate;
use ErpZen\Telegram\Listeners\CreateTemplateLis;

use ErpZen\VisitorManagement\Events\CreateVisitor;
use ErpZen\Telegram\Listeners\CreateVisitorLis;

use ErpZen\VisitorManagement\Events\CreateVisitPurpose;
use ErpZen\Telegram\Listeners\CreateVisitPurposeLis;

use ErpZen\School\Events\CreateEmployee;
use ErpZen\Telegram\Listeners\CreateSchoolEmployeeLis;

use ErpZen\School\Events\CreateAdmission;
use ErpZen\Telegram\Listeners\CreateAdmissionLis;

use ErpZen\School\Events\CreateParent;
use ErpZen\Telegram\Listeners\CreateParentLis;

use ErpZen\School\Events\CreateStudent;
use ErpZen\Telegram\Listeners\CreateSchoolStudentLis;

use ErpZen\School\Events\CreateHomework;
use ErpZen\Telegram\Listeners\CreateHomeworkLis;

use ErpZen\School\Events\CreateSubject;
use ErpZen\Telegram\Listeners\CreateSubjectLis;

use ErpZen\School\Events\CreateClassTimetable;
use ErpZen\Telegram\Listeners\CreateClassTimetableLis;

use ErpZen\CleaningManagement\Events\CreateCleaningTeam;
use ErpZen\Telegram\Listeners\CreateCleaningTeamLis;

use ErpZen\Telegram\Listeners\CreateCleaningBookingLis;
use ErpZen\CleaningManagement\Events\CreateCleaningBooking;

use ErpZen\CleaningManagement\Events\CreateCleaningInvoice;
use ErpZen\Telegram\Listeners\CreateCleaningInvoiceLis;

use ErpZen\MachineRepairManagement\Events\CreateMachine;
use ErpZen\MachineRepairManagement\Events\CreateMachineRepairRequest;

use ErpZen\Telegram\Listeners\CreateMachineLis;
use ErpZen\Telegram\Listeners\CreateMachineRepairRequestLis;

use ErpZen\HospitalManagement\Events\CreateHospitalDoctor;
use ErpZen\Telegram\Listeners\CreateHospitalDoctorLis;

use ErpZen\HospitalManagement\Events\CreateHospitalMedicine;
use ErpZen\Telegram\Listeners\CreateHospitalMedicineLis;

use ErpZen\HospitalManagement\Events\CreateHospitalPatient;
use ErpZen\Telegram\Listeners\CreateHospitalPatientLis;

use ErpZen\HospitalManagement\Events\CreateHospitalAppointment;
use ErpZen\Telegram\Listeners\CreateHospitalAppointmentLis;

use ErpZen\Timesheet\Events\CreateTimesheet;
use ErpZen\Telegram\Listeners\CreateTimesheetLis;

use ErpZen\Notes\Events\CreateNote;
use ErpZen\Telegram\Listeners\CreateNoteLis;

use ErpZen\Internalknowledge\Events\CreateInternalknowledgeBook;
use ErpZen\Telegram\Listeners\CreateInternalknowledgeBookLis;

use ErpZen\Internalknowledge\Events\CreateInternalknowledgeArticle;
use ErpZen\Telegram\Listeners\CreateInternalknowledgeArticleLis;

use ErpZen\InnovationCenter\Events\CreateCreativity;
use ErpZen\Telegram\Listeners\CreateCreativityLis;

use ErpZen\InnovationCenter\Events\CreateChallenge;
use ErpZen\Telegram\Listeners\CreateChallengeLis;

use ErpZen\InnovationCenter\Events\CreateCategory;
use ErpZen\Telegram\Listeners\CreateCategoryLis;

use ErpZen\ToDo\Events\CreateToDo;
use ErpZen\Telegram\Listeners\CreateToDoLis;

use ErpZen\ToDo\Events\CompleteToDo;
use ErpZen\Telegram\Listeners\CompleteToDoLis;

use ErpZen\Documents\Events\CreateDocument;
use ErpZen\Telegram\Listeners\CreateDocumentLis;

use ErpZen\Documents\Events\StatusChangeDocument;
use ErpZen\Telegram\Listeners\StatusChangeDocumentLis;

use ErpZen\Hrm\Events\CreateAnnouncement;
use ErpZen\Telegram\Listeners\CreateAnnouncementLis;

use ErpZen\Hrm\Events\CreateAward;
use ErpZen\Telegram\Listeners\CreateAwardLis;

use ErpZen\Hrm\Events\CreateEvent;
use ErpZen\Telegram\Listeners\CreateEventLis;

use ErpZen\Hrm\Events\CreateHoliday;
use ErpZen\Telegram\Listeners\CreateHolidayLis;

use ErpZen\Hrm\Events\CreatePayroll;
use ErpZen\Telegram\Listeners\CreatePayrollLis;

use ErpZen\Hrm\Events\UpdateLeaveStatus;
use ErpZen\Telegram\Listeners\UpdateLeaveStatusLis;

use ErpZen\Taskly\Events\UpdateTaskStage;
use ErpZen\Telegram\Listeners\UpdateTaskStageLis;

use ErpZen\WordpressWoocommerce\Events\CreateWoocommerceProduct;
use ErpZen\Telegram\Listeners\CreateWoocommerceProductLis;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        CreateUser::class => [
            CreateUserLis::class,
        ],

        PostSalesInvoice::class => [
            PostSalesInvoiceLis::class,
        ],

        SentSalesProposal::class => [
            SentSalesProposalLis::class,
        ],

        CreatePurchaseInvoice::class => [
            CreatePurchaseInvoiceLis::class,
        ],

        CreateWarehouse::class => [
            CreateWarehouseLis::class,
        ],

        CreateSalesProposal::class => [
            CreateSalesProposalLis::class,
        ],

        CreateCustomer::class => [
            CreateCustomerLis::class,
        ],

        CreateVendor::class => [
            CreateVendorLis::class,
        ],

        CreateRevenue::class => [
            CreateRevenueLis::class,
        ],

        CreateBankTransfer::class => [
            CreateBankTransferLis::class,
        ],

        AppointmentStatus::class => [
            AppointmentStatusLis::class,
        ],

        CreateSchedule::class => [
            CreateScheduleLis::class,
        ],

        CreateLocation::class => [
            CreateLocationLis::class,
        ],

        CreateSupplier::class => [
            CreateSupplierLis::class,
        ],

        CreateComponent::class => [
            CreateComponentLis::class,
        ],

        CreatePreventiveMaintenance::class => [
            CreatePreventiveMaintenanceLis::class,
        ],

        CreateCmmsPos::class => [
            CreateCmmsPosLis::class,
        ],

        CreateWorkOrder::class => [
            CreateWorkorderLis::class,
        ],

        CreateWorkRequest::class => [
            CreateWorkRequestLis::class,
        ],

        CreateContract::class => [
            CreateContractLis::class,
        ],

        CreatePayroll::class => [
            CreatePayrollLis::class,
        ],

        CreateAward::class => [
            CreateAwardLis::class,
        ],

        CreateEvent::class => [
            CreateEventLis::class,
        ],

        UpdateLeaveStatus::class => [
            UpdateLeaveStatusLis::class,
        ],

        CreateAnnouncement::class => [
            CreateAnnouncementLis::class,
        ],

        CreateHoliday::class => [
            CreateHolidayLis::class,
        ],

        CreateLead::class => [
            CreateLeadLis::class,
        ],

        LeadConvertDeal::class => [
            LeadConvertDealLis::class,
        ],

        CreateDeal::class => [
            CreateDealLis::class,
        ],

        LeadMoved::class => [
            LeadMovedLis::class,
        ],

        DealMoved::class => [
            DealMovedLis::class,
        ],

        CreateSalesQuote::class => [
            CreateSalesQuoteLis::class,
        ],

        CreateSalesOrder::class => [
            CreateSalesOrderLis::class,
        ],

        CreateSalesInvoice::class => [
            CreateSalesInvoiceLis::class,
        ],

        CreateSalesMeeting::class => [
            CreateSalesMeetingLis::class,
        ],

        CreateProject::class => [
            CreateProjectLis::class,
        ],

        CreateProjectTask::class => [
            CreateProjectTaskLis::class,
        ],

        CreateProjectBug::class => [
            CreateProjectBugLis::class,
        ],

        CreateProjectMilestone::class => [
            CreateProjectMilestoneLis::class,
        ],

        UpdateProjectTaskStage::class => [
            UpdateProjectTaskStageLis::class,
        ],

        UpdateTaskStage::class => [
            UpdateTaskStageLis::class,
        ],

        CreateTaskComment::class => [
            CreateTaskCommentLis::class,
        ],

        CreateZoomMeeting::class => [
            CreateZoommeetingLis::class
        ],

        CreateFixEquipmentAccessory::class => [
            CreateFixEquipmentAccessoryLis::class,
        ],

        CreateFixEquipmentAsset::class => [
            CreateFixEquipmentAssetLis::class,
        ],

        CreateFixEquipmentAudit::class => [
            CreateFixEquipmentAuditLis::class,
        ],

        CreateFixEquipmentComponent::class => [
            CreateFixEquipmentComponentLis::class,
        ],

        CreateFixEquipmentConsumable::class => [
            CreateFixEquipmentConsumableLis::class,
        ],

        CreateFixEquipmentLicense::class => [
            CreateFixEquipmentLicenseLis::class,
        ],

        CreateFixEquipmentLocation::class => [
            CreateFixEquipmentLocationLis::class,
        ],

        CreateFixEquipmentMaintenance::class => [
            CreateFixEquipmentMaintenanceLis::class,
        ],

        CreateVisitor::class => [
            CreateVisitorLis::class,
        ],

        CreateVisitPurpose::class => [
            CreateVisitPurposeLis::class,
        ],

        CreateTemplate::class => [
            CreateTemplateLis::class,
        ],

        CreateHistory::class => [
            CreateHistoryLis::class,
        ],

        CreateEmployee::class => [
            CreateSchoolEmployeeLis::class,
        ],

        CreateAdmission::class => [
            CreateAdmissionLis::class,
        ],

        CreateParent::class => [
            CreateParentLis::class,
        ],

        CreateStudent::class => [
            CreateSchoolStudentLis::class,
        ],

        CreateHomework::class => [
            CreateHomeworkLis::class,
        ],

        CreateSubject::class => [
            CreateSubjectLis::class,
        ],

        CreateClassTimetable::class => [
            CreateClassTimetableLis::class,
        ],

        CreateCleaningTeam::class => [
            CreateCleaningTeamLis::class,
        ],

        CreateCleaningBooking::class => [
            CreateCleaningBookingLis::class,
        ],

        CreateCleaningInvoice::class => [
            CreateCleaningInvoiceLis::class,
        ],

        CreateMachine::class => [
            CreateMachineLis::class,
        ],

        CreateMachineRepairRequest::class => [
            CreateMachineRepairRequestLis::class,
        ],

        CreateHospitalDoctor::class => [
            CreateHospitalDoctorLis::class,
        ],

        CreateHospitalPatient::class => [
            CreateHospitalPatientLis::class,
        ],

        CreateHospitalAppointment::class => [
            CreateHospitalAppointmentLis::class,
        ],

        CreateHospitalMedicine::class => [
            CreateHospitalMedicineLis::class,
        ],

        CreateTimesheet::class => [
            CreateTimesheetLis::class,
        ],

        CreateNote::class => [
            CreateNoteLis::class,
        ],

        CreateInternalknowledgeArticle::class => [
            CreateInternalknowledgeArticleLis::class,
        ],

        CreateInternalknowledgeBook::class => [
            CreateInternalknowledgeBookLis::class,
        ],

        CreateCreativity::class => [
            CreateCreativityLis::class,
        ],

        CreateChallenge::class => [
            CreateChallengeLis::class,
        ],

        CreateCategory::class => [
            CreateCategoryLis::class,
        ],

        CreateToDo::class => [
            CreateToDoLis::class,
        ],

        CompleteToDo::class => [
            CompleteToDoLis::class,
        ],

        CreateDocument::class => [
            CreateDocumentLis::class,
        ],

        StatusChangeDocument::class => [
            StatusChangeDocumentLis::class,
        ],

        CreateWoocommerceProduct::class => [
            CreateWoocommerceProductLis::class,
        ],
    ];
}
