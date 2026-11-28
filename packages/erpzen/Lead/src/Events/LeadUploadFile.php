<?php

namespace ErpZen\Lead\Events;

use ErpZen\Lead\Models\Lead;
use ErpZen\Lead\Models\LeadFile;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Http\Request;

class LeadUploadFile
{
    use Dispatchable;

    public function __construct(
        public Request $request,
        public Lead $lead,
    ) {}
}