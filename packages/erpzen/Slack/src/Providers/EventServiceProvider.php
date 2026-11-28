<?php

namespace ErpZen\Slack\Providers;

use App\Events\CreatePurchaseInvoice;
use App\Events\CreateSalesInvoice;
use App\Events\CreateSalesProposal;
use App\Events\CreateUser;
use App\Events\CreateWarehouse;
use App\Events\PostSalesInvoice;
use App\Events\SentSalesProposal;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use ErpZen\Account\Events\CreateCustomer;
use ErpZen\Account\Events\CreateRevenue;
use ErpZen\Account\Events\CreateVendor;
use ErpZen\Appointment\Events\AppointmentStatus;
use ErpZen\Appointment\Events\CreateAppointment;
use ErpZen\CleaningManagement\Events\CreateCleaningBooking;
use ErpZen\CleaningManagement\Events\CreateCleaningInvoice;
use ErpZen\CleaningManagement\Events\CreateCleaningTeam;
use ErpZen\CMMS\Events\CreateCmmsPos;
use ErpZen\CMMS\Events\CreateComponent;
use ErpZen\CMMS\Events\CreateLocation;
use ErpZen\CMMS\Events\CreatePreventiveMaintenance;
use ErpZen\CMMS\Events\CreateSupplier;
use ErpZen\CMMS\Events\CreateWorkOrder;
use ErpZen\CMMS\Events\CreateWorkrequest;
use ErpZen\Contract\Events\CreateContract;
use ErpZen\Documents\Events\CreateDocument;
use ErpZen\FixEquipment\Events\CreateFixEquipmentAccessory;
use ErpZen\FixEquipment\Events\CreateFixEquipmentAsset;
use ErpZen\FixEquipment\Events\CreateFixEquipmentAudit;
use ErpZen\FixEquipment\Events\CreateFixEquipmentComponent;
use ErpZen\FixEquipment\Events\CreateFixEquipmentConsumable;
use ErpZen\FixEquipment\Events\CreateFixEquipmentLicense;
use ErpZen\FixEquipment\Events\CreateFixEquipmentLocation;
use ErpZen\FixEquipment\Events\CreateFixEquipmentMaintenance;
use ErpZen\FormBuilder\Events\CreateForm;
use ErpZen\FormBuilder\Events\FormConverted;
use ErpZen\HospitalManagement\Events\CreateHospitalAppointment;
use ErpZen\HospitalManagement\Events\CreateHospitalDoctor;
use ErpZen\HospitalManagement\Events\CreateHospitalMedicine;
use ErpZen\HospitalManagement\Events\CreateHospitalPatient;
use ErpZen\Hrm\Events\CreateAward;
use ErpZen\InnovationCenter\Events\CreateCategory;
use ErpZen\InnovationCenter\Events\CreateChallenge;
use ErpZen\InnovationCenter\Events\CreateCreativity;
use ErpZen\Internalknowledge\Events\CreateInternalknowledgeArticle;
use ErpZen\Internalknowledge\Events\CreateInternalknowledgeBook;
use ErpZen\Lead\Events\CreateDeal;
use ErpZen\Lead\Events\CreateLead;
use ErpZen\Lead\Events\DealMoved;
use ErpZen\Lead\Events\LeadConvertDeal;
use ErpZen\Lead\Events\LeadMoved;
use ErpZen\MachineRepairManagement\Events\CreateMachine;
use ErpZen\MachineRepairManagement\Events\CreateMachineRepairRequest;
use ErpZen\Notes\Events\CreateNote;
use ErpZen\Portfolio\Events\CreatePortfolio;
use ErpZen\Recruitment\Events\ConvertOfferToEmployee;
use ErpZen\Recruitment\Events\CreateCandidate;
use ErpZen\Recruitment\Events\CreateInterview;
use ErpZen\Recruitment\Events\CreateJobPosting;
use ErpZen\Retainer\Events\CreateRetainer;
use ErpZen\Retainer\Events\CreateRetainerPayment;
use ErpZen\Sales\Events\CreateSalesMeeting;
use ErpZen\Sales\Events\CreateSalesOrder;
use ErpZen\Sales\Events\CreateSalesQuote;
use ErpZen\School\Events\CreateAdmission;
use ErpZen\School\Events\CreateClassTimetable;
use ErpZen\School\Events\CreateHomework;
use ErpZen\School\Events\CreateParent;
use ErpZen\School\Events\CreateStudent;
use ErpZen\School\Events\CreateSubject;
use ErpZen\Slack\Listeners\AppointmentStatusLis;
use ErpZen\Slack\Listeners\CompleteToDoLis;
use ErpZen\Slack\Listeners\ConvertOfferToEmployeeLis;
use ErpZen\Slack\Listeners\CreateAdmissionLis;
use ErpZen\Slack\Listeners\CreateAppointmentLis;
use ErpZen\Slack\Listeners\CreateAwardLis;
use ErpZen\Slack\Listeners\CreateCandidateLis;
use ErpZen\Slack\Listeners\CreateCategoryLis;
use ErpZen\Slack\Listeners\CreateChallengeLis;
use ErpZen\Slack\Listeners\CreateClassTimetableLis;
use ErpZen\Slack\Listeners\CreateCleaningBookingLis;
use ErpZen\Slack\Listeners\CreateCleaningInvoiceLis;
use ErpZen\Slack\Listeners\CreateCleaningTeamLis;
use ErpZen\Slack\Listeners\CreateCmmsPosLis;
use ErpZen\Slack\Listeners\CreateComponentLis;
use ErpZen\Slack\Listeners\CreateContractLis;
use ErpZen\Slack\Listeners\CreateCourseLis;
use ErpZen\Slack\Listeners\CreateCreativityLis;
use ErpZen\Slack\Listeners\CreateCustomerLis;
use ErpZen\Slack\Listeners\CreateCustomPageLis;
use ErpZen\Slack\Listeners\CreateDealLis;
use ErpZen\Slack\Listeners\CreateDocumentLis;
use ErpZen\Slack\Listeners\CreateFixEquipmentAccessoryLis;
use ErpZen\Slack\Listeners\CreateFixEquipmentAssetLis;
use ErpZen\Slack\Listeners\CreateFixEquipmentAuditLis;
use ErpZen\Slack\Listeners\CreateFixEquipmentComponentLis;
use ErpZen\Slack\Listeners\CreateFixEquipmentConsumableLis;
use ErpZen\Slack\Listeners\CreateFixEquipmentLicenseLis;
use ErpZen\Slack\Listeners\CreateFixEquipmentLocationLis;
use ErpZen\Slack\Listeners\CreateFixEquipmentMaintenanceLis;
use ErpZen\Slack\Listeners\CreateFormLis;
use ErpZen\Slack\Listeners\CreateHistoryLis;
use ErpZen\Slack\Listeners\CreateHomeworkLis;
use ErpZen\Slack\Listeners\CreateHospitalAppointmentLis;
use ErpZen\Slack\Listeners\CreateHospitalDoctorLis;
use ErpZen\Slack\Listeners\CreateHospitalMedicineLis;
use ErpZen\Slack\Listeners\CreateHospitalPatientLis;
use ErpZen\Slack\Listeners\CreateInternalknowledgeArticleLis;
use ErpZen\Slack\Listeners\CreateInternalknowledgeBookLis;
use ErpZen\Slack\Listeners\CreateInterviewLis;
use ErpZen\Slack\Listeners\CreateJobPostingLis;
use ErpZen\Slack\Listeners\CreateLeadLis;
use ErpZen\Slack\Listeners\CreateLocationLis;
use ErpZen\Slack\Listeners\CreateMachineLis;
use ErpZen\Slack\Listeners\CreateMachineRepairRequestLis;
use ErpZen\Slack\Listeners\CreateNoteLis;
use ErpZen\Slack\Listeners\CreateOrderLis;
use ErpZen\Slack\Listeners\CreateParentLis;
use ErpZen\Slack\Listeners\CreatePortfolioLis;
use ErpZen\Slack\Listeners\CreatePreventiveMaintenanceLis;
use ErpZen\Slack\Listeners\CreateProjectBugLis;
use ErpZen\Slack\Listeners\CreateProjectLis;
use ErpZen\Slack\Listeners\CreateProjectMilestoneLis;
use ErpZen\Slack\Listeners\CreateProjectTaskLis;
use ErpZen\Slack\Listeners\CreatePurchaseInvoiceLis;
use ErpZen\Slack\Listeners\CreateRetainerLis;
use ErpZen\Slack\Listeners\CreateRetainerPaymentLis;
use ErpZen\Slack\Listeners\CreateRevenueLis;
use ErpZen\Slack\Listeners\CreateSalesInvoiceLis;
use ErpZen\Slack\Listeners\CreateSalesMeetingLis;
use ErpZen\Slack\Listeners\CreateSalesOrderLis;
use ErpZen\Slack\Listeners\CreateSalesProposalLis;
use ErpZen\Slack\Listeners\CreateSalesQuoteLis;
use ErpZen\Slack\Listeners\CreateSpreadsheetLis;
use ErpZen\Slack\Listeners\CreateStudentLis;
use ErpZen\Slack\Listeners\CreateSubjectLis;
use ErpZen\Slack\Listeners\CreateSupplierLis;
use ErpZen\Slack\Listeners\CreateTaskCommentLis;
use ErpZen\Slack\Listeners\CreateTimesheetLis;
use ErpZen\Slack\Listeners\CreateTimeTrackerLis;
use ErpZen\Slack\Listeners\CreateToDoLis;
use ErpZen\Slack\Listeners\CreateTrainerLis;
use ErpZen\Slack\Listeners\CreateUserLis;
use ErpZen\Slack\Listeners\CreateVendorLis;
use ErpZen\Slack\Listeners\CreateVisitorLis;
use ErpZen\Slack\Listeners\CreateWarehouseLis;
use ErpZen\Slack\Listeners\CreateWoocommerceProductLis;
use ErpZen\Slack\Listeners\CreateWorkorderLis;
use ErpZen\Slack\Listeners\CreateWorkrequestLis;
use ErpZen\Slack\Listeners\CreateZoommeetingLis;
use ErpZen\Slack\Listeners\DealMovedLis;
use ErpZen\Slack\Listeners\FormConvertedLis;
use ErpZen\Slack\Listeners\LeadConvertDealLis;
use ErpZen\Slack\Listeners\LeadMovedLis;
use ErpZen\Slack\Listeners\PostSalesInvoiceLis;
use ErpZen\Slack\Listeners\SentSalesProposalLis;
use ErpZen\Slack\Listeners\UpdateProjectTaskStageLis;
use ErpZen\Spreadsheet\Events\CreateSpreadsheet;
use ErpZen\Taskly\Events\CreateProject;
use ErpZen\Taskly\Events\CreateProjectBug;
use ErpZen\Taskly\Events\CreateProjectMilestone;
use ErpZen\Taskly\Events\CreateProjectTask;
use ErpZen\Taskly\Events\CreateTaskComment;
use ErpZen\Taskly\Events\UpdateProjectTaskStage;
use ErpZen\Timesheet\Events\CreateTimesheet;
use ErpZen\TimeTracker\Events\CreateTimeTracker;
use ErpZen\ToDo\Events\CompleteToDo;
use ErpZen\ToDo\Events\CreateToDo;
use ErpZen\Training\Events\CreateTrainer;
use ErpZen\VisitorManagement\Events\CreateVisitor;
use ErpZen\WordpressWoocommerce\Events\CreateWoocommerceProduct;
use ErpZen\ZoomMeeting\Events\CreateZoomMeeting;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        CreateUser::class => [
            CreateUserLis::class,
        ],
        CreateSalesInvoice::class => [
            CreateSalesInvoiceLis::class
        ],
        PostSalesInvoice::class => [
            PostSalesInvoiceLis::class
        ],
        CreateSalesProposal::class => [
            CreateSalesProposalLis::class
        ],
        SentSalesProposal::class => [
            SentSalesProposalLis::class
        ],
        CreatePurchaseInvoice::class => [
            CreatePurchaseInvoiceLis::class
        ],
        CreateWarehouse::class => [
            CreateWarehouseLis::class
        ],
        CreateCustomer::class => [
            CreateCustomerLis::class
        ],
        CreateVendor::class => [
            CreateVendorLis::class
        ],
        CreateRevenue::class => [
            CreateRevenueLis::class
        ],
        CreateAppointment::class => [
            CreateAppointmentLis::class
        ],
        AppointmentStatus::class => [
            AppointmentStatusLis::class
        ],
        CreateWorkrequest::class => [
            CreateWorkrequestLis::class
        ],
        CreateSupplier::class => [
            CreateSupplierLis::class
        ],
        CreateCmmsPos::class => [
            CreateCmmsPosLis::class
        ],
        CreateWorkOrder::class => [
            CreateWorkorderLis::class
        ],
        CreateComponent::class => [
            CreateComponentLis::class
        ],
        CreateLocation::class => [
            CreateLocationLis::class
        ],
        CreatePreventiveMaintenance::class => [
            CreatePreventiveMaintenanceLis::class
        ],
        CreateContract::class => [
            CreateContractLis::class
        ],
        CreateAward::class => [
            CreateAwardLis::class,
        ],
        CreateLead::class => [
            CreateLeadLis::class
        ],
        LeadConvertDeal::class => [
            LeadConvertDealLis::class
        ],
        CreateDeal::class => [
            CreateDealLis::class
        ],
        LeadMoved::class => [
            LeadMovedLis::class
        ],
        DealMoved::class => [
            DealMovedLis::class
        ],
        CreateCandidate::class => [
            CreateCandidateLis::class
        ],
        CreateInterview::class => [
            CreateInterviewLis::class
        ],
        ConvertOfferToEmployee::class => [
            ConvertOfferToEmployeeLis::class
        ],
        CreateJobPosting::class => [
            CreateJobPostingLis::class
        ],
        CreateRetainer::class => [
            CreateRetainerLis::class
        ],
        CreateRetainerPayment::class => [
            CreateRetainerPaymentLis::class
        ],
        CreateSalesQuote::class => [
            CreateSalesQuoteLis::class
        ],
        CreateSalesOrder::class => [
            CreateSalesOrderLis::class
        ],
        CreateSalesMeeting::class => [
            CreateSalesMeetingLis::class
        ],
        CreateProject::class => [
            CreateProjectLis::class
        ],
        CreateProjectTask::class => [
            CreateProjectTaskLis::class
        ],
        CreateProjectBug::class => [
            CreateProjectBugLis::class
        ],
        CreateProjectMilestone::class => [
            CreateProjectMilestoneLis::class
        ],
        UpdateProjectTaskStage::class => [
            UpdateProjectTaskStageLis::class
        ],
        CreateTaskComment::class => [
            CreateTaskCommentLis::class
        ],
        CreateTrainer::class => [
            CreateTrainerLis::class
        ],
        CreateZoomMeeting::class => [
            CreateZoommeetingLis::class
        ],
        CreatePortfolio::class => [
            CreatePortfolioLis::class
        ],
        CreateSpreadsheet::class => [
            CreateSpreadsheetLis::class
        ],
        CreateFixEquipmentAccessory::class => [
            CreateFixEquipmentAccessoryLis::class
        ],
        CreateFixEquipmentAsset::class => [
            CreateFixEquipmentAssetLis::class
        ],
        CreateFixEquipmentAudit::class => [
            CreateFixEquipmentAuditLis::class
        ],
        CreateFixEquipmentComponent::class => [
            CreateFixEquipmentComponentLis::class
        ],
        CreateFixEquipmentConsumable::class => [
            CreateFixEquipmentConsumableLis::class
        ],
        CreateFixEquipmentLicense::class => [
            CreateFixEquipmentLicenseLis::class
        ],
        CreateFixEquipmentLocation::class => [
            CreateFixEquipmentLocationLis::class
        ],
        CreateFixEquipmentMaintenance::class => [
            CreateFixEquipmentMaintenanceLis::class
        ],
        CreateVisitor::class => [
            CreateVisitorLis::class
        ],
        CreateWoocommerceProduct::class => [
            CreateWoocommerceProductLis::class
        ],
        CreateAdmission::class => [
            CreateAdmissionLis::class
        ],
        CreateParent::class => [
            CreateParentLis::class
        ],
        CreateStudent::class => [
            CreateStudentLis::class
        ],
        CreateHomework::class => [
            CreateHomeworkLis::class
        ],
        CreateSubject::class => [
            CreateSubjectLis::class
        ],
        CreateClassTimetable::class => [
            CreateClassTimetableLis::class
        ],
        CreateCleaningTeam::class => [
            CreateCleaningTeamLis::class
        ],
        CreateCleaningBooking::class => [
            CreateCleaningBookingLis::class
        ],
        CreateCleaningInvoice::class => [
            CreateCleaningInvoiceLis::class
        ],
        CreateTimeTracker::class => [
            CreateTimeTrackerLis::class
        ],
        CreateMachine::class => [
            CreateMachineLis::class
        ],
        CreateMachineRepairRequest::class => [
            CreateMachineRepairRequestLis::class
        ],
        CreateHospitalDoctor::class => [
            CreateHospitalDoctorLis::class
        ],
        CreateHospitalPatient::class => [
            CreateHospitalPatientLis::class
        ],
        CreateHospitalAppointment::class => [
            CreateHospitalAppointmentLis::class
        ],
        CreateHospitalMedicine::class => [
            CreateHospitalMedicineLis::class
        ],
        CreateForm::class => [
            CreateFormLis::class
        ],
        FormConverted::class => [
            FormConvertedLis::class
        ],
        CreateTimesheet::class => [
            CreateTimesheetLis::class
        ],
        CreateNote::class => [
            CreateNoteLis::class
        ],
        CreateInternalknowledgeArticle::class => [
            CreateInternalknowledgeArticleLis::class
        ],
        CreateInternalknowledgeBook::class => [
            CreateInternalknowledgeBookLis::class
        ],
        CreateCreativity::class => [
            CreateCreativityLis::class
        ],
        CreateChallenge::class => [
            CreateChallengeLis::class
        ],
        CreateCategory::class => [
            CreateCategoryLis::class
        ],
        CreateToDo::class => [
            CreateToDoLis::class
        ],
        CompleteToDo::class => [
            CompleteToDoLis::class
        ],
        CreateDocument::class => [
            CreateDocumentLis::class
        ],

    ];
}
