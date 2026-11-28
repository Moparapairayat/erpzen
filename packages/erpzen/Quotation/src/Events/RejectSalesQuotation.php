<?php

namespace ErpZen\Quotation\Events;

use Illuminate\Foundation\Events\Dispatchable;
use ErpZen\Quotation\Models\SalesQuotation;

class RejectSalesQuotation
{
    use Dispatchable;

    public function __construct(
        public SalesQuotation $quotation
    ) {}
}