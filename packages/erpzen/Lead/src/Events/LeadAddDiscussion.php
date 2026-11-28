<?php

namespace ErpZen\Lead\Events;

use ErpZen\Lead\Models\Lead;
use ErpZen\Lead\Models\LeadDiscussion;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Http\Request;

class LeadAddDiscussion
{
    use Dispatchable;

    public function __construct(
        public Request $request,
        public Lead $lead,
    ) {}
}