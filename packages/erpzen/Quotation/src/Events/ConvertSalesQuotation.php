<?php

namespace ErpZen\Quotation\Events;

use Illuminate\Foundation\Events\Dispatchable;
use ErpZen\Quotation\Models\SalesQuotation;
use App\Models\SalesInvoice;

class ConvertSalesQuotation
{
    use Dispatchable;

    public function __construct(
        public SalesQuotation $quotation,
        public SalesInvoice $invoice
    ) {}
}