<?php

namespace ErpZen\Quotation\Events;

use Illuminate\Foundation\Events\Dispatchable;
use ErpZen\Quotation\Models\SalesQuotation;
use Illuminate\Http\Request;

class CreateQuotation
{

    use Dispatchable;

    public function __construct(
        public Request $request,
        public SalesQuotation $quotation
    ) {}
}