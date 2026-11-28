<?php

namespace ErpZen\Twilio\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

use App\Events\CreateSalesProposal;
use App\Events\PostSalesInvoice;
use App\Events\SentSalesProposal;
use App\Events\CreatePurchaseInvoice;
use App\Events\CreateUser;
use App\Events\CreateWarehouse;
use App\Events\CreateSalesInvoice;


use ErpZen\Account\Events\CreateBankTransfer;
use ErpZen\Account\Events\CreateCustomer;
use ErpZen\Account\Events\CreateRevenue;
use ErpZen\Account\Events\CreateVendor;

use ErpZen\Appointment\Events\AppointmentStatus;
use ErpZen\Appointment\Events\CreateSchedule;

use ErpZen\CleaningManagement\Events\CreateCleaningBooking;
use ErpZen\CleaningManagement\Events\CreateCleaningInvoice;
use ErpZen\CleaningManagement\Events\CreateCleaningTeam;

use ErpZen\CMMS\Events\CreateCmmsPos;
use ErpZen\CMMS\Events\CreateComponent;
use ErpZen\CMMS\Events\CreateLocation;
use ErpZen\CMMS\Events\CreatePreventiveMaintenance;
use ErpZen\CMMS\Events\CreateSupplier;
use ErpZen\CMMS\Events\CreateWorkOrder;
use ErpZen\CMMS\Events\CreateWorkRequest;

use ErpZen\Contract\Events\CreateContract;

use ErpZen\Documents\Events\CreateDocument;
use ErpZen\Documents\Events\StatusChangeDocument;

use ErpZen\Feedback\Events\CreateHistory;
use ErpZen\Feedback\Events\CreateTemplate;

use ErpZen\FixEquipment\Events\CreateFixEquipmentAccessory;
use ErpZen\FixEquipment\Events\CreateFixEquipmentAsset;
use ErpZen\FixEquipment\Events\CreateFixEquipmentAudit;
use ErpZen\FixEquipment\Events\CreateFixEquipmentComponent;
use ErpZen\FixEquipment\Events\CreateFixEquipmentConsumable;
use ErpZen\FixEquipment\Events\CreateFixEquipmentLicense;
use ErpZen\FixEquipment\Events\CreateFixEquipmentLocation;
use ErpZen\FixEquipment\Events\CreateFixEquipmentMaintenance;

use ErpZen\HospitalManagement\Events\CreateHospitalAppointment;
use ErpZen\HospitalManagement\Events\CreateHospitalDoctor;
use ErpZen\HospitalManagement\Events\CreateHospitalMedicine;
use ErpZen\HospitalManagement\Events\CreateHospitalPatient;

use ErpZen\Hrm\Events\CreateAnnouncement;
use ErpZen\Hrm\Events\CreateAward;
use ErpZen\Hrm\Events\CreateEvent;
use ErpZen\Hrm\Events\CreateHoliday;
use ErpZen\Hrm\Events\CreatePayroll;
use ErpZen\Hrm\Events\UpdateLeaveStatus;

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

use ErpZen\Sales\Events\CreateSalesMeeting;
use ErpZen\Sales\Events\CreateSalesOrder;
use ErpZen\Sales\Events\CreateSalesQuote;

use ErpZen\School\Events\CreateAdmission;
use ErpZen\School\Events\CreateClassTimetable;
use ErpZen\School\Events\CreateEmployee;
use ErpZen\School\Events\CreateHomework;
use ErpZen\School\Events\CreateParent;
use ErpZen\School\Events\CreateStudent;

use ErpZen\Taskly\Events\CreateProjectBug;
use ErpZen\Taskly\Events\CreateProject;
use ErpZen\Taskly\Events\CreateProjectMilestone;
use ErpZen\Taskly\Events\CreateProjectTask;
use ErpZen\Taskly\Events\CreateTaskComment;
use ErpZen\Taskly\Events\UpdateProjectTaskStage;

use ErpZen\Timesheet\Events\CreateTimesheet;

use ErpZen\ToDo\Events\CompleteToDo;
use ErpZen\ToDo\Events\CreateToDo;

use ErpZen\Twilio\Listeners\AppointmentStatusLis;
use ErpZen\Twilio\Listeners\CompleteToDoLis;
use ErpZen\Twilio\Listeners\CreateAdmissionLis;
use ErpZen\Twilio\Listeners\CreateAnnouncementLis;
use ErpZen\Twilio\Listeners\CreateAwardLis;
use ErpZen\Twilio\Listeners\CreateBankTransferLis;
use ErpZen\Twilio\Listeners\CreateCategoryLis;
use ErpZen\Twilio\Listeners\CreateChallengeLis;
use ErpZen\Twilio\Listeners\CreateClassTimetableLis;
use ErpZen\Twilio\Listeners\CreateCleaningBookingLis;
use ErpZen\Twilio\Listeners\CreateCleaningInvoiceLis;
use ErpZen\Twilio\Listeners\CreateCleaningTeamLis;
use ErpZen\Twilio\Listeners\CreateCmmsPosLis;
use ErpZen\Twilio\Listeners\CreateComponentLis;
use ErpZen\Twilio\Listeners\CreateContractLis;
use ErpZen\Twilio\Listeners\CreateCreativityLis;
use ErpZen\Twilio\Listeners\CreateCustomerLis;
use ErpZen\Twilio\Listeners\CreateDealLis;
use ErpZen\Twilio\Listeners\CreateDocumentsLis;
use ErpZen\Twilio\Listeners\CreateEmployeeLis;
use ErpZen\Twilio\Listeners\CreateEventLis;
use ErpZen\Twilio\Listeners\CreateFixEquipmentAccessoryLis;
use ErpZen\Twilio\Listeners\CreateFixEquipmentAssetLis;
use ErpZen\Twilio\Listeners\CreateFixEquipmentAuditLis;
use ErpZen\Twilio\Listeners\CreateFixEquipmentComponentLis;
use ErpZen\Twilio\Listeners\CreateFixEquipmentConsumableLis;
use ErpZen\Twilio\Listeners\CreateFixEquipmentLicenseLis;
use ErpZen\Twilio\Listeners\CreateFixEquipmentLocationLis;
use ErpZen\Twilio\Listeners\CreateFixEquipmentMaintenanceLis;
use ErpZen\Twilio\Listeners\CreateHistoryLis;
use ErpZen\Twilio\Listeners\CreateHolidayLis;
use ErpZen\Twilio\Listeners\CreateHomeworkLis;
use ErpZen\Twilio\Listeners\CreateHospitalAppointmentLis;
use ErpZen\Twilio\Listeners\CreateHospitalDoctorLis;
use ErpZen\Twilio\Listeners\CreateHospitalMedicineLis;
use ErpZen\Twilio\Listeners\CreateHospitalPatientLis;
use ErpZen\Twilio\Listeners\CreateInternalknowledgeArticleLis;
use ErpZen\Twilio\Listeners\CreateInternalknowledgeBookLis;
use ErpZen\Twilio\Listeners\CreateLeadLis;
use ErpZen\Twilio\Listeners\CreateLocationLis;
use ErpZen\Twilio\Listeners\CreateMachineLis;
use ErpZen\Twilio\Listeners\CreateMachineRepairRequestLis;
use ErpZen\Twilio\Listeners\CreateNoteLis;
use ErpZen\Twilio\Listeners\CreateParentLis;
use ErpZen\Twilio\Listeners\CreatePayrollLis;
use ErpZen\Twilio\Listeners\CreatePreventiveMaintenanceLis;
use ErpZen\Twilio\Listeners\CreateProjectBugLis;
use ErpZen\Twilio\Listeners\CreateProjectLis;
use ErpZen\Twilio\Listeners\CreateProjectMilestoneLis;
use ErpZen\Twilio\Listeners\CreateProjectTaskLis;
use ErpZen\Twilio\Listeners\CreatePurchaseInvoiceLis;
use ErpZen\Twilio\Listeners\CreateRevenueLis;
use ErpZen\Twilio\Listeners\CreateSalesInvoiceLis;
use ErpZen\Twilio\Listeners\CreateSalesMeetingLis;
use ErpZen\Twilio\Listeners\CreateSalesOrderLis;
use ErpZen\Twilio\Listeners\CreateSalesProposalLis;
use ErpZen\Twilio\Listeners\CreateSalesQuoteLis;
use ErpZen\Twilio\Listeners\CreateScheduleLis;
use ErpZen\Twilio\Listeners\CreateStudentLis;
use ErpZen\Twilio\Listeners\CreateSupplierLis;
use ErpZen\Twilio\Listeners\CreateTaskCommentLis;
use ErpZen\Twilio\Listeners\CreateTemplateLis;
use ErpZen\Twilio\Listeners\CreateTimesheetLis;
use ErpZen\Twilio\Listeners\CreateToDoLis;
use ErpZen\Twilio\Listeners\CreateUserLis;
use ErpZen\Twilio\Listeners\CreateVendorLis;
use ErpZen\Twilio\Listeners\CreateVisitorLis;
use ErpZen\Twilio\Listeners\CreateVisitPurposeLis;
use ErpZen\Twilio\Listeners\CreateWarehouseLis;
use ErpZen\Twilio\Listeners\CreateWoocommerceProductLis;
use ErpZen\Twilio\Listeners\CreateWorkOrderLis;
use ErpZen\Twilio\Listeners\CreateWorkRequestLis;
use ErpZen\Twilio\Listeners\CreateZoomMeetingLis;
use ErpZen\Twilio\Listeners\DealMovedLis;
use ErpZen\Twilio\Listeners\LeadConvertDealLis;
use ErpZen\Twilio\Listeners\LeadMovedLis;
use ErpZen\Twilio\Listeners\PostSalesInvoiceLis;
use ErpZen\Twilio\Listeners\SentSalesProposalLis;
use ErpZen\Twilio\Listeners\StatusChangeDocumentLis;
use ErpZen\Twilio\Listeners\UpdateLeaveStatusLis;
use ErpZen\Twilio\Listeners\UpdateProjectTaskStageLis;

use ErpZen\VisitorManagement\Events\CreateVisitor;
use ErpZen\VisitorManagement\Events\CreateVisitPurpose;

use ErpZen\WordpressWoocommerce\Events\CreateWoocommerceProduct;

use ErpZen\ZoomMeeting\Events\CreateZoomMeeting;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        CreateUser::class                     => [
            CreateUserLis::class,
        ],
        CreateSalesInvoice::class             => [
            CreateSalesInvoiceLis::class
        ],
        PostSalesInvoice::class               => [
            PostSalesInvoiceLis::class
        ],
        CreateSalesProposal::class            => [
            CreateSalesProposalLis::class
        ],
        SentSalesProposal::class              => [
            SentSalesProposalLis::class
        ],
        CreateBankTransfer::class             => [
            CreateBankTransferLis::class
        ],
        CreatePurchaseInvoice::class          => [
            CreatePurchaseInvoiceLis::class
        ],
        CreateWarehouse::class                => [
            CreateWarehouseLis::class
        ],
            // Appointment
        AppointmentStatus::class              => [
            AppointmentStatusLis::class
        ],
        CreateSchedule::class                 => [
            CreateScheduleLis::class
        ],
            // CMMS
        CreateCmmsPos::class                  => [
            CreateCmmsPosLis::class
        ],
        CreateComponent::class                => [
            CreateComponentLis::class
        ],
        CreateLocation::class                 => [
            CreateLocationLis::class
        ],
        CreatePreventiveMaintenance::class    => [
            CreatePreventiveMaintenanceLis::class
        ],
        CreateSupplier::class                 => [
            CreateSupplierLis::class
        ],
        CreateWorkOrder::class                => [
            CreateWorkOrderLis::class
        ],
        CreateWorkRequest::class              => [
            CreateWorkRequestLis::class
        ],
            // contract
        CreateContract::class                 => [
            CreateContractLis::class
        ],
            // lead
        CreateDeal::class                     => [
            CreateDealLis::class
        ],
        CreateLead::class                     => [
            CreateLeadLis::class
        ],
        DealMoved::class                      => [
            DealMovedLis::class
        ],
        LeadConvertDeal::class                => [
            LeadConvertDealLis::class
        ],
        LeadMoved::class                      => [
            LeadMovedLis::class
        ],
            // Sales
        CreateSalesMeeting::class             => [
            CreateSalesMeetingLis::class
        ],
        CreateSalesQuote::class               => [
            CreateSalesQuoteLis::class
        ],
        CreateSalesOrder::class               => [
            CreateSalesOrderLis::class
        ],
            // Taskly
        CreateProjectBug::class               => [
            CreateProjectBugLis::class
        ],
        CreateProject::class                  => [
            CreateProjectLis::class
        ],
        CreateProjectMilestone::class         => [
            CreateProjectMilestoneLis::class
        ],
        CreateProjectTask::class              => [
            CreateProjectTaskLis::class
        ],
        CreateTaskComment::class              => [
            CreateTaskCommentLis::class
        ],
        UpdateProjectTaskStage::class         => [
            UpdateProjectTaskStageLis::class
        ],
            // ZoomMeeting
        CreateZoomMeeting::class              => [
            CreateZoomMeetingLis::class
        ],
            // FixEquipment
        CreateFixEquipmentAccessory::class    => [
            CreateFixEquipmentAccessoryLis::class
        ],
        CreateFixEquipmentAsset::class        => [
            CreateFixEquipmentAssetLis::class
        ],
        CreateFixEquipmentAudit::class        => [
            CreateFixEquipmentAuditLis::class
        ],
        CreateFixEquipmentComponent::class    => [
            CreateFixEquipmentComponentLis::class
        ],
        CreateFixEquipmentConsumable::class   => [
            CreateFixEquipmentConsumableLis::class
        ],
        CreateFixEquipmentLicense::class      => [
            CreateFixEquipmentLicenseLis::class
        ],
        CreateFixEquipmentMaintenance::class  => [
            CreateFixEquipmentMaintenanceLis::class
        ],
        CreateFixEquipmentLocation::class     => [
            CreateFixEquipmentLocationLis::class
        ],
            // VisitorManagement
        CreateVisitor::class                  => [
            CreateVisitorLis::class
        ],
        CreateVisitPurpose::class             => [
            CreateVisitPurposeLis::class
        ],
            // WordpressWoocommerce
        CreateWoocommerceProduct::class       => [
            CreateWoocommerceProductLis::class
        ],
            // Feedback
        CreateHistory::class                  => [
            CreateHistoryLis::class
        ],
        CreateTemplate::class                 => [
            CreateTemplateLis::class
        ],
            // School
        CreateAdmission::class                => [
            CreateAdmissionLis::class
        ],
        CreateClassTimetable::class           => [
            CreateClassTimetableLis::class
        ],
        CreateEmployee::class                 => [
            CreateEmployeeLis::class
        ],
        CreateHomework::class                 => [
            CreateHomeworkLis::class
        ],
        CreateParent::class                   => [
            CreateParentLis::class
        ],
        CreateStudent::class                  => [
            CreateStudentLis::class
        ],
            // CleaningManagement
        CreateCleaningBooking::class          => [
            CreateCleaningBookingLis::class
        ],
        CreateCleaningInvoice::class          => [
            CreateCleaningInvoiceLis::class
        ],
        CreateCleaningTeam::class             => [
            CreateCleaningTeamLis::class
        ],
            // MachineRepairManagement
        CreateMachine::class                  => [
            CreateMachineLis::class
        ],
        CreateMachineRepairRequest::class     => [
            CreateMachineRepairRequestLis::class
        ],
            // HospitalManagement
        CreateHospitalAppointment::class      => [
            CreateHospitalAppointmentLis::class
        ],
        CreateHospitalDoctor::class           => [
            CreateHospitalDoctorLis::class
        ],
        CreateHospitalMedicine::class         => [
            CreateHospitalMedicineLis::class
        ],
        CreateHospitalPatient::class          => [
            CreateHospitalPatientLis::class
        ],
            // Timesheet
        CreateTimesheet::class                => [
            CreateTimesheetLis::class
        ],
            // Notes
        CreateNote::class                     => [
            CreateNoteLis::class
        ],
            // Internalknowledge
        CreateInternalknowledgeArticle::class => [
            CreateInternalknowledgeArticleLis::class
        ],
        CreateInternalknowledgeBook::class    => [
            CreateInternalknowledgeBookLis::class
        ],
            // InnovationCenter
        CreateCategory::class                 => [
            CreateCategoryLis::class
        ],
        CreateChallenge::class                => [
            CreateChallengeLis::class
        ],
        CreateCreativity::class               => [
            CreateCreativityLis::class
        ],
            // ToDo
        CompleteToDo::class                   => [
            CompleteToDoLis::class
        ],
        CreateToDo::class                     => [
            CreateToDoLis::class
        ],
            // Documents
        CreateDocument::class                 => [
            CreateDocumentsLis::class
        ],
        StatusChangeDocument::class           => [
            StatusChangeDocumentLis::class
        ],
            // Account
        CreateCustomer::class                 => [
            CreateCustomerLis::class
        ],
        CreateRevenue::class                  => [
            CreateRevenueLis::class
        ],
        CreateVendor::class                   => [
            CreateVendorLis::class
        ],
            // Hrm
        CreateAnnouncement::class             => [
            CreateAnnouncementLis::class
        ],
        CreateAward::class                    => [
            CreateAwardLis::class
        ],
        CreateEvent::class                    => [
            CreateEventLis::class
        ],
        CreateHoliday::class                  => [
            CreateHolidayLis::class
        ],
        CreatePayroll::class                  => [
            CreatePayrollLis::class
        ],
        UpdateLeaveStatus::class              => [
            UpdateLeaveStatusLis::class
        ],
    ];
}
