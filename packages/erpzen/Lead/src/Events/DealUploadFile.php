<?php

namespace ErpZen\Lead\Events;

use ErpZen\Lead\Models\Deal;
use ErpZen\Lead\Models\DealFile;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Http\Request;

class DealUploadFile
{
    use Dispatchable;

    public function __construct(
        public Request $request,
        public Deal $deal,
    ) {}
}