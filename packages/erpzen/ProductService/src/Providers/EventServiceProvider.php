<?php

namespace ErpZen\ProductService\Providers;

use App\Events\PostPurchaseInvoice;
use App\Events\ApprovePurchaseReturn;
use App\Events\CompleteSalesReturn;
use App\Events\PostSalesInvoice;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use ErpZen\Pos\Events\CreatePos;
use ErpZen\ProductService\Listeners\PostPurchaseInvoiceListener;
use ErpZen\ProductService\Listeners\ApprovePurchaseReturnListener;
use ErpZen\ProductService\Listeners\CompleteSalesReturnListener;
use ErpZen\ProductService\Listeners\PosCreateListener;
use ErpZen\ProductService\Listeners\PostSalesInvoiceListener;
use ErpZen\Retainer\Events\ConvertSalesRetainer;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        PostPurchaseInvoice::class => [
            PostPurchaseInvoiceListener::class,
        ],
        PostSalesInvoice::class => [
            PostSalesInvoiceListener::class,
        ],
        ApprovePurchaseReturn::class => [
            ApprovePurchaseReturnListener::class,
        ],
        CompleteSalesReturn::class => [
            CompleteSalesReturnListener::class,
        ],
        CreatePos::class => [
            PosCreateListener::class,
        ],
        ConvertSalesRetainer::class => [
            CompleteSalesReturnListener::class,
        ],
    ];
}
