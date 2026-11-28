<?php

namespace ErpZen\Lead\Events;

use ErpZen\Lead\Models\Lead;
use ErpZen\Lead\Models\LeadEmail;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Http\Request;

class LeadAddEmail
{
    use Dispatchable;

    public function __construct(
        public Request $request,
        public Lead $lead,
        public LeadEmail $lead_email,
    ) {}
}