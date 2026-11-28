<?php

namespace ErpZen\Lead\Events;

use ErpZen\Lead\Models\Lead;
use ErpZen\Lead\Models\Deal;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Http\Request;

class LeadConvertDeal
{
    use Dispatchable;

    public function __construct(
        public Request $request,
        public Lead $lead,
    ) {}
}