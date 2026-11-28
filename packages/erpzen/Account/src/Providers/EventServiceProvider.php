<?php

namespace ErpZen\Account\Providers;

use App\Events\ApprovePurchaseReturn;
use App\Events\ApproveSalesReturn;
use App\Events\CreateTransfer;
use App\Events\DefaultData;
use App\Events\DestroyTransfer;
use App\Events\GivePermissionToRole;
use App\Events\PostPurchaseInvoice;
use App\Events\PostSalesInvoice;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use ErpZen\Account\Listeners\BankAccountFieldUpdate;
use ErpZen\Account\Listeners\CreateDebitNoteFromReturn;
use ErpZen\Account\Listeners\CreateCreditNoteFromReturn;
use ErpZen\Account\Listeners\UpdateMobileServicePaymentStatusLis;
use ErpZen\Account\Listeners\DataDefault;
use ErpZen\Account\Listeners\PostPurchaseInvoiceListener;
use ErpZen\Account\Listeners\CreateTransferListener;
use ErpZen\Account\Listeners\DestroyTransferListener;
use ErpZen\Account\Listeners\GiveRoleToPermission;
use ErpZen\Account\Listeners\PostSalesInvoiceListener;
use ErpZen\Account\Listeners\UpdateRetainerPaymentStatusListener;
use ErpZen\Retainer\Events\UpdateRetainerPaymentStatus;
use ErpZen\Account\Listeners\UpdateCommissionPaymentStatusListener;
use ErpZen\Commission\Events\UpdateCommissionPaymentStatus;
use ErpZen\Account\Listeners\PaySalaryListener;
use ErpZen\Hrm\Events\PaySalary;
use ErpZen\Account\Listeners\CreatePosListener;
use ErpZen\Fleet\Events\MarkFleetBookingPaymentPaid;
use ErpZen\MobileServiceManagement\Events\UpdateMobileServicePaymentStatus;
use ErpZen\Pos\Events\CreatePos;
use ErpZen\Account\Listeners\MarkFleetBookingPaymentPaidListener;
use ErpZen\Fleet\Events\CraeteFleetBookingPayment;
use ErpZen\MobileServiceManagement\Events\CreateMobileServicePayment;
use ErpZen\Account\Listeners\BeautyBookingPaymentListener;
use ErpZen\DairyCattleManagement\Events\CreateDairyCattlePayment;
use ErpZen\DairyCattleManagement\Events\UpdateDairyCattlePaymentStatus;
use ErpZen\Paypal\Events\BeautyBookingPaymentPaypal;
use ErpZen\Stripe\Events\BeautyBookingPaymentStripe;
use ErpZen\Account\Listeners\UpdateDairyCattlePaymentStatusListener;
use ErpZen\CateringManagement\Events\CreateCateringOrderPayment;
use ErpZen\CateringManagement\Events\UpdateCateringOrderPaymentStatus;
use ErpZen\Account\Listeners\UpdateCateringOrderPaymentStatusListener;
use ErpZen\Account\Listeners\UpdatePropertyPaymentStatusListener;
use ErpZen\Account\Listeners\UpdateSalesAgentCommissionPaymentStatusLis;
use ErpZen\Account\Listeners\ApproveSalesAgentCommissionAdjustmentLis;
use ErpZen\Account\Listeners\ConvertSalesRetainerListener;
use ErpZen\Commission\Events\CreateCommissionPayment;
use ErpZen\PropertyManagement\Events\CreatePropertyPayment;
use ErpZen\PropertyManagement\Events\UpdatePropertyPaymentStatus;
use ErpZen\Hrm\Events\CreatePayroll;
use ErpZen\Hrm\Events\UpdatePayroll;
use ErpZen\Retainer\Events\ConvertSalesRetainer;
use ErpZen\SalesAgent\Events\CreateSalesAgentCommissionPayment;
use ErpZen\SalesAgent\Events\UpdateSalesAgentCommissionPaymentStatus;
use ErpZen\SalesAgent\Events\ApproveSalesAgentCommissionAdjustment;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        // Add your event listeners here
        DefaultData::class => [
            DataDefault::class,
        ],
        GivePermissionToRole::class => [
            GiveRoleToPermission::class,
        ],
        PostPurchaseInvoice::class => [
            PostPurchaseInvoiceListener::class,
        ],
        PostSalesInvoice::class => [
            PostSalesInvoiceListener::class,
        ],
        CreateTransfer::class => [
            CreateTransferListener::class,
        ],
        DestroyTransfer::class => [
            DestroyTransferListener::class,
        ],
        ApprovePurchaseReturn::class => [
            CreateDebitNoteFromReturn::class,
        ],
        ApproveSalesReturn::class => [
            CreateCreditNoteFromReturn::class,
        ],
        UpdateRetainerPaymentStatus::class => [
            UpdateRetainerPaymentStatusListener::class,
        ],
        ConvertSalesRetainer::class => [
            ConvertSalesRetainerListener::class,
        ],
        CreateCommissionPayment::class => [
            BankAccountFieldUpdate::class,
        ],
        UpdateCommissionPaymentStatus::class => [
            UpdateCommissionPaymentStatusListener::class,
        ],
        PaySalary::class => [
            PaySalaryListener::class,
        ],
        CreatePos::class => [
            BankAccountFieldUpdate::class,
            CreatePosListener::class,
        ],
        CreateMobileServicePayment::class => [
            BankAccountFieldUpdate::class,
        ],
        UpdateMobileServicePaymentStatus::class => [
            UpdateMobileServicePaymentStatusLis::class,
        ],
        CraeteFleetBookingPayment::class => [
            BankAccountFieldUpdate::class,
        ],
        MarkFleetBookingPaymentPaid::class => [
            MarkFleetBookingPaymentPaidListener::class,
        ],
        BeautyBookingPaymentStripe::class => [
            BeautyBookingPaymentListener::class,
        ],
        BeautyBookingPaymentPaypal::class => [
            BeautyBookingPaymentListener::class,
        ],
        CreateDairyCattlePayment::class => [
            BankAccountFieldUpdate::class,
        ],
        UpdateDairyCattlePaymentStatus::class => [
            UpdateDairyCattlePaymentStatusListener::class,
        ],
        CreateCateringOrderPayment::class => [
            BankAccountFieldUpdate::class,
        ],
        UpdateCateringOrderPaymentStatus::class => [
            UpdateCateringOrderPaymentStatusListener::class,
        ],
        CreatePropertyPayment::class => [
            BankAccountFieldUpdate::class,
        ],
        CreatePayroll::class => [
            BankAccountFieldUpdate::class,
        ],
        UpdatePayroll::class => [
            BankAccountFieldUpdate::class,
        ],
        CreateSalesAgentCommissionPayment::class => [
            BankAccountFieldUpdate::class,
        ],
        UpdateSalesAgentCommissionPaymentStatus::class => [
            UpdateSalesAgentCommissionPaymentStatusLis::class,
        ],
        ApproveSalesAgentCommissionAdjustment::class => [
            ApproveSalesAgentCommissionAdjustmentLis::class,
        ],

    ];
}
