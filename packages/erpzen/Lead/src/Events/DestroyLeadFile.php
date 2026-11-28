<?php

namespace ErpZen\Lead\Events;

use ErpZen\Lead\Models\Lead;
use ErpZen\Lead\Models\LeadFile;
use Illuminate\Foundation\Events\Dispatchable;

class DestroyLeadFile
{
    use Dispatchable;

    public function __construct(
        public Lead $lead,
    ) {}
}