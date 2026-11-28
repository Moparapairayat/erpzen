<?php

namespace ErpZen\Quotation\Events;

use Illuminate\Foundation\Events\Dispatchable;
use ErpZen\Quotation\Models\SalesQuotation;

class AcceptSalesQuotation
{
    use Dispatchable;
    public function __construct(
        public SalesQuotation $quotation
        ) {}
}