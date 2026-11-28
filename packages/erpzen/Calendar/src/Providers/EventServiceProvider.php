<?php

namespace ErpZen\Calendar\Providers;

use App\Events\DefaultData;
use App\Events\GivePermissionToRole;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use ErpZen\Appointment\Events\AppointmentStatus;
use ErpZen\Lead\Events\CreateDealTask;
use ErpZen\Lead\Events\CreateLeadTask;
use ErpZen\CMMS\Events\CreateWorkOrder;
use ErpZen\Contract\Events\CreateContract;
use ErpZen\GoogleMeet\Events\CreateGoogleMeeting;
use ErpZen\HospitalManagement\Events\UpdateHospitalAppointmentStatus;
use ErpZen\Sales\Events\CreateSalesCall;
use ErpZen\ZoomMeeting\Events\CreateZoomMeeting;
use ErpZen\Sales\Events\CreateSalesMeeting;
use ErpZen\School\Events\CreateEvent;
use ErpZen\Taskly\Events\CreateProjectTask;
use ErpZen\ToDo\Events\CreateToDo;
use ErpZen\TeamWorkload\Events\CreateTeamWorkloadHoliday;
use ErpZen\Recruitment\Events\CreateInterview;
use ErpZen\Hrm\Events\CreateLeaveApplication;
use ErpZen\Hrm\Events\CreateEvent as HrmCreateEvent;
use App\Events\CreateSalesInvoice;
use App\Events\CreatePurchaseInvoice;
use ErpZen\Hrm\Events\CreateHoliday;
use ErpZen\Calendar\Listeners\CreateDealTaskLis;
use ErpZen\Calendar\Listeners\CreateLeadTaskLis;
use ErpZen\Calendar\Listeners\CreateWorkorderLis;
use ErpZen\Calendar\Listeners\CreateAppointmentStatusListener;
use ErpZen\Calendar\Listeners\CreateContractListener;
use ErpZen\Calendar\Listeners\CreateGoogleMeetingListener;
use ErpZen\Calendar\Listeners\CreateHospitalAppointmentListener;
use ErpZen\Calendar\Listeners\CreateSalesCallListener;
use ErpZen\Calendar\Listeners\CreateZoomMeetingListener;
use ErpZen\Calendar\Listeners\CreateSalesMeetingListener;
use ErpZen\Calendar\Listeners\CreateSchoolEventListener;
use ErpZen\Calendar\Listeners\CreateProjectTaskListener;
use ErpZen\Calendar\Listeners\CreateToDoListener;
use ErpZen\Calendar\Listeners\CreateTeamWorkloadHolidayListener;
use ErpZen\Calendar\Listeners\CreateInterviewListener;
use ErpZen\Calendar\Listeners\CreateLeaveApplicationListener;
use ErpZen\Calendar\Listeners\CreateEventListener;
use ErpZen\Calendar\Listeners\CreateHolidayListener;
use ErpZen\Calendar\Listeners\CreateSalesInvoiceListener;
use ErpZen\Calendar\Listeners\CreatePurchaseInvoiceListener;
use ErpZen\Calendar\Listeners\DataDefault;
use ErpZen\Calendar\Listeners\GiveRoleToPermission;


class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        DefaultData::class => [
            DataDefault::class,
        ],
        GivePermissionToRole::class => [
            GiveRoleToPermission::class,
        ],
        CreateDealTask::class => [
            CreateDealTaskLis::class,
        ],
        CreateLeadTask::class => [
            CreateLeadTaskLis::class,
        ],
        CreateWorkOrder::class => [
            CreateWorkorderLis::class,
        ],
        AppointmentStatus::class => [
            CreateAppointmentStatusListener::class,
        ],
        CreateContract::class => [
            CreateContractListener::class,
        ],
        CreateGoogleMeeting::class => [
            CreateGoogleMeetingListener::class,
        ],
        UpdateHospitalAppointmentStatus::class => [
            CreateHospitalAppointmentListener::class,
        ],
        CreateZoomMeeting::class => [
            CreateZoomMeetingListener::class,
        ],
        CreateSalesCall::class => [
            CreateSalesCallListener::class,
        ],
        CreateSalesMeeting::class => [
            CreateSalesMeetingListener::class,
        ],
        CreateEvent::class => [
            CreateSchoolEventListener::class,
        ],
        CreateProjectTask::class => [
            CreateProjectTaskListener::class,
        ],
        CreateToDo::class => [
            CreateToDoListener::class,
        ],
        CreateTeamWorkloadHoliday::class => [
            CreateTeamWorkloadHolidayListener::class,
        ],
        CreateInterview::class => [
            CreateInterviewListener::class,
        ],
        CreateLeaveApplication::class => [
            CreateLeaveApplicationListener::class,
        ],
        CreateHoliday::class => [
            CreateHolidayListener::class,
        ],
        HrmCreateEvent::class => [
            CreateEventListener::class,
        ],
        CreateSalesInvoice::class => [
            CreateSalesInvoiceListener::class,
        ],
        CreatePurchaseInvoice::class => [
            CreatePurchaseInvoiceListener::class,
        ],
    ];
}
